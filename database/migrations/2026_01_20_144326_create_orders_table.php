<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */public function up()
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained(); // L'acheteur
        $table->foreignId('product_id')->constrained(); // Le produit
        $table->integer('quantity');
        $table->decimal('total_price', 12, 2);
        // Statuts : en_attente, payé, expédié, livré, annulé
        $table->enum('status', ['en_attente', 'paye', 'expedie', 'livre', 'annule'])->default('en_attente');
        
        // Infos de livraison spécifiques à cette commande
        $table->string('delivery_address');
        $table->string('delivery_phone'); 
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
