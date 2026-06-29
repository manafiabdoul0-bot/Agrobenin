<?php

namespace App\Http\Controllers\Agriculteur;

use App\Http\Controllers\Controller;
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

            return view('agriculteur.dashboard', compact('products', 'totalStock', 'valeurTotale', 'ventesRealisees'));
        }

        // LOGIQUE POUR L'ACHETEUR (CLIENT)
        // Récupération des 5 derniers achats avec suivi GPS
        $orders = Order::with('items.product')->where('user_id', $user->id)->latest()->take(5)->get();
        return view('acheteur.dashboard', compact('orders'));
    }

    /**
     * FORMULAIRE DE PUBLICATION GDI
     */
    public function create()
    {
        $categories = Category::all();
        return view('agriculteur.products.create', compact('categories'));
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
        $product->department = $request->department ?? 'Bénin';
        $product->status = 'approuve';
        $product->is_available = true;
        $product->save();

        return redirect()->route('agriculteur.dashboard')->with([
            'success' => 'Votre récolte est maintenant tracée et publiée !',
            'added_product' => $product->name 
        ]);
    }

    /**
     * SUPPRESSION D'UN LOT DE RÉCOLTE
     */
    public function destroy(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée sur cette parcelle.');
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('agriculteur.dashboard')->with('success', 'Le produit a été retiré du marché.');
    }

    /**
     * GESTION DE L'INVENTAIRE (Vue Liste)
     */
    public function myProducts()
    {
        $products = Product::where('user_id', Auth::id())->with('category')->latest()->get();
        return view('agriculteur.products.index', compact('products'));
    }

    /**
     * FICHE DÉTAILLÉE DU PRODUIT (VUE PUBLIQUE)
     */
    public function show($slug)
    {
        $product = Product::with(['seller', 'category'])->where('slug', $slug)->firstOrFail();
        
        $similarProducts = Product::where('category_id', $product->category_id)
                                  ->where('id', '!=', $product->id)
                                  ->where('city', $product->city)
                                  ->take(4)
                                  ->get();

        return view('agriculteur.products.show', compact('product', 'similarProducts'));
    }

    // ============================================
    // ⚠️ NOUVELLES MÉTHODES AJOUTÉES
    // ============================================

    /**
     * FORMULAIRE D'ÉDITION D'UN PRODUIT
     */
    public function edit($id)
    {
        $product = Product::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        
        $categories = Category::all();
        
        return view('agriculteur.products.edit', compact('product', 'categories'));
    }

    /**
     * METTRE À JOUR UN PRODUIT
     */
    public function update(Request $request, $id)
    {
        $product = Product::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'latitude' => 'required',
            'longitude' => 'required',
            'city' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name) . '-' . time();
        $data['department'] = $request->department ?? 'Bénin';
        $data['is_available'] = $request->has('is_available');

        // Gestion de l'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        $product->update($data);

        return redirect()->route('agriculteur.dashboard')->with('success', 'Produit mis à jour avec succès !');
    }

    /**
     * METTRE À JOUR LE STOCK (AJAX)
     */
    public function updateStock(Request $request, $id)
    {
        $product = Product::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'stock_quantity' => 'required|integer|min:0',
        ]);

        $product->update([
            'stock_quantity' => $request->stock_quantity,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Stock mis à jour !',
            'stock' => $product->stock_quantity
        ]);
    }

    /**
     * ACTIVER/DÉSACTIVER LA DISPONIBILITÉ (AJAX)
     */
    public function toggleAvailability($id)
    {
        $product = Product::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $product->update([
            'is_available' => !$product->is_available,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Disponibilité mise à jour !',
            'is_available' => $product->is_available
        ]);
    }

    /**
     * DUPLIQUER UN PRODUIT
     */
    public function duplicate($id)
    {
        $original = Product::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $newProduct = $original->replicate();
        $newProduct->name = $original->name . ' (Copie)';
        $newProduct->slug = Str::slug($newProduct->name) . '-' . time();
        $newProduct->created_at = now();
        $newProduct->updated_at = now();
        $newProduct->save();

        return redirect()->route('agriculteur.dashboard')->with('success', 'Produit dupliqué avec succès !');
    }

    /**
     * EXPORTER LES PRODUITS EN CSV
     */
    public function export()
    {
        $products = Product::where('user_id', Auth::id())
            ->with('category')
            ->get();

        $filename = 'mes-produits-' . date('Y-m-d') . '.csv';

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Nom', 'Catégorie', 'Prix', 'Stock', 'Ville', 'Statut']);

        foreach ($products as $product) {
            fputcsv($handle, [
                $product->name,
                $product->category->name ?? 'N/A',
                $product->price,
                $product->stock_quantity,
                $product->city ?? 'N/A',
                $product->is_available ? 'Disponible' : 'Indisponible'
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
     * RECHERCHER DES PRODUITS (AJAX)
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $products = Product::where('user_id', Auth::id())
            ->where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->with('category')
            ->limit(10)
            ->get();

        return response()->json($products);
    }
}