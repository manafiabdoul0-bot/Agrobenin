<?php

namespace App\Http\Controllers\Agriculteur;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // ============================================
        // STATISTIQUES PRODUITS
        // ============================================
        $productsCount = Product::where('user_id', $user->id)->count();
        $totalStock = Product::where('user_id', $user->id)->sum('stock_quantity');
        
        // ============================================
        // STATISTIQUES VENTES
        // ============================================
        $salesCount = Order::whereHas('items.product', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->count();
        
        $pendingOrders = Order::whereHas('items.product', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'en_attente')->count();
        
        $totalRevenue = Order::whereHas('items.product', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'livrée')->sum('total_price');
        
        // ============================================
        // DERNIÈRES COMMANDES
        // ============================================
        $recentOrders = Order::whereHas('items.product', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with('user')->orderBy('created_at', 'desc')->limit(5)->get();
        
        // ============================================
        // LISTE DES PRODUITS (POUR LE TABLEAU)
        // ============================================
        $products = Product::where('user_id', $user->id)
            ->with('category')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // ============================================
        // DONNÉES POUR LE GRAPHIQUE (7 derniers jours)
        // ============================================
        $chartLabels = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
        $chartData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $total = Order::whereHas('items.product', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->whereDate('created_at', $date)
            ->where('status', 'livrée')
            ->sum('total_price');
            
            $chartData[] = $total;
        }
        
        // ============================================
        // RENVOI VERS LA VUE
        // ============================================
        return view('agriculteur.dashboard', compact(
            'products',        // ⚠️ AJOUTÉ : pour le tableau des produits
            'productsCount',
            'totalStock',
            'salesCount',
            'pendingOrders',
            'totalRevenue',
            'recentOrders',
            'chartLabels',
            'chartData'
        ));
    }
    
    // Récupérer les stats en AJAX (optionnel)
    public function getStats()
    {
        $user = Auth::user();
        
        return response()->json([
            'products_count' => Product::where('user_id', $user->id)->count(),
            'total_stock' => Product::where('user_id', $user->id)->sum('stock_quantity'),
            'sales_count' => Order::whereHas('items.product', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->count(),
            'pending_orders' => Order::whereHas('items.product', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->where('status', 'en_attente')->count(),
            'total_revenue' => Order::whereHas('items.product', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->where('status', 'livrée')->sum('total_price'),
        ]);
    }
}