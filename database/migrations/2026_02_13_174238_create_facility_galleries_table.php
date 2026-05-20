<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Matikan proteksi relasi agar tidak error saat pembuatan
        Schema::disableForeignKeyConstraints();

        // Hapus dulu kalau ada tabel lama
        Schema::dropIfExists('facility_galleries');

        Schema::create('facility_galleries', function (Blueprint $table) {
            $table->id();
            // Gunakan unsignedBigInteger untuk kompatibilitas maksimal di SQLite
            $table->unsignedBigInteger('facility_id');
            $table->string('image');
            $table->timestamps();

            // Tambahkan relasi secara manual di akhir
            $table->foreign('facility_id')->references('id')->on('facilities')->onDelete('cascade');
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::dropIfExists('facility_galleries');
    }
};