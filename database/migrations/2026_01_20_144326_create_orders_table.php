<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Acheteur
            $table->decimal('total', 12, 2); // Total de la commande
            $table->enum('status', ['en_attente', 'paye', 'expedie', 'livre', 'annule'])->default('en_attente');
            $table->string('delivery_address');
            $table->string('delivery_phone');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};