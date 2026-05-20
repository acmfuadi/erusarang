<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Menggunakan updateOrCreate agar jika dijalankan ulang, 
        // data yang sudah ada tidak terduplikat atau hilang.
        SiteSetting::updateOrCreate(
            ['key' => 'inventory_pdf'], // Cari data dengan key ini
            [
                'value' => null, // Biarkan kosong dulu, nanti diisi lewat Filament
            ]
        );
    }
}