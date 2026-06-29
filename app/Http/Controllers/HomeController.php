<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * PAGE D'ACCUEIL (Landing Page)
     */
    public function index()
    {
        // 1. FIX : On ne prend que les 9 GRANDES FAMILLES (parent_id est vide)
        $categories = Category::whereNull('parent_id')->get();
        
        $products = Product::with(['category', 'seller'])->where('status', 'approuve')->latest()->get();
        
        // 2. Préparation des sections
        $nouveautes = $products->take(8);
        $paniers = $products->filter(fn($p) => str_contains(strtolower($p->name), 'panier'))->take(4);
        if($paniers->isEmpty()) { $paniers = $products->take(4); }

        $isSearch = false;
        $search = '';

        return view('public.welcome', compact('categories', 'products', 'nouveautes', 'paniers', 'isSearch', 'search'));
    }

    /**
     * MOTEUR DE RECHERCHE
     */
    public function search(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category');
        
        // FIX : Uniquement les grands rayons dans le dropdown de recherche
        $categories = Category::whereNull('parent_id')->get(); 

        $query = Product::with(['category', 'seller'])->where('status', 'approuve');

        if ($request->filled('search')) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->latest()->get();

        return view('public.search_results', compact('products', 'search', 'categories'));
    }

    /**
     * PAGE D'UN RAYON (Branche)
     */
    public function category($slug)
    {
        // 1. Trouver la catégorie avec ses diversités
        $category = Category::with('children')->where('slug', $slug)->firstOrFail();

        // 2. Les sous-catégories (Gombo, Maïs, etc.)
        $subCategories = $category->children;

        // 3. Les produits
        $products = Product::where('category_id', $category->id)
                    ->where('status', 'approuve')
                    ->latest()
                    ->get();

        // FIX : Uniquement les grands rayons pour le menu de navigation
        $categories = Category::whereNull('parent_id')->get(); 

        return view('public.category_products', compact('category', 'products', 'categories', 'subCategories'));
    }

    /**
     * MARCHÉ DE GROS B2B
     */
    public function wholesale()
    {
        // FIX : Uniquement les grands rayons
        $categories = Category::whereNull('parent_id')->get();
        $wholesaleProducts = Product::where('stock_quantity', '>=', 20)->latest()->get();
        
        return view('public.wholesale', compact('wholesaleProducts', 'categories'));
    }

    public function satellite()
    {
        $products = Product::all();
        return view('public.satellite', compact('products'));
    }
}