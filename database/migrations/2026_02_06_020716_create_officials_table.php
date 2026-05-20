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
        Schema::create('officials', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nip')->nullable(); // Supaya tidak error jika NIP kosong
            $table->string('jabatan');
            
            /** * KOLOM KATEGORI: 
             * Ini kunci untuk pengelompokan dinamis di Dashboard & Front-end.
             * Admin tinggal pilih salah satu dari 3 kategori ini.
             */
            $table->enum('kategori', ['STRUKTURAL', 'FUNGSIONAL', 'PELAKSANA'])->default('STRUKTURAL');
            
            $table->string('foto')->nullable();
            $table->text('biografi')->nullable(); 
            
            /**
             * SORT ORDER:
             * Penting agar admin bisa mengatur urutan (contoh: Kepala di urutan 1).
             */
            $table->integer('sort_order')->default(0); 
            
            // Status aktif pejabat
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officials');
    }
};