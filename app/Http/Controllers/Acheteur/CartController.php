<?php

namespace App\Http\Controllers\Acheteur;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Afficher le panier
     */
    public function index()
    {
        $user = Auth::user();
        
        // Récupérer les articles du panier
        $cartItems = Cart::where('user_id', $user->id)
            ->with('product')
            ->get();
        
        // Calculer le sous-total
        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });
        
        // Frais de livraison (gratuit si > 50000 CFA)
        $shipping = $subtotal > 50000 ? 0 : 2000;
        $total = $subtotal + $shipping;
        
        // Compter les articles
        $cartCount = $cartItems->sum('quantity');
        
        $categories = Category::all();
        
        return view('acheteur.cart.index', compact('cartItems', 'subtotal', 'shipping', 'total', 'cartCount', 'categories'));
    }

    /**
     * Ajouter un produit au panier
     */
    public function add(Request $request, $productId)
    {
        $user = Auth::user();
        $product = Product::findOrFail($productId);
        
        // Vérifier le stock
        if ($product->stock_quantity < 1) {
            return response()->json([
                'success' => false,
                'message' => 'Ce produit n\'est plus disponible en stock.'
            ], 400);
        }
        
        // Vérifier si le produit est déjà dans le panier
        $cartItem = Cart::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();
        
        if ($cartItem) {
            // Vérifier si on peut ajouter plus
            $newQuantity = $cartItem->quantity + 1;
            if ($newQuantity > $product->stock_quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Quantité demandée supérieure au stock disponible.'
                ], 400);
            }
            
            $cartItem->quantity = $newQuantity;
            $cartItem->save();
        } else {
            // Créer une nouvelle entrée
            Cart::create([
                'user_id' => $user->id,
                'product_id' => $productId,
                'quantity' => 1,
            ]);
        }
        
        // Compter le nombre d'articles dans le panier
        $cartCount = Cart::where('user_id', $user->id)->sum('quantity');
        
        return response()->json([
            'success' => true,
            'message' => $product->name . ' ajouté au panier !',
            'cartCount' => $cartCount,
        ]);
    }

    /**
     * Mettre à jour la quantité
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $cartItem = Cart::where('user_id', $user->id)->findOrFail($id);
        
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);
        
        // Vérifier le stock
        if ($request->quantity > $cartItem->product->stock_quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Quantité demandée supérieure au stock disponible.'
            ], 400);
        }
        
        $cartItem->quantity = $request->quantity;
        $cartItem->save();
        
        // Recalculer les totaux
        $cartItems = Cart::where('user_id', $user->id)->with('product')->get();
        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });
        $shipping = $subtotal > 50000 ? 0 : 2000;
        $total = $subtotal + $shipping;
        
        return response()->json([
            'success' => true,
            'message' => 'Quantité mise à jour.',
            'item_total' => $cartItem->product->price * $cartItem->quantity,
            'subtotal' => $subtotal,
            'total' => $total,
            'shipping' => $shipping
        ]);
    }

    /**
     * Supprimer un article du panier
     */
    public function remove($id)
    {
        $user = Auth::user();
        $cartItem = Cart::where('user_id', $user->id)->findOrFail($id);
        $productName = $cartItem->product->name;
        $cartItem->delete();
        
        // Recalculer le nombre d'articles
        $cartCount = Cart::where('user_id', $user->id)->sum('quantity');
        
        return response()->json([
            'success' => true,
            'message' => $productName . ' retiré du panier.',
            'cartCount' => $cartCount
        ]);
    }

    /**
     * Vider le panier
     */
    public function clear()
    {
        $user = Auth::user();
        Cart::where('user_id', $user->id)->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Panier vidé avec succès.'
        ]);
    }

    /**
     * Page de checkout
     */
    public function checkout()
    {
        $user = Auth::user();
        
        $cartItems = Cart::where('user_id', $user->id)
            ->with('product')
            ->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('acheteur.cart.index')
                ->with('error', 'Votre panier est vide.');
        }
        
        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });
        
        $shipping = $subtotal > 50000 ? 0 : 2000;
        $total = $subtotal + $shipping;
        $categories = Category::all();
        
        return view('acheteur.cart.checkout', compact('cartItems', 'subtotal', 'shipping', 'total', 'categories'));
    }
}