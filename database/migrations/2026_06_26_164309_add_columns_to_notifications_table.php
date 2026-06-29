<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            // Vérifier et ajouter les colonnes une par une
            if (!Schema::hasColumn('notifications', 'sender_id')) {
                $table->foreignId('sender_id')->nullable()->constrained('users')->onDelete('set null');
            }
            
            if (!Schema::hasColumn('notifications', 'type')) {
                $table->string('type')->default('info');
            }
            
            if (!Schema::hasColumn('notifications', 'link')) {
                $table->text('link')->nullable();
            }
            
            if (!Schema::hasColumn('notifications', 'is_read')) {
                $table->boolean('is_read')->default(false);
            }
            
            if (!Schema::hasColumn('notifications', 'read_at')) {
                $table->timestamp('read_at')->nullable();
            }
            
            if (!Schema::hasColumn('notifications', 'is_global')) {
                $table->boolean('is_global')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $columns = ['sender_id', 'type', 'link', 'is_read', 'read_at', 'is_global'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('notifications', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};