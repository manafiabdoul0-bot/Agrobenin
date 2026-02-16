<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('categories')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ON DÉFINIT LES 9 FAMILLES ET LEURS ENFANTS (DIVERSITÉS)
        $structure = [
            'Céréales du Bénin' => [
                'img' => 'https://images.unsplash.com/photo-1536679545597-c2bb571f42f4?q=80&w=800',
                'diversities' => ['Maïs Blanc', 'Maïs Jaune', 'Riz Local', 'Sorgho Rouge', 'Fonio']
            ],
            'Racines et Tubercules' => [
                'img' => 'https://images.unsplash.com/photo-1595231712325-9fdec20d786c?q=80&w=800',
                'diversities' => ['Igname Laboko', 'Igname Poro', 'Manioc Blanc', 'Patate Douce']
            ],
            'Légumineuses' => [
                'img' => 'https://images.unsplash.com/photo-1512149177596-f817c7ef5d4c?q=80&w=800',
                'diversities' => ['Soja Jaune', 'Niébé (Haricot)', 'Arachide']
            ],
            'Maraîchage' => [
                'img' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=800',
                'diversities' => ['Tomate Ronde', 'Piment Vert', 'Gombo Frais', 'Oignon Jaune']
            ],
            'Fruits Tropicaux' => [
                'img' => 'https://images.unsplash.com/photo-1610832958506-aa56368176cf?q=80&w=800',
                'diversities' => ['Ananas Pain de Sucre', 'Mangue Gouverneur', 'Banane Dessert']
            ],
            'Cultures de Rente' => [
                'img' => 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?q=80&w=800',
                'diversities' => ['Noix de Cajou', 'Coton Fibre', 'Noix de Karité']
            ],
            'Élevage & Viandes' => [
                'img' => 'https://images.unsplash.com/photo-1516467508483-a7212febe31a?q=80&w=800',
                'diversities' => ['Poulet Local', 'Fromage Wagasi', 'Viande de Bœuf']
            ],
            'PÊCHE & Halieutique' => [
                'img' => 'https://images.unsplash.com/photo-1534833215234-9721098495a6?q=80&w=800',
                'diversities' => ['Tilapia Frais', 'Crevettes Tigrées', 'Crabes de Lagune']
            ],
            'Épicerie & Transformés' => [
                'img' => 'https://i.pinimg.com/736x/3c/74/dc/3c74dc0b30389b2b34c31d61ea187962.jpg',
                'diversities' => ['Gari Sohoui', 'Huile de Palme', 'Miel Pur']
            ],
        ];

        foreach ($structure as $parentName => $data) {
            // Création du Parent
            $parentId = DB::table('categories')->insertGetId([
                'name' => $parentName,
                'slug' => Str::slug($parentName),
                'image' => $data['img'],
                'parent_id' => null,
                'created_at' => now(), 'updated_at' => now(),
            ]);

            // Création des Enfants (Sous-diversités)
            foreach ($data['diversities'] as $divName) {
                DB::table('categories')->insert([
                    'name' => $divName,
                    'slug' => Str::slug($divName . '-' . $parentId), // Slug unique pour l'enfant
                    'parent_id' => $parentId,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }
}