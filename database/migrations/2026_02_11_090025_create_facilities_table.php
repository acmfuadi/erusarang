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
        // 1. Tabel Utama Fasilitas
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('title');       
            $table->text('description');   
            $table->string('image');       // Untuk Cover Utama
            $table->timestamps();          
        });

        // 2. Tabel Galeri (Untuk fitur Slider Foto Fasilitas)
        Schema::create('facility_galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facility_id')->constrained('facilities')->onDelete('cascade');
            $table->string('image_path');  // Path foto-foto slider
            $table->timestamps();
        });

        // 3. Tabel Settings (Untuk simpan file PDF Inventaris terbaru)
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // Contoh: 'inventory_pdf'
            $table->string('value')->nullable(); // Path file PDF
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('facility_galleries');
        Schema::dropIfExists('facilities'); 
    }
};