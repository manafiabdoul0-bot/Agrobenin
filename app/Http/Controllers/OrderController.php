<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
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
                        'price_at_purchase' => $details['price'], // CORRIGÉ : Nom exact BDD
                    ]);

                    // 3. Déduction automatique du stock
                    $product->decrement('stock_quantity', $details['quantity']);
                }

                session()->forget('cart'); // On vide le panier

                return redirect()->route('orders.my_purchases')->with('success', 'Félicitations ! Votre paiement MoMo est validé. Commande : ' . $order->order_number);

            } catch (\Exception $e) {
                Log::error('Erreur Commande : ' . $e->getMessage());
                return redirect()->route('cart.index')->with('error', 'Erreur : ' . $e->getMessage());
            }
        });
    }

    /**
     * CÔTÉ ACHETEUR : Suivre mes achats (Design Elite)
     */
    public function myOrders()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
            
        return view('orders.my_purchases', compact('orders'));
    }

    /**
     * CÔTÉ AGRICULTEUR : Liste des ventes (Gestion des colis)
     */
    public function mySales()
    {
        // On récupère les articles vendus qui appartiennent à cet agriculteur
        $sales = OrderItem::with(['product', 'order.user'])
            ->whereHas('product', function($query) {
                $query->where('user_id', Auth::id());
            })
            ->latest()
            ->get();

        return view('orders.my_sales', compact('sales'));
    }

    /**
     * MISE À JOUR DU STATUT (Logistique Agriculteur)
     */
    public function updateItemStatus(Request $request, $id)
    {
        // On récupère l'article vendu
        $item = OrderItem::findOrFail($id);
        
        // Sécurité : Vérifier que c'est bien le produit de cet agriculteur
        if ($item->product->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée');
        }

        // On met à jour le statut de l'article (ou de la commande selon ton choix)
        // Ici on met à jour l'article pour permettre des livraisons partielles
        $item->update(['status' => $request->status]);

        return back()->with('success', 'Le statut du colis a été mis à jour.');
    }

    /**
     * RADAR LOGISTIQUE GDI (Suivi Global)
     */
    public function logisticsIndex()
    {
        $user = Auth::user();

        // Récupérer toutes les livraisons actives pour cet agriculteur
        $activeDeliveries = OrderItem::with(['product', 'order.user'])
            ->whereHas('product', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->whereHas('order', function($query) {
                $query->whereIn('status', ['payé', 'en_route']);
            })
            ->get();

        return view('orders.logistics_index', compact('activeDeliveries'));
    }

    /**
     * TRACKING GPS INDIVIDUEL (Vue Client)
     */
    public function trackLogistics($id)
    {
        $order = Order::with(['items.product.seller', 'user'])->findOrFail($id);
        
        // Simulation de la position du livreur (milieu du trajet entre champ et client)
        $delivery_lat = ($order->items[0]->product->latitude + 6.3654) / 2;
        $delivery_lng = ($order->items[0]->product->longitude + 2.4183) / 2;

        return view('pages.logistics_track', compact('order', 'delivery_lat', 'delivery_lng'));
    }
}