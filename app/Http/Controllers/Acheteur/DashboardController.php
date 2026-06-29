<?php

namespace App\Http\Controllers\Acheteur;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Favorite;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $ordersCount = Order::where('user_id', $user->id)->count();
        $favoritesCount = Favorite::where('user_id', $user->id)->count();
        $cartCount = Cart::where('user_id', $user->id)->count();
        
        $pendingOrders = Order::where('user_id', $user->id)
            ->where('status', 'en_attente')->count();
        
        $deliveringCount = Order::where('user_id', $user->id)
            ->where('status', 'en_livraison')->count();
        
        $recentOrders = Order::where('user_id', $user->id)
            ->with(['items.product'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('acheteur.dashboard', compact(
            'ordersCount', 'favoritesCount', 'cartCount',
            'pendingOrders', 'deliveringCount', 'recentOrders'
        ));
    }
}