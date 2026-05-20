@extends('layouts.app')

@section('content')
    <section class="py-24 bg-white font-roboto">
        <div class="container mx-auto px-6 lg:px-40">
            
            {{-- Header --}}
            <div class="mb-16 border-b border-slate-100 pb-10">
                <a href="{{ route('home') }}" class="text-[10px] font-black uppercase tracking-[0.3em] text-[#EBB843] hover:text-[#2D2B29] transition-colors flex items-center gap-3 mb-8">
                    <i class="fa-solid fa-arrow-left-long"></i> Kembali ke Beranda
                </a>
                <h1 class="text-4xl font-black text-[#2D2B29] uppercase tracking-tighter mb-4">
                    Kebijakan <span class="text-[#EBB843]">Privasi_</span>
                </h1>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-widest italic">
                    Efektif berlaku sejak: 01 Januari 2026
                </p>
            </div>

            {{-- Content --}}
            <div class="prose prose-slate max-w-none prose-p:text-slate-600 prose-headings:text-[#2D2B29] prose-headings:uppercase prose-headings:tracking-tighter prose-strong:text-[#2D2B29] prose-li:text-slate-600">
                
                <p class="lead text-lg text-slate-500">
                    Rutan Kelas I Semarang berkomitmen untuk melindungi dan menghormati privasi data pribadi Anda selama menggunakan layanan digital E-RUSARANG.
                </p>

                <h3>1. Data yang Kami Kumpulkan</h3>
                <p>Kami mengumpulkan informasi terbatas yang diperlukan untuk verifikasi layanan, antara lain:</p>
                <ul>
                    <li><strong>Data Identitas:</strong> Nomor Induk Kependudukan (NIK) untuk verifikasi hubungan keluarga dengan WBP.</li>
                    <li><strong>Data Kontak:</strong> Alamat email atau nomor WhatsApp jika Anda menggunakan fitur pengaduan.</li>
                    <li><strong>Log Teknis:</strong> Alamat IP dan informasi perangkat untuk keamanan sistem dari upaya akses ilegal.</li>
                </ul>

                <h3>2. Penggunaan Informasi</h3>
                <p>Informasi yang Anda berikan digunakan secara eksklusif untuk:</p>
                <ul>
                    <li>Memvalidasi akses ke fitur khusus keluarga (cek status pembinaan & integrasi).</li>
                    <li>Menanggapi laporan pengaduan atau aspirasi yang Anda kirimkan.</li>
                    <li>Meningkatkan kualitas layanan digital di Rutan Kelas I Semarang.</li>
                </ul>

                <h3>3. Keamanan Data</h3>
                <p>Kami menerapkan standar keamanan enkripsi SSL (Secure Socket Layer) untuk memastikan data yang dikirimkan antara perangkat Anda dan server kami tidak dapat disadap oleh pihak luar. Data NIK tidak disimpan secara terbuka dalam log sistem publik.</p>

                <h3>4. Pengungkapan Pihak Ketiga</h3>
                <p>Rutan Kelas I Semarang <strong>tidak akan menjual, menyewakan, atau memberikan</strong> data pribadi Anda kepada pihak swasta atau pihak ketiga lainnya untuk kepentingan komersial. Pengungkapan data hanya dilakukan jika diwajibkan oleh hukum atau instruksi resmi dari instansi penegak hukum yang berwenang.</p>

                <div class="mt-20 p-10 bg-[#2D2B29] text-white relative overflow-hidden group">
                    {{-- Aksen Dekorasi --}}
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 -mr-16 -mt-16 rotate-45 group-hover:bg-[#EBB843]/10 transition-colors"></div>
                    
                    <h4 class="text-[#EBB843] text-sm font-black uppercase tracking-widest mb-4">Persetujuan Anda</h4>
                    <p class="text-xs text-white/60 leading-relaxed font-light italic">
                        Dengan menggunakan layanan ini, Anda dianggap telah membaca dan menyetujui seluruh ketentuan dalam Kebijakan Privasi ini. Kami berhak melakukan perubahan kebijakan sewaktu-waktu sesuai dengan peraturan Direktorat Jenderal Pemasyarakatan yang berlaku.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection