<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',           // ⬅️ AJOUTE CETTE COLONNE
        'product_id',
        'quantity',
        'amount',
        'fees',               // ⬅️ AJOUTE CETTE COLONNE
        'total',              // ⬅️ AJOUTE CETTE COLONNE
        'transaction_id',
        'reference',          // ⬅️ AJOUTE CETTE COLONNE
        'status',
        'method',             // ⬅️ AJOUTE CETTE COLONNE
        'provider',           // ⬅️ AJOUTE CETTE COLONNE
        'phone_number',       // ⬅️ AJOUTE CETTE COLONNE
        'card_last_four',     // ⬅️ AJOUTE CETTE COLONNE
        'paid_at',            // ⬅️ AJOUTE CETTE COLONNE
        'refunded_at',        // ⬅️ AJOUTE CETTE COLONNE
        'notes',              // ⬅️ AJOUTE CETTE COLONNE
        'response_data',      // ⬅️ AJOUTE CETTE COLONNE
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'fees' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_at' => 'datetime',
        'refunded_at' => 'datetime',
        'response_data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation avec l'utilisateur (acheteur)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec le produit
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relation avec la commande
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Vérifier si le paiement est approuvé
     */
    public function isApproved()
    {
        return $this->status === 'payé' || $this->status === 'approved';
    }

    /**
     * Scope pour les paiements en attente
     */
    public function scopePending($query)
    {
        return $query->where('status', 'en_attente')->orWhere('status', 'pending');
    }

    /**
     * Scope pour les paiements payés
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'payé')->orWhere('status', 'approved');
    }

    /**
     * Scope pour les paiements échoués
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'échoué')->orWhere('status', 'failed');
    }

    /**
     * Scope pour les paiements remboursés
     */
    public function scopeRefunded($query)
    {
        return $query->where('status', 'remboursé')->orWhere('status', 'refunded');
    }

    /**
     * Générer une référence unique
     */
    public function generateReference()
    {
        return 'PAY-' . strtoupper(uniqid()) . '-' . date('Ymd');
    }

    /**
     * Accesseur pour le libellé du statut
     */
    public function getStatusLabelAttribute()
    {
        $labels = [
            'en_attente' => '🟡 En attente',
            'pending' => '🟡 En attente',
            'payé' => '✅ Payé',
            'approved' => '✅ Payé',
            'échoué' => '❌ Échoué',
            'failed' => '❌ Échoué',
            'remboursé' => '🔄 Remboursé',
            'refunded' => '🔄 Remboursé',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    /**
     * Accesseur pour le libellé du moyen de paiement
     */
    public function getMethodLabelAttribute()
    {
        $labels = [
            'mobile_money' => '📱 Mobile Money',
            'carte_bancaire' => '💳 Carte bancaire',
            'especes' => '💰 Espèces',
            'virement' => '🏦 Virement',
            'card' => '💳 Carte bancaire',
            'cash' => '💰 Espèces',
            'bank_transfer' => '🏦 Virement',
        ];
        return $labels[$this->method] ?? $this->method;
    }
}