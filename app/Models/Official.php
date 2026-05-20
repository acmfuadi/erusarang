<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Official extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara massal.
     * Gue tambahin 'kategori' di sini supaya admin bisa simpan pilihan kelompoknya.
     */
    protected $fillable = [
        'nama', 
        'nip',
        'jabatan', 
        'kategori', // Kunci untuk filter dinamis
        'foto', 
        'biografi', 
        'sort_order', 
        'is_active'
    ];

    /**
     * Casting data otomatis.
     * Ini ngebantu biar is_active langsung jadi boolean (true/false) pas dipanggil di Blade.
     */
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}