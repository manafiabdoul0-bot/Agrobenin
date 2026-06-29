<?php

namespace App\Http\Controllers\Acheteur;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * Liste des commandes de l'acheteur
     */
    public function index()
    {
        $user = Auth::user();
        
        $orders = Order::where('user_id', $user->id)
            ->with(['items.product', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Statistiques
        $stats = [
            'total_orders' => Order::where('user_id', $user->id)->count(),
            'pending_orders' => Order::where('user_id', $user->id)->where('status', 'en_attente')->count(),
            'delivered_orders' => Order::where('user_id', $user->id)->where('status', 'livrée')->count(),
            'total_spent' => Order::where('user_id', $user->id)->where('status', 'livrée')->sum('total_price'),
        ];
        
        return view('acheteur.orders.index', compact('orders', 'stats'));
    }

    /**
     * ACTION : VALIDER LE PANIER (Le moteur de vente)
     * Transforme la session 'cart' en Order + OrderItems + Réduction Stock
     */
    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Votre panier est vide.');
        }

        // --- SÉCURITÉ TRANSACTIONNELLE ---
        return DB::transaction(function () use ($request, $cart) {
            try {
                $total_price = 0;
                $total_quantity = 0;

                foreach ($cart as $item) {
                    $total_price += $item['price'] * $item['quantity'];
                    $total_quantity += $item['quantity'];
                }

                // 1. Créer la commande globale (Entête)
                $order = Order::create([
                    'order_number'     => 'CMD-' . strtoupper(uniqid()),
                    'user_id'          => Auth::id(),
                    'total_price'      => $total_price,
                    'quantity'         => $total_quantity,
                    'status'           => 'payé', // Simulation succès MoMo
                    'delivery_city'    => $request->delivery_city,
                    'delivery_address' => $request->address,
                    'delivery_phone'   => $request->phone,
                ]);

                // 2. Créer les articles détaillés (OrderItems)
                foreach ($cart as $id => $details) {
                    $product = Product::findOrFail($id);

                    // Vérification du stock physique au champ
                    if ($product->stock_quantity < $details['quantity']) {
                        throw new \Exception("Stock insuffisant pour : " . $product->name);
                    }

                    OrderItem::create([
                        'order_id'          => $order->id,
                        'product_id'        => $id,
                        'quantity'          => $details['quantity'],
                        'price_at_purchase' => $details['price'],
                    ]);

                    // 3. Déduction automatique du stock
                    $product->decrement('stock_quantity', $details['quantity']);
                }

                session()->forget('cart'); // On vide le panier

                return redirect()->route('acheteur.orders.index')->with('success', 'Félicitations ! Votre paiement MoMo est validé. Commande : ' . $order->order_number);

            } catch (\Exception $e) {
                Log::error('Erreur Commande : ' . $e->getMessage());
                return redirect()->route('acheteur.cart.index')->with('error', 'Erreur : ' . $e->getMessage());
            }
        });
    }

    /**
     * CÔTÉ ACHETEUR : Suivre mes achats (alias pour index)
     */
    public function myOrders()
    {
        return $this->index();
    }

    /**
     * Détails d'une commande
     */
    public function show($id)
    {
        $user = Auth::user();
        
        $order = Order::where('user_id', $user->id)
            ->with(['items.product', 'payment', 'user'])
            ->findOrFail($id);
        
        return view('acheteur.orders.show', compact('order'));
    }

    /**
     * TRACKING GPS INDIVIDUEL (Vue Client)
     */
    public function trackLogistics($id)
    {
        $order = Order::with(['items.product.seller', 'user'])->findOrFail($id);
        
        // Simulation de la position du livreur (milieu du trajet entre champ et client)
        $delivery_lat = isset($order->items[0]->product->latitude) 
            ? ($order->items[0]->product->latitude + 6.3654) / 2 
            : 6.3654;
        $delivery_lng = isset($order->items[0]->product->longitude) 
            ? ($order->items[0]->product->longitude + 2.4183) / 2 
            : 2.4183;

        return view('acheteur.orders.track', compact('order', 'delivery_lat', 'delivery_lng'));
    }

    /**
     * Suivi GPS d'une commande (alias)
     */
    public function track($orderId)
    {
        return $this->trackLogistics($orderId);
    }

    /**
     * Annuler une commande
     */
    public function cancel($id)
    {
        $user = Auth::user();
        
        $order = Order::where('user_id', $user->id)
            ->whereIn('status', ['en_attente', 'confirmée', 'payé'])
            ->findOrFail($id);
        
        DB::transaction(function () use ($order) {
            // Rétablir le stock
            foreach ($order->items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->stock_quantity += $item->quantity;
                    $product->save();
                }
            }
            
            $order->status = 'annulée';
            $order->save();
        });
        
        return redirect()->route('acheteur.orders.show', $id)
            ->with('success', 'Commande annulée avec succès.');
    }

    /**
     * Récommander (dupliquer une commande)
     */
    public function reorder($id)
    {
        $user = Auth::user();
        
        $oldOrder = Order::where('user_id', $user->id)
            ->with('items')
            ->findOrFail($id);
        
        // Ajouter au panier
        foreach ($oldOrder->items as $item) {
            $product = Product::find($item->product_id);
            
            if ($product && $product->stock_quantity > 0) {
                // Vérifier si le produit est déjà dans le panier
                $cartItem = Cart::where('user_id', $user->id)
                    ->where('product_id', $product->id)
                    ->first();
                
                if ($cartItem) {
                    $cartItem->quantity += $item->quantity;
                    $cartItem->save();
                } else {
                    Cart::create([
                        'user_id' => $user->id,
                        'product_id' => $product->id,
                        'quantity' => $item->quantity,
                    ]);
                }
            }
        }
        
        return redirect()->route('acheteur.cart.index')
            ->with('success', 'Les produits ont été ajoutés à votre panier.');
    }

    /**
     * Générer une facture
     */
    public function invoice($id)
    {
        $user = Auth::user();
        
        $order = Order::where('user_id', $user->id)
            ->with(['items.product', 'payment', 'user'])
            ->findOrFail($id);
        
        return view('acheteur.orders.invoice', compact('order'));
    }

    /**
     * Export des commandes en CSV
     */
    public function export(Request $request)
    {
        $user = Auth::user();
        
        $orders = Order::where('user_id', $user->id)
            ->with('items')
            ->get();
        
        $filename = 'commandes-' . date('Y-m-d') . '.csv';
        
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Référence', 'Date', 'Total', 'Statut', 'Articles']);
        
        foreach ($orders as $order) {
            fputcsv($handle, [
                $order->order_number ?? 'CMD-' . $order->id,
                $order->created_at->format('d/m/Y'),
                number_format($order->total_price, 0, ',', ' ') . ' FCFA',
                $order->status,
                $order->items->count() . ' article(s)'
            ]);
        }
        
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);
        
        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Récupérer les commandes en attente (AJAX)
     */
    public function getPending()
    {
        $user = Auth::user();
        
        $orders = Order::where('user_id', $user->id)
            ->where('status', 'en_attente')
            ->with('items.product')
            ->get();
        
        return response()->json($orders);
    }

    /**
     * Récupérer les statistiques des commandes (AJAX)
     */
    public function getStats()
    {
        $user = Auth::user();
        
        return response()->json([
            'total_orders' => Order::where('user_id', $user->id)->count(),
            'pending_orders' => Order::where('user_id', $user->id)->where('status', 'en_attente')->count(),
            'delivered_orders' => Order::where('user_id', $user->id)->where('status', 'livrée')->count(),
            'total_spent' => Order::where('user_id', $user->id)->where('status', 'livrée')->sum('total_price'),
        ]);
    }
}