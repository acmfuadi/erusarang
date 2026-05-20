<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LegalConsultation extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan oleh model ini.
     */
    protected $table = 'legal_consultations';

    /**
     * Kolom yang boleh diisi secara massal.
     * Harus sesuai dengan field di migration dan form frontend.
     */
    protected $fillable = [
        'name_initials',
        'category',
        'problem_description',
        'legal_response',
        'status',
    ];
}