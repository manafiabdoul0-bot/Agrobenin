<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // Fichier : xxxx_create_payments_table.php
public function up()
{
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained(); // L'acheteur
        $table->foreignId('product_id')->constrained(); // Le produit
        $table->integer('quantity');
        $table->decimal('amount', 12, 2); // Montant total
        $table->string('transaction_id')->unique(); // ID FedaPay
        $table->string('status')->default('pending'); // pending, approved, declined
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
