<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\FacilityGallery;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FacilityController extends Controller
{
    // List fasilitas di dashboard admin
    public function index()
    {
        $facilities = Facility::with('galleries')->latest()->get();
        $inventoryPdf = SiteSetting::where('key', 'inventory_pdf')->first();
        return view('admin.facilities.index', compact('facilities', 'inventoryPdf'));
    }

    // Simpan fasilitas baru + Multi Images Slider
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg|max:2048' // Validasi tiap file gallery
        ]);

        // 1. Simpan Cover Utama
        $coverPath = $request->file('image')->store('facilities/covers', 'public');

        $facility = Facility::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $coverPath,
        ]);

        // 2. Simpan Foto-foto Slider (Jika ada)
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $galleryPath = $file->store('facilities/sliders', 'public');
                FacilityGallery::create([
                    'facility_id' => $facility->id,
                    'image_path' => $galleryPath
                ]);
            }
        }

        return back()->with('success', 'Sarana dan foto slider berhasil ditambahkan.');
    }

    // Update data fasilitas
    public function update(Request $request, Facility $facility)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama dari storage
            Storage::disk('public')->delete($facility->image);
            
            $coverPath = $request->file('image')->store('facilities/covers', 'public');
            $facility->image = $coverPath;
        }

        $facility->update([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $facility->image,
        ]);

        return back()->with('success', 'Data sarana diperbarui.');
    }

    // Update khusus PDF Inventaris
    public function updateInventory(Request $request)
    {
        $request->validate([
            'inventory_pdf' => 'required|mimes:pdf|max:5120', // Max 5MB
        ]);

        $setting = SiteSetting::firstOrNew(['key' => 'inventory_pdf']);

        if ($setting->value) {
            Storage::disk('public')->delete($setting->value);
        }

        $pdfPath = $request->file('inventory_pdf')->store('files/inventory', 'public');
        $setting->value = $pdfPath;
        $setting->save();

        return back()->with('success', 'File Inventaris PDF berhasil diperbarui.');
    }

    // Hapus data fasilitas & foto slidernya
    public function destroy(Facility $facility)
    {
        // Hapus Cover
        Storage::disk('public')->delete($facility->image);

        // Hapus semua foto slider di storage
        foreach ($facility->galleries as $gallery) {
            Storage::disk('public')->delete($gallery->image_path);
        }

        $facility->delete(); // Otomatis hapus gallery di DB karena cascade

        return back()->with('success', 'Data sarana dihapus.');
    }
}