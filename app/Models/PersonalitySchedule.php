<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalitySchedule extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model.
     *
     * @var string
     */
    protected $table = 'personality_schedules';

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'day',
        'agenda',
        'is_highlighted',
        'sort_order',
    ];

    /**
     * Atribut yang harus dikonversi ke tipe data tertentu (Casting).
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_highlighted' => 'boolean',
        'sort_order' => 'integer',
    ];
}