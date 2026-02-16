<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            // ON CHANGE 'price' PAR 'price_at_purchase' POUR CORRIGER L'ERREUR
            if (!Schema::hasColumn('order_items', 'price_at_purchase')) {
                $table->decimal('price_at_purchase', 12, 2)->after('quantity');
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'price_at_purchase')) {
                $table->dropColumn('price_at_purchase');
            }
        });
    }
};