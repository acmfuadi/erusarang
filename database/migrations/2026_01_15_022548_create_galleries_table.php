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
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('caption');
            // Menentukan apakah ini 'foto' atau 'video'
            $table->enum('type', ['foto', 'video'])->default('foto'); 
            // File path jika foto, atau URL (YouTube/TikTok) jika video
            $table->string('path'); 
            // Thumbnail khusus untuk video (opsional namun disarankan agar grid tetap rapi)
            $table->string('thumbnail')->nullable();
            // Untuk mengatur urutan tampilan (misal: 5 foto utama)
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};