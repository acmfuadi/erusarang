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
        Schema::create('personality_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('day'); // Contoh: SENIN, SELASA, dsb.
            $table->text('agenda'); // Tempat menampung list kegiatan
            $table->boolean('is_highlighted')->default(false); // Untuk trigger style khusus (misal warna biru/bold)
            $table->integer('sort_order')->default(0); // Untuk mengurutkan hari (1 untuk Senin, 2 Selasa, dst)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personality_schedules');
    }
};