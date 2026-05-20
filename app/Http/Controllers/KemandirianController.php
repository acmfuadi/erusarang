<?php

namespace App\Http\Controllers;

use App\Models\Product; // Sesuaikan dengan nama model produk lu
use Illuminate\Http\Request;

class KemandirianController extends Controller
{
    public function index()
    {
        // Ambil 3 produk terbaru dari database
        $products = Product::latest()->take(3)->get();

        return view('kemandirian', compact('products'));
    }
}