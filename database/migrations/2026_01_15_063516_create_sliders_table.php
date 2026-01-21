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
        Schema::create('sliders', function (Blueprint $table) {
            $table->id();
            $table->string('image');

            // 1. BAGIAN JUDUL (Yang akan diberi highlight kuning)
            $table->text('title')->nullable(); 
            $table->string('title_font_size')->default('text-4xl'); 

            // 2. BAGIAN SUBJUDUL (Teks putih di bawah judul)
            $table->text('subtitle')->nullable();
            $table->string('subtitle_font_size')->default('text-2xl');

            // 3. BAGIAN DESKRIPSI (Kalimat penjelasan)
            $table->text('description')->nullable();
            $table->string('desc_font_size')->default('text-sm');

            // 4. PENGATURAN TAMBAHAN
            $table->string('link')->nullable(); // Opsional jika ingin tombol bisa diklik
            $table->integer('order')->default(0); // Untuk mengatur urutan tampil
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sliders');
    }
};