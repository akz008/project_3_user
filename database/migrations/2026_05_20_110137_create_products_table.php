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
        Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->integer('price');
    $table->string('category');
    $table->string('image_url')->nullable();
    $table->text('description')->nullable();
    $table->text('specifications')->nullable();
    $table->text('advantages')->nullable();
    $table->string('unit')->default('pcs');
    $table->integer('stock')->default(100);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
