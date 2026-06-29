<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Remplir les références vides avant d'ajouter la contrainte UNIQUE
        DB::table('payments')->whereNull('reference')->orWhere('reference', '')->update([
            'reference' => DB::raw("CONCAT('PAY-', UUID(), '-', DATE_FORMAT(NOW(), '%Y%m%d'))")
        ]);

        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'order_id')) {
                $table->foreignId('order_id')->nullable()->constrained()->onDelete('set null')->after('user_id');
            }
            if (!Schema::hasColumn('payments', 'fees')) {
                $table->decimal('fees', 12, 2)->default(0)->after('amount');
            }
            if (!Schema::hasColumn('payments', 'total')) {
                $table->decimal('total', 12, 2)->after('fees');
            }
            if (!Schema::hasColumn('payments', 'reference')) {
                $table->string('reference')->unique()->after('transaction_id');
            } else {
                // Si la colonne existe déjà, modifier pour ajouter UNIQUE
                $table->string('reference')->unique()->change();
            }
            if (!Schema::hasColumn('payments', 'method')) {
                $table->enum('method', ['mobile_money', 'carte_bancaire', 'especes', 'virement'])->nullable()->after('status');
            }
            if (!Schema::hasColumn('payments', 'provider')) {
                $table->string('provider')->nullable()->after('method');
            }
            if (!Schema::hasColumn('payments', 'phone_number')) {
                $table->string('phone_number')->nullable()->after('provider');
            }
            if (!Schema::hasColumn('payments', 'card_last_four')) {
                $table->string('card_last_four')->nullable()->after('phone_number');
            }
            if (!Schema::hasColumn('payments', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('card_last_four');
            }
            if (!Schema::hasColumn('payments', 'refunded_at')) {
                $table->timestamp('refunded_at')->nullable()->after('paid_at');
            }
            if (!Schema::hasColumn('payments', 'notes')) {
                $table->text('notes')->nullable()->after('refunded_at');
            }
            if (!Schema::hasColumn('payments', 'response_data')) {
                $table->json('response_data')->nullable()->after('notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'order_id', 'fees', 'total', 'method',
                'provider', 'phone_number', 'card_last_four', 'paid_at',
                'refunded_at', 'notes', 'response_data'
            ]);
            // Ne pas supprimer reference pour ne pas perdre les données
        });
    }
};