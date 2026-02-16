<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

protected $fillable = [
    'name', 
    'email', 
    'password', 
    'phone', 
    'role', 
    'address', 
    'city', 
    'ifu_number',    // Ajouté : Numéro NPI / NIN
    'id_card_image', // Ajouté : Chemin de la photo de la carte
];
    protected $hidden = [
        'password', 'remember_token',
    ];

    // Un utilisateur (agriculteur) peut avoir plusieurs produits
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Un utilisateur (acheteur) peut passer plusieurs commandes
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}