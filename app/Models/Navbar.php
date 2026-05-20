<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Request;

class Navbar extends Model
{
    protected $fillable = [
        'label', 
        'url', 
        'parent_id', 
        'sort_order', 
        'is_active'
    ];

    protected $with = ['children'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * FITUR CANGGIH 1: Check Active Link
     * Digunakan di Blade untuk nambahin class CSS 'active' secara otomatis.
     */
    public function isActive(): bool
    {
        // Mengecek apakah URL saat ini sama dengan URL menu
        return Request::is(trim($this->url, '/')) || Request::url() == $this->url;
    }

    /**
     * FITUR CANGGIH 2: Scope untuk Menu Utama
     * Biar di Controller tinggal panggil Navbar::root()->get()
     */
    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id')
                     ->where('is_active', true)
                     ->orderBy('sort_order', 'asc');
    }

    /**
     * FITUR CANGGIH 3: Validasi Infinite Loop
     * Mencegah user di Admin milih dirinya sendiri sebagai Parent.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if ($model->parent_id && $model->id && $model->parent_id == $model->id) {
                throw new \Exception("Menu tidak boleh menjadi induk bagi dirinya sendiri!");
            }
        });
    }

    public function children(): HasMany
    {
        return $this->hasMany(Navbar::class, 'parent_id')
                    ->where('is_active', true)
                    ->orderBy('sort_order', 'asc');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Navbar::class, 'parent_id');
    }
}