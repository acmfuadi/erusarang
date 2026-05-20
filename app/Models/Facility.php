<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'image'];

    /**
     * Relasi ke Galeri Slider
     */
    public function galleries(): HasMany
    {
        return $this->hasMany(FacilityGallery::class, 'facility_id');
    }
}