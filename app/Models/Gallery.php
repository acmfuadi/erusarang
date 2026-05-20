<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'caption',
        'type',      // Untuk menyimpan 'foto' atau 'video'
        'path',      // Untuk menyimpan nama file foto ATAU link URL video
        'order',     // Untuk urutan tampil
        'is_active', // Default true
    ];
}