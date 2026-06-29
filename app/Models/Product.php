<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'name', 'slug', 'description', 'price', 
        'unit', 'stock_quantity', 'image', 'latitude', 'longitude', 
        'address', 'city', 'department', 'is_available', 'status'
    ];

    // Relation : appartient à un agriculteur
    public function seller()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relation : appartient à une catégorie
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relation : a des items dans les commandes
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relation : a des commandes via les items
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items')
                    ->withPivot('quantity', 'price_at_purchase');
    }

    // Scope pour filtrer les produits disponibles
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)->where('status', 'approuve');
    }

    /**
     * Calcule la distance entre le produit et l'utilisateur
     */
    public function getDistance($userLat, $userLng)
    {
        if (!$userLat || !$userLng || !$this->latitude || !$this->longitude) {
            return null;
        }

        $earthRadius = 6371; // Rayon de la terre en km

        $dLat = deg2rad($this->latitude - $userLat);
        $dLon = deg2rad($this->longitude - $userLng);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($userLat)) * cos(deg2rad($this->latitude)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c;

        return round($distance, 1); // Retourne la distance en km
    }

    /**
     * Vérifier si le produit est en stock
     */
    public function isInStock()
    {
        return $this->stock_quantity > 0;
    }

    /**
     * Vérifier si le produit est disponible
     */
    public function isAvailable()
    {
        return $this->is_available && $this->status === 'approuve' && $this->stock_quantity > 0;
    }

    /**
     * Récupérer le nom du vendeur
     */
    public function getSellerNameAttribute()
    {
        return $this->seller ? $this->seller->name : 'N/A';
    }

    /**
     * Récupérer le prix formaté
     */
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 0, ',', ' ') . ' FCFA';
    }
}