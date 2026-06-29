<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['user']);

        // Filtres
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference', 'LIKE', "%{$search}%")
                  ->orWhere('transaction_id', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        if ($request->has('method') && !empty($request->method)) {
            $query->where('method', $request->method);
        }

        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(15);

        $stats = [
            'total' => Payment::count(),
            'total_amount' => Payment::where('status', 'payé')->orWhere('status', 'approved')->sum('amount'),
            'en_attente' => Payment::where('status', 'en_attente')->orWhere('status', 'pending')->count(),
            'paye' => Payment::where('status', 'payé')->orWhere('status', 'approved')->count(),
            'echoue' => Payment::where('status', 'échoué')->orWhere('status', 'failed')->count(),
            'rembourse' => Payment::where('status', 'remboursé')->orWhere('status', 'refunded')->count(),
            'today' => Payment::whereDate('created_at', today())->count(),
            'today_amount' => Payment::whereDate('created_at', today())->where('status', 'payé')->orWhere('status', 'approved')->sum('amount'),
        ];

        $methods = ['mobile_money', 'carte_bancaire', 'especes', 'virement'];
        $statuses = ['en_attente', 'payé', 'échoué', 'remboursé'];

        return view('admin.payments.index', compact('payments', 'stats', 'methods', 'statuses'));
    }

   public function show($id)
{
    $payment = Payment::with(['user', 'product'])->findOrFail($id);
    
    // Récupérer la commande si elle existe
    if ($payment->order_id) {
        try {
            $payment->load(['order' => function($query) {
                $query->with('items.product');
            }]);
        } catch (\Exception $e) {
            // La relation order n'existe pas encore
        }
    }
    
    return view('admin.payments.show', compact('payment'));
}

    public function edit($id)
    {
        $payment = Payment::with(['user'])->findOrFail($id);
        $statuses = ['en_attente', 'payé', 'échoué', 'remboursé'];
        $methods = ['mobile_money', 'carte_bancaire', 'especes', 'virement'];
        return view('admin.payments.edit', compact('payment', 'statuses', 'methods'));
    }

    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:en_attente,payé,échoué,remboursé',
            'method' => 'nullable|in:mobile_money,carte_bancaire,especes,virement',
            'transaction_id' => 'nullable|string|unique:payments,transaction_id,' . $id,
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $oldStatus = $payment->status;
        $payment->update($request->all());

        // Si le paiement est payé, mettre à jour la commande
        if (($payment->status === 'payé' || $payment->status === 'approved') && $oldStatus !== 'payé' && $oldStatus !== 'approved') {
            $payment->paid_at = now();
            $payment->save();

            // Mettre à jour le statut de paiement de la commande
            if ($payment->order_id) {
                $order = Order::find($payment->order_id);
                if ($order) {
                    $order->payment_status = 'payé';
                    $order->save();
                }
            }
        }

        // Si le paiement est remboursé
        if (($payment->status === 'remboursé' || $payment->status === 'refunded') && $oldStatus !== 'remboursé' && $oldStatus !== 'refunded') {
            $payment->refunded_at = now();
            $payment->save();

            if ($payment->order_id) {
                $order = Order::find($payment->order_id);
                if ($order) {
                    $order->payment_status = 'remboursé';
                    $order->save();
                }
            }
        }

        // Notification
        if ($payment->user) {
            $payment->user->notifications()->create([
                'type' => 'payment_updated',
                'title' => 'Paiement mis à jour',
                'message' => "Votre paiement #{$payment->reference} est maintenant {$payment->status}.",
                'link' => route('admin.payments.show', $payment->id),
                'is_read' => false,
            ]);
        }

        return redirect()->route('admin.payments.index')
            ->with('success', 'Paiement mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        
        if ($payment->status === 'payé' || $payment->status === 'approved') {
            return redirect()->back()->with('error', 'Impossible de supprimer un paiement déjà effectué.');
        }

        $payment->delete();

        return redirect()->route('admin.payments.index')
            ->with('success', 'Paiement supprimé avec succès.');
    }

    public function refund(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        if ($payment->status !== 'payé' && $payment->status !== 'approved') {
            return redirect()->back()->with('error', 'Seul un paiement effectué peut être remboursé.');
        }

        $payment->status = 'remboursé';
        $payment->refunded_at = now();
        $payment->save();

        // Mettre à jour la commande
        if ($payment->order_id) {
            $order = Order::find($payment->order_id);
            if ($order) {
                $order->payment_status = 'remboursé';
                $order->save();
            }
        }

        // Notification
        if ($payment->user) {
            $payment->user->notifications()->create([
                'type' => 'payment_refunded',
                'title' => 'Paiement remboursé',
                'message' => "Votre paiement #{$payment->reference} a été remboursé.",
                'link' => route('admin.payments.show', $payment->id),
                'is_read' => false,
            ]);
        }

        return redirect()->route('admin.payments.index')
            ->with('success', 'Paiement remboursé avec succès.');
    }

    public function export()
    {
        $payments = Payment::with(['user'])->get();
        return response()->json(['payments' => $payments]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $payments = Payment::where('reference', 'LIKE', "%{$query}%")
            ->orWhere('transaction_id', 'LIKE', "%{$query}%")
            ->orWhereHas('user', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })
            ->with(['user'])
            ->take(10)
            ->get();

        return response()->json($payments);
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;
        if (empty($ids)) {
            return response()->json(['error' => 'Aucun paiement sélectionné'], 400);
        }

        Payment::whereIn('id', $ids)->delete();
        return response()->json(['success' => true]);
    }
}