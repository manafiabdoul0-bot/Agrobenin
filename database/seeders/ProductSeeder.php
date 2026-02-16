<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Product::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $user = User::where('role', 'agriculteur')->first();

        // BASE DE DONNÉES UNIQUE (On aligne exactement sur les noms du CategorySeeder)
        $catalogue = [
            'Céréales du Bénin' => [
                'Maïs Blanc (Banikoara)'    => ['https://i.pinimg.com/736x/1a/9f/32/1a9f320203abcb058fa5b54a1f9a2842.jpg', 'Banikoara', 12000],
                'Maïs Jaune (Kandi)'        => ['https://i.pinimg.com/736x/5a/28/85/5a288520e24a93f0080e8531b681b6ef.jpg', 'Kandi', 13500],
                'Riz Tiwa Rice (Glazoué)'   => ['https://i.pinimg.com/1200x/cf/f4/13/cff413f7e4f5deefe1d40ae8888f41e9.jpg', 'Glazoué', 18000],
                'Riz Blanc (Malanville)'    => ['https://i.pinimg.com/1200x/7a/b6/44/7ab644424cfbfe00f860a63ee51e5149.jpg', 'Malanville', 17000],
                'Sorgho Rouge (Nikki)'      => ['https://i.pinimg.com/736x/ee/4d/25/ee4d257206bc1140d3cefb9fb1041c6d.jpg', 'Nikki', 8500],
                'Fonio (Boukoumbé)'         => ['https://upload.wikimedia.org/wikipedia/commons/thumb/d/d8/Fonio_moissonn%C3%A9_et_entass%C3%A9_au_champ_%28Mali%29.jpg/330px-Fonio_moissonn%C3%A9_et_entass%C3%A9_au_champ_%28Mali%29.jpg', 'Boukoumbé', 6000],
            ],
            'Racines et Tubercules' => [
                'Igname Laboco (Savalou)'   => ['https://i.pinimg.com/736x/82/e4/a8/82e4a8485541e09f862cc777bada61b1.jpg', 'Savalou', 15000],
                'Igname Poro (Tchaourou)'   => ['https://i.pinimg.com/736x/66/b7/f0/66b7f030e45a15a423b749db1a72b24e.jpg', 'Tchaourou', 14000],
                'Manioc Jaune (Bohicon)'    => ['https://i.pinimg.com/736x/c5/d3/96/c5d396a84c688863f6834d93547844a4.jpg', 'Bohicon', 7500],
                'Patate Douce Orange'       => ['https://i.pinimg.com/736x/01/16/09/011609121706691458e657c6670e5b7c.jpg', 'Lokossa', 4000],
            ],
            'Légumineuses' => [
                'Soja Jaune (Abomey)'       => ['https://i.pinimg.com/736x/43/d3/96/43d396a84c688863f6834d93547844a4.jpg', 'Abomey', 11000],
                'Niébé Blanc (Djougou)'     => ['https://i.pinimg.com/736x/51/21/49/512149177.jpg', 'Djougou', 13000],
                'Arachide de Bohicon'       => ['https://i.pinimg.com/736x/2d/e4/a8/2de4a8485541e09f862cc777bada61b1.jpg', 'Bohicon', 9000],
            ],
            'Maraîchage' => [
                'Tomate Akikon (Ouidah)'    => ['https://i.pinimg.com/736x/f2/8a/7b/f28a7b326.jpg', 'Ouidah', 4500],
                'Piment Gbatatara (Popo)'   => ['https://i.pinimg.com/736x/3b/6e/8b/3b6e8b746.jpg', 'Grand-Popo', 2000],
                'Gombo Kandji (Kandi)'      => ['https://i.pinimg.com/736x/21/54/10/215410987.jpg', 'Kandi', 3000],
                'Oignon (Malanville)'       => ['https://i.pinimg.com/736x/8e/bc/12/8ebc123456789.jpg', 'Malanville', 12000],
            ],
            'Fruits Tropicaux' => [
                'Ananas Pain de Sucre'      => ['https://i.pinimg.com/736x/03/92/7d/03927d6d744b7e94b2326774e142e032.jpg', 'Allada', 500],
                'Mangue Gouverneur'         => ['https://i.pinimg.com/736x/98/76/54/987654321.jpg', 'Parakou', 1500],
                'Banane Plantain'           => ['https://i.pinimg.com/736x/4a/5b/6c/4a5b6c.jpg', 'Azovè', 3000],
            ],
            'Cultures de Rente' => [
                'Noix de Cajou (Djougou)'   => ['https://i.pinimg.com/736x/be/5f/8e/be5f8e678386121473216893006764d7.jpg', 'Djougou', 45000],
                'Beurre de Karité (Nikki)'  => ['https://i.pinimg.com/736x/ba/54/32/ba5432.jpg', 'Nikki', 2000],
            ],
            'Élevage & Viandes' => [
                'Poulet Bicyclette (Sud)'   => ['https://i.pinimg.com/736x/51/64/67/516467.jpg', 'Ouidah', 3500],
                'Fromage Wagasi (Parakou)'  => ['https://i.pinimg.com/736x/45/32/10/453210.jpg', 'Parakou', 1500],
                'Viande de Bœuf (Borgou)'   => ['https://i.pinimg.com/736x/b0/ef/10/b0ef10.jpg', 'Parakou', 2500],
            ],
            'PÊCHE & Halieutique' => [
                'Tilapia (Lac Nokoué)'      => ['https://i.pinimg.com/736x/54/32/10/543210.jpg', 'Ganvié', 2500],
                'Crevettes (Grand-Popo)'    => ['https://i.pinimg.com/736x/12/34/56/123456.jpg', 'Grand-Popo', 5000],
            ],
            'Épicerie & Transformés' => [
                'Gari Sohoui (Savalou)'     => ['https://i.pinimg.com/736x/32/10/45/321045.jpg', 'Savalou', 1000],
                'Huile d’Arachide (Agonlin)' => ['https://i.pinimg.com/736x/89/3b/90/893b90.jpg', 'Zagnanado', 1200],
                'Miel Pur de l’Atacora'     => ['https://i.pinimg.com/736x/76/54/32/765432.jpg', 'Natitingou', 4500],
            ],
        ];

        foreach ($catalogue as $familyName => $items) {
            // Sécurité : On cherche uniquement les catégories parents (parent_id is null)
            $parentCat = Category::where('name', $familyName)->whereNull('parent_id')->first();
            
            if ($parentCat) {
                foreach ($items as $nomVariete => $details) {
                    Product::create([
                        'user_id' => $user->id,
                        'category_id' => $parentCat->id, // ATTACHÉ À LA BONNE FAMILLE
                        'name' => $nomVariete,
                        'slug' => Str::slug($nomVariete . '-' . rand(100, 999)),
                        'description' => "Variété d'excellence : " . $nomVariete . ". Traçabilité GDI garantie.",
                        'image' => $details[0],
                        'price' => $details[2],
                        'unit' => 'Unité / Kg',
                        'stock_quantity' => 100,
                        'latitude' => 6.3654, 'longitude' => 2.4183,
                        'city' => $details[1],
                        'department' => 'Bénin',
                        'is_available' => true,
                        'status' => 'approuve',
                    ]);
                }
            }
        }
    }
}