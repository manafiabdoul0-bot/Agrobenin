<?php

namespace App\Http\Controllers\Agriculteur;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogisticController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $activeDeliveries = OrderItem::with(['product', 'order.user'])
            ->whereHas('product', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->whereHas('order', function($query) {
                $query->whereIn('status', ['payé', 'confirmée', 'en_preparation', 'expédiée', 'en_livraison']);
            })
            ->get();

        return view('agriculteur.logistics.index', compact('activeDeliveries'));
    }

    public function show($id)
    {
        $item = OrderItem::with(['product', 'order.user'])
            ->whereHas('product', function($q) {
                $q->where('user_id', Auth::id());
            })
            ->findOrFail($id);

        return view('agriculteur.logistics.show', compact('item'));
    }

    public function updateStatus(Request $request, $id)
    {
        $item = OrderItem::whereHas('product', function($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($id);

        $item->update(['status' => $request->status]);

        return response()->json(['success' => true, 'status' => $item->status]);
    }
}