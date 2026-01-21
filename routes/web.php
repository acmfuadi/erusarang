<?php

use App\Models\Announcement;
use App\Models\Statistic;
use App\Models\News;
use App\Models\Gallery;
use App\Models\Slider;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Landing Page Route (Frontend)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    // 1. Pengumuman Aktif Terbaru
    $announcement = Announcement::where('is_active', true)->latest()->first();
    
    // 2. Statistik Hunian
    $statistics = Statistic::all();
    
    // 3. Berita Terbaru (5 data: 1 utama, 4 list)
    $all_news = News::latest()->take(5)->get();
    
    // 4. Galeri Foto (5 Frame untuk baris depan)
    $photos = Gallery::where('type', 'foto')
                    ->where('is_active', true)
                    ->orderBy('order', 'asc') // Mengurutkan berdasarkan 'order' di Filament
                    ->take(5)
                    ->get();
    
    // 5. Galeri Video (3 Frame untuk tab video)
    $videos = Gallery::where('type', 'video')
                    ->where('is_active', true)
                    ->orderBy('order', 'asc')
                    ->take(3)
                    ->get();
    
    // 6. Slider Hero Utama
    $sliders = Slider::orderBy('order', 'asc')->get();

    return view('welcome', compact(
        'announcement', 
        'statistics', 
        'all_news', 
        'photos', 
        'videos', 
        'sliders'
    ));
});

/* CATATAN: 
   Rute Admin tidak perlu ditulis di sini karena sudah ditangani secara 
   otomatis oleh Filament di /admin 
*/