<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacilityGallery extends Model
{
    protected $fillable = ['facility_id', 'image'];

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }
}