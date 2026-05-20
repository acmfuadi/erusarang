<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OccupancyControl extends Model
{
    use HasFactory;

    protected $fillable = [
        'kapasitas', 'tahanan_pria', 'tahanan_wanita', 'tahanan_anak',
        'napi_pria', 'napi_wanita', 'napi_anak', 'dalam_rutan', 'luar_rutan'
    ];

    // Hitung Total Tahanan
    public function getTotalTahananAttribute() {
        return $this->tahanan_pria + $this->tahanan_wanita + $this->tahanan_anak;
    }

    // Hitung Total Narapidana
    public function getTotalNapiAttribute() {
        return $this->napi_pria + $this->napi_wanita + $this->napi_anak;
    }

    // Hitung Total Isi Keseluruhan
    public function getTotalIsiAttribute() {
        return $this->total_tahanan + $this->total_napi;
    }
}