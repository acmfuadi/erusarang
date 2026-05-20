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
        Schema::create('integrasis', function (Blueprint $table) {
            $table->id();
            
            // Informasi Utama
            $table->string('no_registrasi');
            $table->string('nama');
            $table->string('jenis_perkara');

            // Kolom Tanggal Proses Integrasi
            $table->date('tgl_pengajuan_bapas')->nullable();
            $table->date('tgl_litmas')->nullable();
            $table->date('tgl_penerimaan_litmas')->nullable();
            $table->date('tgl_sidang_tpp')->nullable();
            $table->date('tgl_unggah_ditjenpas')->nullable();
            $table->date('tgl_pelaksanaan_cb_pb')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('integrasis');
    }
};