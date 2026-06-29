<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class DefaultImageSeeder extends Seeder
{
    public function run()
    {
        // Créer le dossier products s'il n'existe pas
        Storage::disk('public')->makeDirectory('products');
        
        // Copier une image par défaut
        $defaultImagePath = public_path('images/default-product.jpg');
        
        if (File::exists($defaultImagePath)) {
            Storage::disk('public')->put(
                'products/default.jpg',
                File::get($defaultImagePath)
            );
        }
    }
}