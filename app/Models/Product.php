<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    // 1. Daftarkan kolom agar bisa disimpan ke database
    protected $fillable = [
        'name',
        'slug',
        'category',
        'image',
        'description',
        'price',
        'is_active',
    ];

    /**
     * 2. Boot method untuk auto-generate slug saat membuat produk
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });

        static::updating(function ($product) {
            if ($product->isDirty('name')) {
                $product->slug = Str::slug($product->name);
            }
        });
    }
}