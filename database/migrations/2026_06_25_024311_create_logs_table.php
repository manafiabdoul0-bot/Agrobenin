<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('logs', function (Blueprint $table) {
            $table->id();
            
            // Relation avec l'utilisateur
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained()
                  ->onDelete('set null');
            
            // Type de log
            $table->enum('type', ['info', 'warning', 'error', 'success'])
                  ->default('info');
            
            // Catégorie
            $table->enum('category', [
                'auth', 'admin', 'user', 'product', 
                'order', 'payment', 'system', 'api', 'security'
            ])->default('system');
            
            // Action et description
            $table->string('action');
            $table->text('description')->nullable();
            
            // Informations techniques
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('route')->nullable();
            $table->string('method', 10)->nullable();
            $table->integer('status_code')->nullable();
            
            // Performances
            $table->integer('duration')->nullable()->comment('Durée en millisecondes');
            $table->integer('memory_usage')->nullable()->comment('Utilisation mémoire en bytes');
            
            // Données supplémentaires
            $table->json('data')->nullable();
            
            $table->timestamps();

            // Index pour optimiser les recherches
            $table->index('user_id');
            $table->index('type');
            $table->index('category');
            $table->index('action');
            $table->index('ip_address');
            $table->index('created_at');
            $table->index(['type', 'created_at']);
            $table->index(['category', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('logs');
    }
};