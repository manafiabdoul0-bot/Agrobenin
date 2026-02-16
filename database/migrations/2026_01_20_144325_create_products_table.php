<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // Lien avec l'agriculteur (User)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Lien avec la catégorie
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            
            $table->string('name'); 
            $table->string('slug')->unique(); // Pour des URLs comme /produit/mais-jaune-parakou
            $table->text('description');
            $table->decimal('price', 12, 2); // Prix en FCFA
            $table->string('unit')->default('kg'); // kg, sac, tonne, panier
            $table->integer('stock_quantity')->default(0);
            $table->string('image')->nullable();

            // --- GÉOLOCALISATION ET ADRESSE ---
            // On utilise decimal(10,8) pour une précision de quelques centimètres
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            
            $table->string('address')->nullable(); // Rue ou quartier
            $table->string('city'); // Commune (ex: Abomey-Calavi, Malanville)
            $table->string('department'); // Département (Atlantique, Borgou, etc.)

            // --- STATUTS ---
            $table->boolean('is_available')->default(true);
            $table->enum('status', ['en_attente', 'approuve', 'rejete'])->default('approuve'); 
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};