<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
      Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->text('details')->nullable(); 
    $table->text('zones')->nullable();   
    $table->string('image')->nullable(); // L'image spécifique de la diversité
    
    // CETTE LIGNE EST ESSENTIELLE POUR LES SOUS-DIVERSITÉS
    $table->foreignId('parent_id')->nullable()->constrained('categories')->onDelete('cascade');
    
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};