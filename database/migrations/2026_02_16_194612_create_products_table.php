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
            $table->string('name'); // Nama Produk (Premium Handcrafted, dll)
            $table->string('slug')->unique(); // Untuk URL ramah SEO
            $table->string('category')->nullable(); // Kategori (Workshop Kemandirian, dll)
            $table->string('image')->nullable(); // Path gambar dari Filament
            $table->text('description')->nullable(); // Penjelasan singkat produk
            $table->decimal('price', 15, 2)->nullable(); // Jaga-jaga kalau mau pakai harga
            $table->boolean('is_active')->default(true); // Untuk kontrol muncul/tidaknya produk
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