<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Support\Str;

class SalesDataSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('📦 Création des données de vente...');

        // 1. Créer l'agriculteur
        $agriculteur = User::firstOrCreate(
            ['email' => 'jean@agrobenin.com'],
            [
                'name' => 'Jean Agriculteur',
                'password' => bcrypt('password123'),
                'role' => 'agriculteur',
                'phone' => '+229 90123456',
                'city' => 'Cotonou',
                'status' => 'active',
            ]
        );
        $this->command->info('✅ Agriculteur créé');

        // 2. Créer l'acheteur
        $acheteur = User::firstOrCreate(
            ['email' => 'marie@agrobenin.com'],
            [
                'name' => 'Marie Acheteuse',
                'password' => bcrypt('password123'),
                'role' => 'acheteur',
                'phone' => '+229 90789012',
                'city' => 'Cotonou',
                'status' => 'active',
            ]
        );
        $this->command->info('✅ Acheteur créé');

        // 3. Créer la catégorie
        $categorie = Category::firstOrCreate(
            ['slug' => 'legumes'],
            [
                'name' => 'Légumes',
                'description' => 'Tous les légumes frais',
                'is_active' => true,
            ]
        );
        $this->command->info('✅ Catégorie créée');

        // 4. Créer les produits
        $produits = [
            ['Tomates Bio', 'Tomates fraîches bio', 500, 100],
            ['Piments Rouges', 'Piments rouges frais', 300, 50],
            ['Oignons Blancs', 'Oignons blancs qualité', 250, 80],
            ['Haricots Verts', 'Haricots verts croquants', 400, 60],
            ['Manioc', 'Manioc frais', 200, 120],
        ];

        foreach ($produits as $data) {
            Product::firstOrCreate(
                ['name' => $data[0]],
                [
                    'user_id' => $agriculteur->id,
                    'category_id' => $categorie->id,
                    'slug' => Str::slug($data[0]),
                    'description' => $data[1],
                    'price' => $data[2],
                    'stock_quantity' => $data[3],
                    'unit' => 'kg',
                    'city' => 'Cotonou',
                    'department' => 'Littoral',
                    'is_available' => true,
                    'status' => 'approuve',
                ]
            );
        }
        $this->command->info('✅ 5 produits créés');

        // 5. Créer les commandes
        $products = Product::all();
        
        $statusLivree = 'livre';
        $statusEnAttente = 'en_attente';
        $statusAnnulee = 'annule';

        $counter = rand(1000, 9999);

        // Commandes livrées (10)
        for ($i = 1; $i <= 10; $i++) {
            $product = $products->random();
            $quantity = rand(2, 10);
            $total = $product->price * $quantity;
            $date = now()->subDays(rand(1, 60));
            $counter++;
            
            $order = Order::create([
                'order_number' => 'ORD-' . date('Ymd') . '-' . str_pad($counter, 4, '0', STR_PAD_LEFT),
                'user_id' => $acheteur->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'total_price' => $total,
                'status' => $statusLivree,
                'shipping_address' => 'Cotonou, Bénin',
                'phone' => '+229 90000000',
                'delivery_city' => 'Cotonou',
                'delivery_address' => 'Cotonou, Bénin',
                'delivery_phone' => '+229 90000000',
                'created_at' => $date,
                'updated_at' => $date,
            ]);
            
            // ✅ Créer le paiement avec TOUTES les colonnes
            Payment::create([
                'user_id' => $acheteur->id,
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'amount' => $total,
                'fees' => 0,
                'total' => $total,
                'transaction_id' => 'TXN-' . strtoupper(uniqid()),
                'reference' => 'PAY-' . strtoupper(uniqid()) . '-' . date('Ymd'),
                'status' => 'payé',
                'method' => 'mobile_money',
                'provider' => 'MTN',
                'phone_number' => '+229 90000000',
                'card_last_four' => null,
                'paid_at' => $date,
                'refunded_at' => null,
                'notes' => 'Paiement pour la commande ' . $order->order_number,
                'response_data' => null,
                'created_at' => $date,
                'updated_at' => $date,
            ]);
        }
        $this->command->info('✅ 10 commandes livrées créées');

        // Commandes en attente (3)
        for ($i = 1; $i <= 3; $i++) {
            $product = $products->random();
            $quantity = rand(1, 5);
            $total = $product->price * $quantity;
            $counter++;
            
            $order = Order::create([
                'order_number' => 'ORD-' . date('Ymd') . '-A' . str_pad($counter, 3, '0', STR_PAD_LEFT),
                'user_id' => $acheteur->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'total_price' => $total,
                'status' => $statusEnAttente,
                'shipping_address' => 'Parakou, Bénin',
                'phone' => '+229 90123456',
                'delivery_city' => 'Parakou',
                'delivery_address' => 'Parakou, Bénin',
                'delivery_phone' => '+229 90123456',
                'created_at' => now()->subDays(rand(1, 5)),
            ]);
        }
        $this->command->info('✅ 3 commandes en attente créées');

        // Commandes annulées (2)
        for ($i = 1; $i <= 2; $i++) {
            $product = $products->random();
            $quantity = rand(1, 3);
            $total = $product->price * $quantity;
            $counter++;
            
            $order = Order::create([
                'order_number' => 'ORD-' . date('Ymd') . '-C' . str_pad($counter, 3, '0', STR_PAD_LEFT),
                'user_id' => $acheteur->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'total_price' => $total,
                'status' => $statusAnnulee,
                'shipping_address' => 'Abomey, Bénin',
                'phone' => '+229 90789012',
                'delivery_city' => 'Abomey',
                'delivery_address' => 'Abomey, Bénin',
                'delivery_phone' => '+229 90789012',
                'created_at' => now()->subDays(rand(5, 15)),
            ]);
        }
        $this->command->info('✅ 2 commandes annulées créées');

        // 6. Résumé final
        $this->command->newLine();
        $this->command->info('📊 RÉSUMÉ DES DONNÉES CRÉÉES');
        $this->command->line(str_repeat('─', 40));
        $this->command->line('👤 Agriculteur: ' . $agriculteur->name);
        $this->command->line('👤 Acheteur: ' . $acheteur->name);
        $this->command->line('📦 Produits: ' . Product::count());
        $this->command->line('🛒 Commandes: ' . Order::count());
        $this->command->line('   ├─ Livrées: ' . Order::where('status', $statusLivree)->count());
        $this->command->line('   ├─ En attente: ' . Order::where('status', $statusEnAttente)->count());
        $this->command->line('   └─ Annulées: ' . Order::where('status', $statusAnnulee)->count());
        $this->command->line('💳 Paiements: ' . Payment::count());
        
        $totalRevenue = Order::where('status', $statusLivree)->sum('total_price');
        $this->command->line('💰 Revenu total: ' . number_format($totalRevenue, 0, ',', ' ') . ' FCFA');
        $this->command->line(str_repeat('─', 40));
        $this->command->info('✅ Données de vente créées avec succès ! 🎉');
    }
}