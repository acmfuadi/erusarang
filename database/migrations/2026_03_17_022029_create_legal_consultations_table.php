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
        Schema::create('legal_consultations', function (Blueprint $table) {
            $table->id();
            $table->string('name_initials'); // Identitas Pemohon (Inisial)
            $table->string('category');      // Umum, Pidana, Perdata, TUN
            $table->text('problem_description'); // Uraian Masalah Hukum
            $table->text('legal_response')->nullable(); // Tanggapan dari Tim Hukum
            
            // Status menggunakan string agar fleksibel dengan desain UI kita
            // Default 'Pending' sesuai alur awal pengajuan
            $table->string('status')->default('Pending'); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_consultations');
    }
};