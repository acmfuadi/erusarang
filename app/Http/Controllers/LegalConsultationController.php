<?php

namespace App\Http\Controllers;

use App\Models\LegalConsultation;
use Illuminate\Http\Request;

class LegalConsultationController extends Controller
{
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name_initials' => 'required|string|max:50',
            'category' => 'required',
            'problem_description' => 'required|string',
        ]);

        // Simpan ke database
        LegalConsultation::create([
            'name_initials' => $request->name_initials,
            'category' => $request->category,
            'problem_description' => $request->problem_description,
            'status' => 'Pending', // Default status awal
        ]);

        return back()->with('success', 'Pertanyaan Anda berhasil dikirim dan sedang menunggu verifikasi tim hukum.');
    }
}