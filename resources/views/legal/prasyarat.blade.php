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
                    Prasyarat <span class="text-[#EBB843]">& Ketentuan_</span>
                </h1>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-widest italic">
                    Dokumen Resmi Layanan Digital E-RUSARANG
                </p>
            </div>

            {{-- Content Area --}}
            <div class="prose prose-slate max-w-none prose-p:text-slate-600 prose-headings:text-[#2D2B29] prose-headings:uppercase prose-headings:tracking-tighter prose-strong:text-[#2D2B29]">
                
                <p class="lead text-lg text-slate-500">
                    Selamat datang di E-RUSARANG. Dengan mengakses atau menggunakan layanan kami, Anda dianggap telah membaca, memahami, dan menyetujui seluruh ketentuan yang ditetapkan di bawah ini.
                </p>

                <h3>1. Ruang Lingkup Layanan</h3>
                <p>E-RUSARANG merupakan platform digital resmi milik Rutan Kelas I Semarang yang bertujuan untuk memberikan kemudahan akses informasi publik, transparansi pembinaan, dan layanan kunjungan bagi masyarakat umum serta keluarga Warga Binaan Pemasyarakatan (WBP).</p>

                <h3>2. Kewajiban Pengguna</h3>
                <p>Sebagai pengguna, Anda setuju untuk:</p>
                <ul>
                    <li>Memberikan informasi yang akurat dan benar (terutama saat verifikasi NIK).</li>
                    <li>Tidak melakukan tindakan yang dapat merusak infrastruktur digital kami (hacking, spamming, dsb).</li>
                    <li>Menggunakan informasi yang diperoleh dari situs ini untuk tujuan yang legal dan tidak melanggar norma hukum.</li>
                </ul>

                <h3>3. Batasan Tanggung Jawab</h3>
                <p>Rutan Kelas I Semarang berupaya semaksimal mungkin untuk menyediakan data yang akurat. Namun, kami tidak bertanggung jawab atas kerugian yang timbul akibat:</p>
                <ul>
                    <li>Kesalahan input data oleh pengguna.</li>
                    <li>Gangguan teknis dari pihak penyedia layanan internet pengguna.</li>
                    <li>Penyalahgunaan informasi oleh pihak ketiga akibat kelalaian pengguna dalam menjaga kerahasiaan data pribadi.</li>
                </ul>

                <h3>4. Hak Kekayaan Intelektual</h3>
                <p>Seluruh konten yang tersedia di situs ini, termasuk namun tidak terbatas pada logo, teks, grafik, dan foto, adalah milik sah Rutan Kelas I Semarang dan dilindungi oleh Undang-Undang Hak Cipta Republik Indonesia.</p>

                <h3>5. Perubahan Ketentuan</h3>
                <p>Kami berhak untuk mengubah prasyarat ini sewaktu-waktu tanpa pemberitahuan terlebih dahulu guna menyesuaikan dengan kebijakan terbaru dari Direktorat Jenderal Pemasyarakatan maupun regulasi pemerintah lainnya.</p>

                <div class="mt-20 p-8 border-2 border-dashed border-slate-200 flex flex-col items-center text-center">
                    <div class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center text-[#EBB843] mb-4">
                        <i class="fa-solid fa-gavel text-xl"></i>
                    </div>
                    <h4 class="text-sm font-black uppercase text-[#2D2B29] mb-2 tracking-widest">Kepatuhan Hukum</h4>
                    <p class="text-[11px] text-slate-400 max-w-md uppercase leading-relaxed">
                        Segala perselisihan yang timbul dari penggunaan layanan ini akan diselesaikan secara musyawarah dan tunduk pada hukum yang berlaku di wilayah hukum Pengadilan Negeri Semarang.
                    </p>
                </div>

            </div>
        </div>
    </section>
@endsection