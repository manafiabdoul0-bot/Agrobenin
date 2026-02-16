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
        'quantity',      // AJOUTÉ : Indispensable pour enregistrer le total d'articles
        'total_price', 
        'status', 
        'delivery_city', 
        'delivery_address', 
        'delivery_phone'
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
            default      => 'En attente de paiement',
        };
    }
public function getStatusColorAttribute()
{
    return match($this->status) {
        'payé'       => 'green',
        'en_route'   => 'amber', // La couleur pour "en_route"
        'livré'      => 'blue',
        'annulé'     => 'red',
        default      => 'slate',
    };
}
}