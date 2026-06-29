<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. NETTOYAGE DES UTILISATEURS (pour éviter les erreurs de doublons d'email)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. CRÉATION DES CATÉGORIES (Les 9 familles + toutes les diversités)
        // Ce seeder doit être lancé en premier
        $this->call(CategorySeeder::class);

        // 3. CRÉATION DE L'UTILISATEUR VENDEUR (AGRICULTEUR)
        // On lui ajoute un IFU/NPI et une image de carte par défaut
        $vendeur = User::create([
            'name' => 'Abdoul Vendeur',
            'email' => 'test@example.com',
            'phone' => '22990000000',
            'role' => 'agriculteur',
            'ifu_number' => '123456789012', // NPI fictif pour le test
            'id_card_image' => 'identity_cards/default_card.jpg',
            'password' => Hash::make('password'),
        ]);

        // 4. CRÉATION DE L'UTILISATEUR ACHETEUR (CLIENT)
        User::create([
            'name' => 'Client Bénin',
            'email' => 'client@example.com',
            'phone' => '22991000000',
            'role' => 'acheteur',
            'ifu_number' => '987654321098', // NPI fictif pour le test
            'id_card_image' => 'identity_cards/default_card.jpg',
            'password' => Hash::make('password'),
        ]);

        // 5. CRÉATION DES PRODUITS (CATALOGUE UNIQUE)
        // Ce seeder va parcourir les diversités et créer UN SEUL produit par diversité
       $this->call([
    CategorySeeder::class,
    ProductSeeder::class,
    OrderSeeder::class,
    FavoritesSeeder::class,
    AdminUserSeeder::class,
]);
    }
    
}