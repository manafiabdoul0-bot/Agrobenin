<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user']);

        // Filtres
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        if ($request->has('payment_status') && !empty($request->payment_status)) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        $stats = [
            'total' => Order::count(),
            'en_attente' => Order::where('status', 'en_attente')->count(),
            'confirmee' => Order::where('status', 'confirmée')->count(),
            'en_preparation' => Order::where('status', 'en_préparation')->count(),
            'expediee' => Order::where('status', 'expédiée')->count(),
            'livree' => Order::where('status', 'livrée')->count(),
            'annulee' => Order::where('status', 'annulée')->count(),
            'today' => Order::whereDate('created_at', today())->count(),
            'revenu_total' => Order::where('status', 'livrée')->sum('total_price'),
        ];

        $statuses = ['en_attente', 'confirmée', 'en_préparation', 'expédiée', 'livrée', 'annulée'];

        return view('admin.orders.index', compact('orders', 'stats', 'statuses'));
    }

    public function show($id)
    {
        $order = Order::with(['user', 'items.product'])->findOrFail($id);

        $order->items->each(function ($item) {
            $item->product->load('category');
        });

        return view('admin.orders.show', compact('order'));
    }

    public function create()
    {
        $users = User::where('role', 'acheteur')->get();
        $products = \App\Models\Product::where('status', 'disponible')->where('stock', '>', 0)->get();
        return view('admin.orders.create', compact('users', 'products'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'shipping_address' => 'required|string',
            'phone' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $total = 0;
            $orderItems = [];

            foreach ($request->items as $item) {
                $product = \App\Models\Product::find($item['product_id']);
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stock insuffisant pour {$product->name}");
                }

                $price = $product->price;
                $subtotal = $price * $item['quantity'];
                $total += $subtotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $price,
                    'total' => $subtotal,
                ];

                // Réduire le stock
                $product->stock -= $item['quantity'];
                $product->save();
            }

            // Créer la commande
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'user_id' => $request->user_id,
                'total_price' => $total,
                'status' => 'en_attente',
                'payment_status' => 'en_attente',
                'shipping_address' => $request->shipping_address,
                'phone' => $request->phone,
                'notes' => $request->notes,
            ]);

            // Créer les items
            foreach ($orderItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['total'],
                ]);
            }

            DB::commit();

            // Notification
            if ($order->user) {
                $order->user->notifications()->create([
                    'type' => 'order_created',
                    'title' => 'Nouvelle commande',
                    'message' => "Votre commande #{$order->order_number} a été créée.",
                    'link' => route('admin.orders.show', $order->id),
                    'is_read' => false,
                ]);
            }

            return redirect()->route('admin.orders.show', $order->id)
                ->with('success', 'Commande créée avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($id)
    {
        $order = Order::with(['user', 'items.product'])->findOrFail($id);
        $statuses = ['en_attente', 'confirmée', 'en_préparation', 'expédiée', 'livrée', 'annulée'];
        $paymentStatuses = ['en_attente', 'payé', 'échoué', 'remboursé'];
        return view('admin.orders.edit', compact('order', 'statuses', 'paymentStatuses'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:en_attente,confirmée,en_préparation,expédiée,livrée,annulée',
            'payment_status' => 'required|in:en_attente,payé,échoué,remboursé',
            'tracking_number' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $oldStatus = $order->status;
        $order->update($request->all());

        // Notification de changement de statut
        if ($oldStatus !== $order->status && $order->user) {
            $order->user->notifications()->create([
                'type' => 'order_status_changed',
                'title' => 'Statut de commande mis à jour',
                'message' => "Votre commande #{$order->order_number} est maintenant {$order->status}.",
                'link' => route('admin.orders.show', $order->id),
                'is_read' => false,
            ]);
        }

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Commande mise à jour avec succès.');
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);

        // Annuler la commande
        $order->status = 'annulée';
        $order->save();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Commande annulée avec succès.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;
        if (empty($ids)) {
            return response()->json(['error' => 'Aucune commande sélectionnée'], 400);
        }

        Order::whereIn('id', $ids)->update(['status' => 'annulée']);
        return response()->json(['success' => true]);
    }

    public function generateInvoice($id)
    {
        $order = Order::with(['user', 'items.product'])->findOrFail($id);
        return view('admin.orders.invoice', compact('order'));
    }

    public function export()
    {
        $orders = Order::with(['user'])->get();
        return response()->json(['orders' => $orders]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $orders = Order::where('order_number', 'LIKE', "%{$query}%")
            ->orWhereHas('user', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })
            ->with(['user'])
            ->take(10)
            ->get();

        return response()->json($orders);
    }

    public function mySales(Request $request)
    {
        // Pour les agriculteurs
        $orders = Order::whereHas('items.product', function ($q) {
            $q->where('user_id', auth()->id());
        })->with(['user', 'items.product'])->paginate(15);

        return view('admin.orders.sales', compact('orders'));
    }

    public function updateItemStatus(Request $request, $id)
    {
        // Pour les agriculteurs
        $orderItem = OrderItem::findOrFail($id);
        $orderItem->status = $request->status;
        $orderItem->save();

        return response()->json(['success' => true]);
    }

    public function logisticsIndex()
    {
        $orders = Order::whereIn('status', ['confirmée', 'en_préparation', 'expédiée', 'en_livraison'])
            ->with(['user', 'items.product'])
            ->get();

        return view('admin.orders.logistics', compact('orders'));
    }

    public function trackLogistics($id)
    {
        $order = Order::with(['user', 'items.product'])->findOrFail($id);
        return view('admin.orders.track', compact('order'));
    }

    public function myOrders()
    {
        // Pour les acheteurs
        $orders = Order::where('user_id', auth()->id())
            ->with(['items.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('orders.index', compact('orders'));
    }
    
}