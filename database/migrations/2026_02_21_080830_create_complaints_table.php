<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelapor')->nullable();
            $table->string('whatsapp');
            $table->string('kategori');
            $table->date('waktu_kejadian');
            $table->string('lokasi');
            $table->text('isi_laporan');
            $table->string('lampiran')->nullable();
            $table->string('status')->default('pending'); // pending, process, resolved
            $table->text('catatan_internal')->nullable(); // Untuk admin Filament
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};