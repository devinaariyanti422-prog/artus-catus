<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::rename('catalogs', 'products');

        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('price', 'base_price');
            $table->string('slug', 160)->unique()->nullable()->after('name');
            $table->unsignedInteger('estimated_days')->default(3)->after('base_price');
            $table->boolean('is_available')->default(true)->after('estimated_days');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['slug', 'estimated_days', 'is_available']);
            $table->renameColumn('base_price', 'price');
        });

        Schema::rename('products', 'catalogs');
    }
};