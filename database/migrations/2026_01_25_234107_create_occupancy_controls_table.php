<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('occupancy_controls', function (Blueprint $table) {
            $table->id();
            $table->integer('kapasitas')->default(630);
            
            // Kolom Tahanan
            $table->integer('tahanan_pria')->default(0);
            $table->integer('tahanan_wanita')->default(0);
            $table->integer('tahanan_anak')->default(0);
            
            // Kolom Narapidana (Napi)
            $table->integer('napi_pria')->default(0);
            $table->integer('napi_wanita')->default(0);
            $table->integer('napi_anak')->default(0);
            
            // Kolom Lokasi
            $table->integer('dalam_rutan')->default(0);
            $table->integer('luar_rutan')->default(0);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('occupancy_controls');
    }
};