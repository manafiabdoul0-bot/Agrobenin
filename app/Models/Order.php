<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number', 
        'user_id', 
        'product_id', 
        'quantity',
        'total_price', 
        'status', 
        'delivery_city', 
        'delivery_address', 
        'delivery_phone',
        'payment_method',
        'payment_status',
    ];

    /**
     * RELATIONS
     */

    // Une commande globale contient plusieurs articles détaillés (le panier)
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // L'acheteur (Client) qui a passé la commande
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Le produit (uniquement si achat direct d'un seul article)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // ✅ AJOUT : RELATION AVEC LE PAIEMENT
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // ✅ AJOUT : RELATION AVEC LES PAIEMENTS (si plusieurs)
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * FONCTIONS "PRO" POUR LA VUE (Soutenance)
     * Ces fonctions permettent d'afficher des badges de couleur facilement
     */

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'payé'       => 'Payé (En préparation)',
            'en_route'   => 'En cours de livraison',
            'livré'      => 'Livraison effectuée',
            'annulé'     => 'Commande annulée',
            'en_attente' => 'En attente de paiement',
            'confirmée'  => 'Confirmée',
            'expédiée'   => 'Expédiée',
            default      => 'En attente de paiement',
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'payé'       => 'success',
            'en_route'   => 'warning',
            'livré'      => 'info',
            'annulé'     => 'danger',
            'en_attente' => 'warning',
            'confirmée'  => 'primary',
            'expédiée'   => 'primary',
            default      => 'secondary',
        };
    }
}