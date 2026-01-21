<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;

    // Tambahkan 'font_size' ke dalam array agar bisa disimpan ke database
    protected $fillable = [
        'image', 
        'title', 'title_font_size',
        'subtitle', 'subtitle_font_size',
        'description', 'desc_font_size',
        'order'
    ];
}