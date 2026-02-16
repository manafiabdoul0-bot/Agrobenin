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

    // Scope pour filtrer les produits disponibles (Utile pour le jury)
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

    return round($distance, 1); // Retourne la distance en km (ex: 12.5)
}
}