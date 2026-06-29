<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            // Ajouter toutes les colonnes manquantes
            if (!Schema::hasColumn('settings', 'key')) {
                $table->string('key')->unique()->after('id');
            }
            if (!Schema::hasColumn('settings', 'value')) {
                $table->text('value')->nullable()->after('key');
            }
            if (!Schema::hasColumn('settings', 'group')) {
                $table->string('group')->default('general')->after('value');
            }
            if (!Schema::hasColumn('settings', 'type')) {
                $table->string('type')->default('text')->after('group');
            }
            if (!Schema::hasColumn('settings', 'label')) {
                $table->string('label')->nullable()->after('type');
            }
            if (!Schema::hasColumn('settings', 'description')) {
                $table->text('description')->nullable()->after('label');
            }
            if (!Schema::hasColumn('settings', 'options')) {
                $table->json('options')->nullable()->after('description');
            }
            if (!Schema::hasColumn('settings', 'order')) {
                $table->integer('order')->default(0)->after('options');
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $columns = ['key', 'value', 'group', 'type', 'label', 'description', 'options', 'order'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};