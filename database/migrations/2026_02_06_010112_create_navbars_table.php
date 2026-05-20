<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('navbars', function (Blueprint $table) {
            $table->id();
            $table->string('label'); // Nama yang muncul di menu (contoh: PROFIL)
            $table->string('url')->nullable(); // Alamat link (contoh: /berita atau #)
            
            // Kolom untuk menentukan ini sub-menu dari siapa
            $table->foreignId('parent_id')
                  ->nullable()
                  ->constrained('navbars')
                  ->onDelete('cascade');
            
            $table->integer('sort_order')->default(0); // Biar bisa diurutkan
            $table->boolean('is_active')->default(true); // Bisa dimatikan sementara
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navbars');
    }
};