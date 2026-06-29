<?php

namespace App\Http\Controllers\Agriculteur;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * CÔTÉ AGRICULTEUR : Liste des ventes (Gestion des colis)
     */
    public function mySales()
    {
        // On récupère les articles vendus qui appartiennent à cet agriculteur
        $sales = OrderItem::with(['product', 'order.user'])
            ->whereHas('product', function($query) {
                $query->where('user_id', Auth::id());
            })
            ->latest()
            ->get();

        return view('agriculteur.orders.sales', compact('sales'));
    }

    /**
     * MISE À JOUR DU STATUT (Logistique Agriculteur)
     */
    public function updateItemStatus(Request $request, $id)
    {
        // On récupère l'article vendu
        $item = OrderItem::findOrFail($id);
        
        // Sécurité : Vérifier que c'est bien le produit de cet agriculteur
        if ($item->product->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée');
        }

        // On met à jour le statut de l'article
        $item->update(['status' => $request->status]);

        return back()->with('success', 'Le statut du colis a été mis à jour.');
    }

    /**
     * RADAR LOGISTIQUE GDI (Suivi Global)
     */
    public function logisticsIndex()
    {
        $user = Auth::user();

        // Récupérer toutes les livraisons actives pour cet agriculteur
        $activeDeliveries = OrderItem::with(['product', 'order.user'])
            ->whereHas('product', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->whereHas('order', function($query) {
                $query->whereIn('status', ['payé', 'en_route']);
            })
            ->get();

        return view('agriculteur.logistics.index', compact('activeDeliveries'));
    }
}