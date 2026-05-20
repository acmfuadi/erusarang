<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\OccupancyControl;
use App\Models\User;
use App\Models\SiteSetting; // Tambahkan model ini
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat User Admin (Jika belum ada)
        User::updateOrCreate(
            ['email' => 'admin@rutan.com'],
            [
                'name' => 'Admin Rutan',
                'password' => bcrypt('password'),
            ]
        );

        // 2. Buat Data Site Settings (PENTING: Untuk PDF Inventaris)
        SiteSetting::updateOrCreate(
            ['key' => 'inventory_pdf'],
            [
                'value' => null, // Default kosong, nanti diupload via Filament
            ]
        );

        // 3. Buat Data Dummy News (Kabar Rutan)
        $newsData = [
            [
                'title' => 'Langkah Strategis Instansi Dalam Mewujudkan Pelayanan Publik Berbasis HAM',
                'category' => 'Berita Utama',
                'content' => 'Kami berkomitmen untuk memastikan setiap warga binaan mendapatkan haknya secara adil melalui sistem pemantauan digital yang transparan dan akuntabel di lingkungan Rutan Kelas I Semarang.',
                'image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'Optimalisasi Lahan: Sinergi Rutan Semarang dalam Mewujudkan Ketahanan Pangan Nasional',
                'category' => 'Internal',
                'content' => 'Warga binaan dilatih untuk mengelola lahan produktif sebagai bagian dari program pembinaan kemandirian.',
                'image' => 'https://images.unsplash.com/photo-1505664194779-8beaceb93744?auto=format&fit=crop&w=400&q=80',
            ],
            [
                'title' => 'Garis Tipis Penegakan Disiplin: KPK Ingatkan Integritas Petugas di Sektor Pelayanan',
                'category' => 'Kegiatan',
                'content' => 'Sosialisasi penguatan integritas bagi seluruh jajaran petugas pengamanan rutan.',
                'image' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=400&q=80',
            ],
        ];

        foreach ($newsData as $data) {
            News::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'title' => $data['title'],
                    'category' => $data['category'],
                    'content' => $data['content'],
                    'image' => $data['image'],
                ]
            );
        }

        // 4. Buat Data Dummy Papan Kontrol Hunian (Occupancy)
        OccupancyControl::updateOrCreate(
            ['id' => 1], // Pastikan cuma ada 1 data kontrol
            [
                'tahanan' => 14,
                'narapidana' => 96,
                'kapasitas' => 630,
                'isi' => 110,
                'updated_at' => now(),
            ]
        );
    }
}