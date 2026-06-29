<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Ajout du champ role si pas déjà présent
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'agriculteur', 'acheteur'])->default('acheteur');
            }
            
            // Ajout du champ phone si pas déjà présent
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->unique();
            }
            
            // Ajout du champ address si pas déjà présent
            if (!Schema::hasColumn('users', 'address')) {
                $table->string('address')->nullable();
            }
            
            // Ajout du champ city si pas déjà présent
            if (!Schema::hasColumn('users', 'city')) {
                $table->string('city')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'address', 'city']);
        });
    }
};