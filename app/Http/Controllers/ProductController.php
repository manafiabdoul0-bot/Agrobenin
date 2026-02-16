<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProductController extends Controller
{
    use AuthorizesRequests;

    /**
     * DASHBOARD ÉLITE - GESTION DES KPI
     * Calcule les revenus, les stocks et les performances GDI
     */
    public function dashboard()
    {
        $user = Auth::user();

        // LOGIQUE POUR L'AGRICULTEUR (VENDEUR)
        if ($user->role === 'agriculteur') {
            $products = Product::where('user_id', $user->id)->latest()->get();
            
            // Calcul du stock total
            $totalStock = $products->sum('stock_quantity') ?? 0;
            
            // Calcul du Chiffre d'Affaires Potentiel (Prix x Quantité)
            $valeurTotale = $products->sum(function($p) {
                return $p->price * $p->stock_quantity;
            }) ?? 0;
            
            // Calcul des ventes réelles (Commandes payées liées à ses produits)
            $ventesRealisees = Order::whereHas('items', function($q) use ($user) {
                $q->whereHas('product', function($qp) use ($user) {
                    $qp->where('user_id', $user->id);
                });
            })->where('status', 'payé')->count();

            return view('dashboard', compact('products', 'totalStock', 'valeurTotale', 'ventesRealisees'));
        }

        // LOGIQUE POUR L'ACHETEUR (CLIENT)
        // Récupération des 5 derniers achats avec suivi GPS
        $orders = Order::with('items.product')->where('user_id', $user->id)->latest()->take(5)->get();
        return view('dashboard', compact('orders'));
    }

    /**
     * FORMULAIRE DE PUBLICATION GDI
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * ENREGISTREMENT SÉCURISÉ (FIX: DEPARTMENT ERROR)
     */
    public function store(Request $request)
    {
        // 1. Validation stricte
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:1',
            'latitude' => 'required',
            'longitude' => 'required',
            'city' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 2. Stockage de l'image sur le disque public
        $imagePath = $request->file('image')->store('products', 'public');

        // 3. Création de l'objet Produit (Traçabilité Sentinel)
        $product = new Product();
        $product->user_id = Auth::id();
        $product->category_id = $request->category_id;
        $product->name = $request->name;
        $product->slug = Str::slug($request->name) . '-' . time();
        $product->description = $request->description;
        $product->price = $request->price;
        $product->unit = $request->unit ?? 'kg';
        $product->stock_quantity = $request->stock_quantity;
        $product->image = $imagePath;
        $product->latitude = $request->latitude;
        $product->longitude = $request->longitude;
        $product->city = $request->city;
        
        // --- FIX : AJOUT DU DÉPARTEMENT POUR ÉVITER L'ERREUR 500 ---
        // Si le champ n'est pas dans le formulaire, on met 'Bénin' par défaut
        $product->department = $request->department ?? 'Bénin'; 
        
        $product->status = 'approuve'; // Publication immédiate pour la démo
        $product->is_available = true;
        $product->save();

        // 4. Redirection vers le Dashboard avec notification JS
        return redirect()->route('dashboard')->with([
            'success' => 'Votre récolte est maintenant tracée et publiée !',
            'added_product' => $product->name 
        ]);
    }

    /**
     * SUPPRESSION D'UN LOT DE RÉCOLTE
     */
    public function destroy(Product $product)
    {
        // Sécurité : Seul le propriétaire peut supprimer
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée sur cette parcelle.');
        }

        // Nettoyage de l'image sur le serveur
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('dashboard')->with('success', 'Le produit a été retiré du marché.');
    }

    /**
     * GESTION DE L'INVENTAIRE (Vue Liste)
     */
    public function myProducts()
    {
        $products = Product::where('user_id', Auth::id())->with('category')->latest()->get();
        return view('products.index', compact('products'));
    }

    /**
     * FICHE DÉTAILLÉE DU PRODUIT (VUE PUBLIQUE)
     */
    public function show($slug)
    {
        $product = Product::with(['seller', 'category'])->where('slug', $slug)->firstOrFail();
        
        // Suggestion de produits similaires dans la même commune
        $similarProducts = Product::where('category_id', $product->category_id)
                                  ->where('id', '!=', $product->id)
                                  ->where('city', $product->city)
                                  ->take(4)
                                  ->get();

        return view('products.show', compact('product', 'similarProducts'));
    }
}