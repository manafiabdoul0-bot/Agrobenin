<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Category;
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

                // 5. Vider le panier
                session()->forget('cart');

                // 6. REDIRECTION AVEC MESSAGE DE SUCCÈS (Déclenche le SweetAlert)
                return redirect()->route('orders.my_purchases')->with('success', 'Félicitations ! Votre paiement Mobile Money a été reçu. Votre commande ' . $order->order_number . ' est en cours de préparation.');

            } catch (\Exception $e) {
                Log::error('Erreur Paiement : ' . $e->getMessage());
                return redirect()->route('cart.index')->with('error', 'Désolé, une erreur est survenue : ' . $e->getMessage());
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

            return view('orders.checkout', [
                'cart' => $cart,
                'total' => $total,
                'type' => 'multi',
                'categories' => $categories
            ]);
        }

        $product = Product::where('slug', $slug)->firstOrFail();
        $quantity = $request->query('quantity', 1);
        $total = $product->price * $quantity;

        return view('orders.checkout', [
            'product' => $product,
            'quantity' => $quantity,
            'total' => $total,
            'type' => 'single',
            'categories' => $categories
        ]);
    }
}