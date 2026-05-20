<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Integrasi extends Model
{
    // Mengizinkan semua kolom untuk diisi (Mass Assignment)
    protected $guarded = [];

    // Jika tabel di database Anda tidak bernama 'integrasis' (jamak), 
    // Anda bisa mendefinisikannya di sini:
    // protected $table = 'nama_tabel_anda';
}