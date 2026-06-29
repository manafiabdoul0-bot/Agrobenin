<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Pas besoin d'hériter de AdminController
    // Utilise directement Controller

    public function __construct()
    {
        // Pas de middleware ici
    }

    public function index(Request $request)
{
    $query = Product::with(['category', 'seller']);

    // Filtres
    if ($request->has('search') && !empty($request->search)) {
        $query->where(function($q) use ($request) {
            $q->where('name', 'LIKE', "%{$request->search}%")
              ->orWhere('description', 'LIKE', "%{$request->search}%");
        });
    }

    if ($request->has('category') && !empty($request->category)) {
        $query->where('category_id', $request->category);
    }

    if ($request->has('status') && !empty($request->status)) {
        $query->where('status', $request->status);
    }

    if ($request->has('min_price') && !empty($request->min_price)) {
        $query->where('price', '>=', $request->min_price);
    }

    if ($request->has('max_price') && !empty($request->max_price)) {
        $query->where('price', '<=', $request->max_price);
    }

    $products = $query->orderBy('created_at', 'desc')->paginate(15);

    $stats = [
        'total' => Product::count(),
        'disponible' => Product::where('status', 'approuve')->count(),
        'epuise' => Product::where('status', 'rejete')->count(),
        'en_attente' => Product::where('status', 'en_attente')->count(),
        // ⚠️ Supprime ou remplace 'featured' par 'is_available'
        'featured' => Product::where('is_available', true)->count(), // Utilise is_available
        'stock_faible' => Product::where('stock_quantity', '<', 10)->where('stock_quantity', '>', 0)->count(),
    ];

    $categories = Category::all();

    return view('admin.products.index', compact('products', 'stats', 'categories'));
}

    public function create()
    {
        $categories = Category::all();
        $agriculteurs = User::where('role', 'agriculteur')->get();
        return view('admin.products.create', compact('categories', 'agriculteurs'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:disponible,epuisé,en_attente',
            'unit' => 'nullable|string|max:50',
            'is_featured' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->except(['image', '_token']);
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;

        // Gérer l'image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $path = $image->storeAs('products', $filename, 'public');
            $data['image'] = $path;
        }

        $product = Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit créé avec succès.');
    }

   public function show($id)
{
    $product = Product::with(['category', 'seller'])->findOrFail($id); // ⬅️ user → seller
    
    $stats = [
        'total_orders' => 0,
        'total_sold' => 0,
        'total_revenue' => 0,
        'average_rating' => 0,
        'reviews_count' => 0,
    ];
    
    return view('admin.products.show', compact('product', 'stats'));
}
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $agriculteurs = User::where('role', 'agriculteur')->get();
        return view('admin.products.edit', compact('product', 'categories', 'agriculteurs'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:disponible,epuisé,en_attente',
            'unit' => 'nullable|string|max:50',
            'is_featured' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->except(['image', '_token', '_method']);
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $path = $image->storeAs('products', $filename, 'public');
            $data['image'] = $path;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Supprimer l'image
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit supprimé avec succès.');
    }

    // Fonctions supplémentaires
    public function updateStock(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->stock = $request->stock;
        $product->save();

        return response()->json(['success' => true]);
    }

    public function toggleFeatured($id)
    {
        $product = Product::findOrFail($id);
        $product->is_featured = !$product->is_featured;
        $product->save();

        return response()->json(['success' => true, 'featured' => $product->is_featured]);
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;
        if (empty($ids)) {
            return response()->json(['error' => 'Aucun produit sélectionné'], 400);
        }

        Product::whereIn('id', $ids)->delete();
        return response()->json(['success' => true]);
    }

    public function export()
    {
        $products = Product::with(['category', 'user'])->get();
        return response()->json(['products' => $products]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $products = Product::where('name', 'LIKE', "%{$query}%")
            ->with(['category', 'user'])
            ->take(10)
            ->get();

        return response()->json($products);
    }
}