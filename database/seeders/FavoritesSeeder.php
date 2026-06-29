<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class FavoritesSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'acheteur')->first();
        $products = Product::all();

        if ($user && $products->isNotEmpty()) {
            foreach ($products->take(3) as $product) {
                DB::table('favorites')->insert([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}