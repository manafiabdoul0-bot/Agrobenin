<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProductPolicy
{
    /**
     * N'importe quel utilisateur connecté peut voir la liste technique
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * N'importe quel utilisateur connecté peut voir un produit
     */
    public function view(User $user, Product $product): bool
    {
        return true;
    }

    /**
     * SEULS LES AGRICULTEURS peuvent créer des produits
     */
    public function create(User $user): bool
    {
        return $user->role === 'agriculteur';
    }

    /**
     * SEUL LE PROPRIÉTAIRE peut modifier son produit
     */
    public function update(User $user, Product $product): bool
    {
        return $user->id === $product->user_id;
    }

    /**
     * SEUL LE PROPRIÉTAIRE peut supprimer son produit
     */
    public function delete(User $user, Product $product): bool
    {
        return $user->id === $product->user_id;
    }

    /**
     * Cas d'administration (Optionnel : si tu as un rôle admin)
     */
    public function deleteAny(User $user): bool
    {
        return $user->role === 'admin';
    }
}