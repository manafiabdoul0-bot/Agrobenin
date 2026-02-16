<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * MODEL ORDERITEM - GESTION DES ARTICLES DU PANIER
 * Version : Soutenance Pro
 */
class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'order_items';

    // On autorise price_at_purchase pour correspondre à ta BDD
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price_at_purchase', 
        
    ];

    /**
     * RELATION : Vers la commande parente
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * RELATION : Vers le produit acheté
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * ACCESSEUR PRO : Calcul du sous-total de la ligne
     * Utilisation : $item->total_price_formatted
     */
    public function getTotalAttribute()
    {
        return $this->price_at_purchase * $this->quantity;
    }
}