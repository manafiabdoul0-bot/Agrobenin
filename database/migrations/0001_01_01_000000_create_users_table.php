<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->enum('role', ['admin', 'agriculteur', 'acheteur'])->default('acheteur');
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('ifu_number')->nullable()->comment('Numéro NPI / NIN');
            $table->string('id_card_image')->nullable()->comment('Chemin de la photo de la carte');
            $table->string('avatar')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->rememberToken();
            $table->timestamps();

            // Index pour optimiser les recherches
            $table->index('role');
            $table->index('status');
            $table->index('email');
            $table->index('phone');
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};