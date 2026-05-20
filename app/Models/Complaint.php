<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = [
        'nama_pelapor',
        'whatsapp',
        'kategori',
        'waktu_kejadian',
        'lokasi',
        'isi_laporan',
        'lampiran',
        'status',
        'catatan_internal',
    ];
}