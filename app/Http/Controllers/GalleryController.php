<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        return view('gallery.index');
    }

    public function show($id)
    {
        // Pastikan file ini ada di resources/views/gallery/show.blade.php
        return view('gallery.show');
    }
}