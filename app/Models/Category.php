<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    // Mise à jour du fillable pour inclure les zones, les détails et le parent_id
    protected $fillable = [
        'name', 
        'slug', 
        'description', 
        'details', 
        'zones', 
        'image', 
        'icon', 
        'parent_id'
    ];

    /**
     * Relation pour récupérer les produits directs de cette catégorie
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * CETTE FONCTION EST LA CLÉ : 
     * Elle permet de récupérer les "sous-diversités" (les enfants) 
     * qui auront chacune leur propre image.
     */
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    /**
     * Relation inverse pour savoir de quelle catégorie mère dépend cette diversité
     */
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
}