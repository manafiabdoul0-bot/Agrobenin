<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    // Afficher la page des favoris
    public function index()
    {
        // On récupère les favoris de l'utilisateur connecté avec les infos produits
        $favorites = Favorite::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $categories = Category::all();
        
        return view('pages.favorites', compact('favorites', 'categories'));
    }

    // Ajouter ou retirer un favori
    public function toggle($product_id)
    {
        $user_id = Auth::id();
        $exists = Favorite::where('user_id', $user_id)
            ->where('product_id', $product_id)
            ->first();

        if ($exists) {
            $exists->delete();
            return response()->json(['status' => 'removed']);
        } else {
            Favorite::create([
                'user_id' => $user_id,
                'product_id' => $product_id
            ]);
            return response()->json(['status' => 'added']);
        }
    }
}