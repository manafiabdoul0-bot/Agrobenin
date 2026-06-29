<?php

namespace App\Http\Controllers\Acheteur;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * Afficher la page des favoris
     */
    public function index()
    {
        $user = Auth::user();
        
        // Récupérer les favoris avec pagination
        $favorites = Favorite::with(['product', 'product.category', 'product.seller'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(12); // ✅ Utilisation de paginate()
        
        // Statistiques
        $totalFavorites = Favorite::where('user_id', $user->id)->count();
        $uniqueSellers = Favorite::where('user_id', $user->id)
            ->with('product')
            ->get()
            ->unique('product.user_id')
            ->count();
        $totalValue = Favorite::where('user_id', $user->id)
            ->with('product')
            ->get()
            ->sum('product.price');
        
        $categories = Category::all();
        
        // Compter le nombre d'articles dans le panier
        $cartCount = Cart::where('user_id', $user->id)->sum('quantity');
        
        return view('acheteur.favorites.index', compact(
            'favorites', 
            'categories', 
            'totalFavorites', 
            'uniqueSellers', 
            'totalValue',
            'cartCount'
        ));
    }

    /**
     * Ajouter ou retirer un favori (AJAX)
     */
    public function toggle($product_id)
    {
        $user_id = Auth::id();
        
        $exists = Favorite::where('user_id', $user_id)
            ->where('product_id', $product_id)
            ->first();

        if ($exists) {
            $exists->delete();
            return response()->json([
                'success' => true,
                'status' => 'removed',
                'message' => 'Produit retiré des favoris'
            ]);
        } else {
            Favorite::create([
                'user_id' => $user_id,
                'product_id' => $product_id
            ]);
            return response()->json([
                'success' => true,
                'status' => 'added',
                'message' => 'Produit ajouté aux favoris'
            ]);
        }
    }

    /**
     * Ajouter un favori au panier
     */
    public function addToCart($id)
    {
        $user = Auth::user();
        
        $favorite = Favorite::where('user_id', $user->id)
            ->with('product')
            ->findOrFail($id);
        
        $product = $favorite->product;
        
        // Vérifier le stock
        if ($product->stock_quantity < 1) {
            return back()->with('error', 'Ce produit n\'est plus disponible.');
        }
        
        // Ajouter au panier
        $cartItem = Cart::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();
        
        if ($cartItem) {
            if ($cartItem->quantity >= $product->stock_quantity) {
                return back()->with('error', 'Stock insuffisant.');
            }
            $cartItem->quantity += 1;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }
        
        return redirect()->route('acheteur.cart.index')
            ->with('success', 'Produit ajouté au panier.');
    }

    /**
     * Ajouter tous les favoris au panier
     */
    public function addAllToCart()
    {
        $user = Auth::user();
        
        $favorites = Favorite::where('user_id', $user->id)
            ->with('product')
            ->get();
        
        if ($favorites->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun favori à ajouter.'
            ]);
        }
        
        $added = 0;
        foreach ($favorites as $fav) {
            $product = $fav->product;
            
            if ($product->stock_quantity < 1) {
                continue;
            }
            
            $cartItem = Cart::where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->first();
            
            if ($cartItem) {
                if ($cartItem->quantity < $product->stock_quantity) {
                    $cartItem->quantity += 1;
                    $cartItem->save();
                    $added++;
                }
            } else {
                Cart::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'quantity' => 1,
                ]);
                $added++;
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => $added . ' produit(s) ajouté(s) au panier.'
        ]);
    }

    /**
     * Supprimer tous les favoris
     */
    public function removeAll()
    {
        $user = Auth::user();
        
        $count = Favorite::where('user_id', $user->id)->count();
        Favorite::where('user_id', $user->id)->delete();
        
        return response()->json([
            'success' => true,
            'message' => $count . ' favori(s) supprimé(s).'
        ]);
    }

    /**
     * Récupérer le nombre de favoris (AJAX)
     */
    public function count()
    {
        $user = Auth::user();
        
        $count = Favorite::where('user_id', $user->id)->count();
        
        return response()->json([
            'count' => $count
        ]);
    }

    /**
     * Vérifier si un produit est en favori (AJAX)
     */
    public function check($product_id)
    {
        $user = Auth::user();
        
        $exists = Favorite::where('user_id', $user->id)
            ->where('product_id', $product_id)
            ->exists();
        
        return response()->json([
            'is_favorite' => $exists
        ]);
    }
}