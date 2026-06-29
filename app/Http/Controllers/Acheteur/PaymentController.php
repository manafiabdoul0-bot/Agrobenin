<?php

namespace App\Http\Controllers\Acheteur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Category;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct()
    {
        // Configuration FedaPay (Sandbox pour la soutenance)
        // \FedaPay\FedaPay::setApiKey(env('FEDAPAY_SECRET_KEY'));
        // \FedaPay\FedaPay::setEnvironment(env('FEDAPAY_ENVIRONMENT'));
    }

    /**
     * Liste des paiements de l'acheteur
     */
    public function index()
    {
        $user = Auth::user();
        
        // Récupérer les paiements de l'utilisateur via ses commandes
        $payments = Payment::where('user_id', $user->id)
            ->with('order')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Statistiques
        $stats = [
            'total' => Payment::where('user_id', $user->id)->count(),
            'successful' => Payment::where('user_id', $user->id)->where('status', 'completed')->count(),
            'pending' => Payment::where('user_id', $user->id)->where('status', 'pending')->count(),
            'failed' => Payment::where('user_id', $user->id)->where('status', 'failed')->count(),
            'total_amount' => Payment::where('user_id', $user->id)->where('status', 'completed')->sum('amount'),
        ];
        
        // Si la table Payment n'est pas encore utilisée, on récupère les commandes
        if ($payments->isEmpty() && $stats['total'] == 0) {
            // Alternative : récupérer les commandes comme paiements
            $orders = Order::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
            
            $stats = [
                'total' => Order::where('user_id', $user->id)->count(),
                'successful' => Order::where('user_id', $user->id)->where('status', 'payé')->count(),
                'pending' => Order::where('user_id', $user->id)->where('status', 'en_attente')->count(),
                'failed' => Order::where('user_id', $user->id)->where('status', 'annulé')->count(),
                'total_amount' => Order::where('user_id', $user->id)->where('status', 'payé')->sum('total_price'),
            ];
            
            return view('acheteur.payment.index', compact('orders', 'stats'));
        }
        
        return view('acheteur.payment.index', compact('payments', 'stats'));
    }

    /**
     * VALIDER LE PAIEMENT ET ENREGISTRER LA COMMANDE
     */
    public function processCartPayment(Request $request)
    {
        // 1. Validation des données de livraison
        $request->validate([
            'phone' => 'required|string',
            'delivery_city' => 'required|string',
            'address' => 'required|string',
        ]);

        $cart = session()->get('cart');
        if(!$cart) return redirect()->route('home')->with('error', 'Votre panier est vide');

        // 2. Transaction SQL pour la sécurité des données
        return DB::transaction(function () use ($request, $cart) {
            try {
                $total_price = 0;
                $total_quantity = 0;

                foreach($cart as $item) { 
                    $total_price += $item['price'] * $item['quantity']; 
                    $total_quantity += $item['quantity']; 
                }

                // 3. Création de la commande principale
                $order = Order::create([
                    'order_number'     => 'CMD-' . strtoupper(uniqid()),
                    'user_id'          => Auth::id(),
                    'total_price'      => $total_price,
                    'quantity'         => $total_quantity,
                    'status'           => 'payé', // Simulation succès MoMo pour la démo
                    'delivery_city'    => $request->delivery_city,
                    'delivery_address' => $request->address,
                    'delivery_phone'   => $request->phone,
                ]);

                // 4. Enregistrement des articles et réduction du stock
                foreach($cart as $id => $item) {
                    OrderItem::create([
                        'order_id'          => $order->id,
                        'product_id'        => $id,
                        'quantity'          => $item['quantity'],
                        'price_at_purchase' => $item['price']
                    ]);

                    $p = Product::find($id);
                    if($p) {
                        if($p->stock_quantity < $item['quantity']) {
                            throw new \Exception("Stock insuffisant pour " . $p->name);
                        }
                        $p->decrement('stock_quantity', $item['quantity']);
                    }
                }

                // 5. Créer un enregistrement de paiement (si la table Payment existe)
                try {
                    Payment::create([
                        'user_id' => Auth::id(),
                        'order_id' => $order->id,
                        'amount' => $total_price,
                        'method' => 'mobile_money',
                        'phone' => $request->phone,
                        'reference' => 'PAY-' . strtoupper(uniqid()),
                        'status' => 'completed',
                    ]);
                } catch (\Exception $e) {
                    // Si la table Payment n'existe pas, on continue
                    Log::warning('Payment table not found, skipping payment creation');
                }

                // 6. Vider le panier
                session()->forget('cart');

                // 7. REDIRECTION AVEC MESSAGE DE SUCCÈS
                return redirect()->route('acheteur.orders.index')->with('success', 'Félicitations ! Votre paiement Mobile Money a été reçu. Votre commande ' . $order->order_number . ' est en cours de préparation.');

            } catch (\Exception $e) {
                Log::error('Erreur Paiement : ' . $e->getMessage());
                return redirect()->route('acheteur.cart.index')->with('error', 'Désolé, une erreur est survenue : ' . $e->getMessage());
            }
        });
    }

    /**
     * PAGE DE CONFIRMATION (CHECKOUT)
     */
    public function checkout($slug, Request $request)
    {
        $categories = Category::all();

        if ($slug === 'panier' || $slug === 'multi-panier') {
            $cart = session()->get('cart', []);
            if (empty($cart)) return redirect()->route('home');

            $total = 0;
            foreach($cart as $item) { $total += $item['price'] * $item['quantity']; }

            return view('acheteur.payment.checkout', [
                'cart' => $cart,
                'total' => $total,
                'type' => 'multi',
                'categories' => $categories
            ]);
        }

        $product = Product::where('slug', $slug)->firstOrFail();
        $quantity = $request->query('quantity', 1);
        $total = $product->price * $quantity;

        return view('acheteur.payment.checkout', [
            'product' => $product,
            'quantity' => $quantity,
            'total' => $total,
            'type' => 'single',
            'categories' => $categories
        ]);
    }

    /**
     * Afficher les détails d'un paiement
     */
    public function show($id)
    {
        $user = Auth::user();
        
        // Chercher d'abord dans la table Payment
        $payment = Payment::where('user_id', $user->id)
            ->with('order')
            ->find($id);
        
        if (!$payment) {
            // Sinon, chercher dans les commandes
            $order = Order::where('user_id', $user->id)
                ->with('items.product')
                ->findOrFail($id);
            
            return view('acheteur.payment.show', compact('order'));
        }
        
        return view('acheteur.payment.show', compact('payment'));
    }

    /**
     * Exporter les paiements en CSV
     */
    public function export()
    {
        $user = Auth::user();
        
        $payments = Payment::where('user_id', $user->id)
            ->with('order')
            ->get();
        
        // Si pas de paiements, exporter les commandes
        if ($payments->isEmpty()) {
            $orders = Order::where('user_id', $user->id)->get();
            
            $filename = 'paiements-' . date('Y-m-d') . '.csv';
            $handle = fopen('php://temp', 'r+');
            fputcsv($handle, ['Commande', 'Date', 'Montant', 'Statut', 'Méthode']);
            
            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_number,
                    $order->created_at->format('d/m/Y'),
                    number_format($order->total_price, 0, ',', ' ') . ' FCFA',
                    $order->status,
                    'Mobile Money'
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
        
        $filename = 'paiements-' . date('Y-m-d') . '.csv';
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Référence', 'Commande', 'Date', 'Montant', 'Statut', 'Méthode']);
        
        foreach ($payments as $payment) {
            fputcsv($handle, [
                $payment->reference,
                $payment->order->order_number ?? 'N/A',
                $payment->created_at->format('d/m/Y'),
                number_format($payment->amount, 0, ',', ' ') . ' FCFA',
                $payment->status,
                $payment->method,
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
     * Récupérer les statistiques des paiements (AJAX)
     */
    public function getStats()
    {
        $user = Auth::user();
        
        $stats = [
            'total' => Payment::where('user_id', $user->id)->count(),
            'successful' => Payment::where('user_id', $user->id)->where('status', 'completed')->count(),
            'pending' => Payment::where('user_id', $user->id)->where('status', 'pending')->count(),
            'failed' => Payment::where('user_id', $user->id)->where('status', 'failed')->count(),
            'total_amount' => Payment::where('user_id', $user->id)->where('status', 'completed')->sum('amount'),
        ];
        
        // Si pas de paiements, utiliser les commandes
        if ($stats['total'] == 0) {
            $stats = [
                'total' => Order::where('user_id', $user->id)->count(),
                'successful' => Order::where('user_id', $user->id)->where('status', 'payé')->count(),
                'pending' => Order::where('user_id', $user->id)->where('status', 'en_attente')->count(),
                'failed' => Order::where('user_id', $user->id)->where('status', 'annulé')->count(),
                'total_amount' => Order::where('user_id', $user->id)->where('status', 'payé')->sum('total_price'),
            ];
        }
        
        return response()->json($stats);
    }
}