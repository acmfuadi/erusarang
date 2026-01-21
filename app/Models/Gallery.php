<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    // Menambahkan field baru agar bisa menyimpan link video dan tipe konten
    protected $fillable = [
        'caption', 
        'type',      // Isinya: 'foto' atau 'video'
        'path',      // Menyimpan nama file gambar atau URL video
        'is_active', // Untuk kontrol tampil/tidak di landing page
        'order'      // Untuk mengatur urutan 1-5 di grid
    ];

    /**
     * Scope untuk mempermudah pemanggilan di Controller
     * Cara pakai di Controller: Gallery::onlyPhotos()->get();
     */
    public function scopeOnlyPhotos($query)
    {
        return $query->where('type', 'foto')->where('is_active', true)->orderBy('order', 'asc');
    }

    public function scopeOnlyVideos($query)
    {
        return $query->where('type', 'video')->where('is_active', true)->orderBy('order', 'asc');
    }
}