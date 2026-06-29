<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Order::truncate();
        OrderItem::truncate();
        Payment::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $acheteur = User::where('role', 'acheteur')->first();
        
        if (!$acheteur) {
            $acheteur = User::create([
                'name' => 'Acheteur Test',
                'email' => 'acheteur@test.bj',
                'password' => bcrypt('password'),
                'role' => 'acheteur',
                'phone' => '0000000000',
            ]);
        }

        $products = Product::all();
        if ($products->isEmpty()) {
            $product = Product::create([
                'user_id' => User::where('role', 'agriculteur')->first()->id ?? 1,
                'category_id' => 1,
                'name' => 'Produit Test',
                'slug' => 'produit-test',
                'description' => 'Description du produit test',
                'price' => 1000,
                'unit' => 'kg',
                'stock_quantity' => 100,
                'city' => 'Cotonou',
                'department' => 'Littoral',
                'is_available' => true,
                'status' => 'approuve',
            ]);
            $products = collect([$product]);
        }

        $statuses = ['en_attente', 'paye', 'livre'];
        
        foreach ($statuses as $index => $status) {
            $total = ($index + 1) * 1500;
            
            $order = Order::create([
                'user_id' => $acheteur->id,
                'order_number' => 'CMD-' . date('Y') . '-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'total_price' => $total,
                'status' => $status,
                'delivery_city' => 'Cotonou',
                'delivery_address' => 'Cotonou, Bénin',
                'delivery_phone' => '90000000',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $products->random()->id,
                'quantity' => rand(1, 5),
                'price_at_purchase' => $total / rand(1, 3),
            ]);

            // ✅ PAIEMENT CORRIGÉ POUR LA STRUCTURE DE TA TABLE
            Payment::create([
                'user_id' => $acheteur->id,
                'product_id' => $products->random()->id,
                'quantity' => 1,
                'amount' => $total,
                'transaction_id' => 'TXN-' . time() . rand(100, 999),
                'status' => $status === 'livre' ? 'approved' : 'pending',
            ]);
        }
    }
}