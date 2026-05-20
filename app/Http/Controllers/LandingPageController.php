<?php

namespace App\Http\Controllers;

use App\Models\Official; 
use App\Models\Facility; 
use App\Models\SiteSetting;
use App\Models\Product;
use App\Models\Complaint;
use App\Models\PersonalitySchedule;
use App\Models\LegalConsultation;
use App\Models\LegalAidApplication;
use App\Models\Integrasi; // Tambahkan ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class LandingPageController extends Controller
{
    /**
     * 1. Home / Landing Page
     */
    public function index()
    {
        $pejabat = Official::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        $sliders = collect([]); 
        $news = collect([]);
        $photos = collect([]); 
        $videos = collect([]);

        return view('welcome', compact('pejabat', 'sliders', 'news', 'photos', 'videos'));
    }

    /**
     * 2. Profil Section
     */
    public function sejarah() { return view('profil.sejarah'); }
    public function visiMisi() { return view('profil.visi-misi'); }

    public function struktur()
    {
        $pejabat = Official::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        return view('profil.struktur', compact('pejabat'));
    }

    public function pimpinan()
    {
        $pejabat = Official::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        $pimpinan = Official::where('is_active', true)
                            ->where('jabatan', 'LIKE', '%Kepala%')
                            ->first() ?? $pejabat->first();
                            
        return view('profil.pimpinan', compact('pimpinan', 'pejabat'));
    }

    public function sarana() 
    { 
        $facilities = Facility::with('galleries')->latest()->get();
        return view('profil.sarana', compact('facilities')); 
    }

    /**
     * 3. Layanan Section
     */
    public function kunjungan() { return view('layanan.kunjungan'); }
    public function pengaduan() { return view('layanan.pengaduan'); }

    public function storePengaduan(Request $request)
    {
        $validated = $request->validate([
            'nama_pelapor'   => 'nullable|string|max:100',
            'whatsapp'       => 'required|numeric|digits_between:10,15',
            'kategori'       => 'required|string',
            'waktu_kejadian' => 'required|date',
            'lokasi'         => 'required|string',
            'isi_laporan'    => 'required|string|min:20',
            'lampiran'       => 'nullable|file|mimes:jpg,png,pdf|max:5120',
        ]);

        if ($request->hasFile('lampiran')) {
            $path = $request->file('lampiran')->store('complaints', 'public');
            $validated['lampiran'] = $path;
        }

        Complaint::create($validated);
        return back()->with('success', 'Laporan Anda telah berhasil kami terima.');
    }

    // --- SEKSI BANTUAN HUKUM ---
    public function bantuanHukum() { return view('layanan.bantuan-hukum'); }

    public function konsultasiHukum(Request $request) 
    { 
        $consultations = LegalConsultation::query()
            ->when($request->search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name_initials', 'like', "%{$search}%")
                      ->orWhere('problem_description', 'like', "%{$search}%");
                });
            })
            ->when($request->category, function ($query, $category) {
                return $query->where('category', $category);
            })
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('layanan.konsultasi-hukum', compact('consultations')); 
    }

    public function pendampinganHukum() { return view('layanan.pendampingan-hukum'); }

    public function storePendampingan(Request $request)
    {
        $validated = $request->validate([
            'nama'              => 'required|string|max:255',
            'umur'              => 'required|numeric',
            'jenis_kelamin'     => 'required|in:L,P',
            'telepon_keluarga'  => 'required|string|max:20',
            'agama'             => 'nullable|string',
            'pekerjaan'         => 'nullable|string',
            'alamat'            => 'required|string',
            'jenis_pendampingan'=> 'required|string',
            'perkara'           => 'required|string',
            'uraian_singkat'    => 'required|string',
            'file_ttd'          => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'file_ktp'          => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'file_kk'           => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'file_sktm'         => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $files = ['file_ttd', 'file_ktp', 'file_kk', 'file_sktm'];
        foreach ($files as $fileKey) {
            if ($request->hasFile($fileKey)) {
                $validated[$fileKey] = $request->file($fileKey)->store('legal_aid_applications', 'public');
            }
        }

        LegalAidApplication::create($validated);
        return back()->with('success', 'Permohonan bantuan hukum Anda berhasil terkirim.');
    }

    // --- SEKSI INTEGRASI ---
    public function integrasi() { return view('layanan.integrasi'); }
    
    public function verifyFamily(Request $request) 
    { 
        $request->validate(['no_registrasi' => 'required|string']);

        $data = Integrasi::where('no_registrasi', $request->no_registrasi)->first();

        if ($data) {
            return view('layanan.hasil-integrasi', compact('data'));
        }

        return back()->with('error', 'Nomor Registrasi tidak ditemukan.');
    }

    /**
     * 4. Pembinaan Section
     */
    public function kepribadian() 
    { 
        $schedules = PersonalitySchedule::orderBy('sort_order', 'asc')->get();
        return view('pembinaan.kepribadian', compact('schedules')); 
    }
    
    public function kemandirian() 
    { 
        $products = Product::where('is_active', true)->latest()->take(6)->get();
        return view('pembinaan.kemandirian', compact('products')); 
    }

    public function kegiatanKerja() { return view('pembinaan.kegiatan-kerja'); }

    /**
     * 5. Berita Section
     */
    public function news() { return view('berita.index'); }
    public function newsShow($slug) { return view('berita.show', compact('slug')); }

    /**
     * 6. Footer & Legal
     */
    public function kontak() { return view('kontak'); }
    public function prasyarat() { return view('legal.prasyarat'); }
    public function privasi() { return view('legal.privasi'); }

    /**
     * 7. Inventaris
     */
    public function downloadInventaris()
    {
        $setting = SiteSetting::where('key', 'inventory_pdf')->first();
        if ($setting && $setting->value) {
            $path = storage_path('app/public/' . $setting->value);
            if (file_exists($path)) {
                return response()->file($path, ['Content-Type' => 'application/pdf']);
            }
        }
        return back()->with('error', 'Dokumen tidak tersedia.');
    }
}