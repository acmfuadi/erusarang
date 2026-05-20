@extends('layouts.app')

@section('content')
    {{-- HERO SECTION --}}
    <section class="relative h-[40vh] flex items-center bg-[#2D2B29] overflow-hidden">
        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            <span class="text-[#EBB843] text-xs font-black uppercase tracking-[0.5em] mb-4 block">Akses Keadilan</span>
            <h1 class="text-4xl md:text-6xl text-white font-black uppercase tracking-tighter leading-none">
                Bantuan <br><span class="text-[#EBB843] italic font-light">Hukum Gratis</span>
            </h1>
        </div>
    </section>

    {{-- BREADCRUMBS --}}
    <div class="bg-slate-50 border-b border-slate-100 py-4">
        <div class="container mx-auto px-6 lg:px-20 text-[10px] font-bold uppercase tracking-widest text-slate-400">
            <a href="/" class="hover:text-[#2D2B29]">Beranda</a> 
            <span class="mx-3">/</span> <span class="text-[#2D2B29]">Layanan</span> 
            <span class="mx-3">/</span> <span class="text-[#EBB843]">Bantuan Hukum</span>
        </div>
    </div>

    <section class="py-20 bg-white">
        <div class="container mx-auto px-6 lg:px-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
                
                {{-- SISI KIRI: INFORMASI UTAMA (TIDAK DIUBAH SEDIKITPUN) --}}
                <div class="lg:col-span-8">
                    <div class="mb-12">
                        <h2 class="text-3xl font-black text-[#2D2B29] uppercase tracking-tighter mb-6">
                            Keadilan Untuk <span class="text-[#EBB843]">Semua Orang</span>
                        </h2>
                        <p class="text-slate-600 leading-relaxed text-justify font-medium">
                            Sesuai dengan **UU No. 16 Tahun 2011**, negara menjamin hak konstitusional setiap warga negara atas pengakuan, jaminan, perlindungan, dan kepastian hukum yang adil. Rutan Kelas I Semarang bekerja sama dengan Organisasi Bantuan Hukum (OBH) terakreditasi untuk memberikan layanan hukum secara cuma-cuma bagi tahanan yang kurang mampu.
                        </p>
                    </div>

                    {{-- PROSEDUR & SYARAT (ANGKA BESAR ESTETIK + NARASI PRESISI) --}}
                    <div class="mb-16">
                        <h3 class="text-sm font-black text-[#2D2B29] uppercase tracking-widest mb-10 flex items-center gap-3">
                            <span class="w-8 h-[1px] bg-[#2D2B29]"></span>
                            Prosedur & Syarat Pengajuan
                        </h3>

                        <div class="flex flex-col relative">
                            {{-- Step 01 - Coklat --}}
                            <div class="flex items-stretch relative z-30 shadow-2xl w-full bg-[#2D2B29] border-b-4 border-b-white/10 border-x border-white/10 border-t-0">
                                <span class="absolute -right-2 bottom-0 text-8xl md:text-9xl font-black text-white/[0.03] italic leading-none pointer-events-none">01</span>
                                <div class="text-[#EBB843] w-24 md:w-32 flex items-center justify-center text-3xl md:text-5xl py-8 flex-shrink-0">
                                    <i class="fa-solid fa-file-signature"></i>
                                </div>
                                <div class="p-8 lg:pr-40 h-[160px] flex flex-col justify-center relative overflow-hidden text-white flex-1 text-left">
                                    <h4 class="text-sm font-black uppercase tracking-widest mb-2">PERMOHONAN LAYANAN</h4>
                                    <p class="text-[11px] text-slate-300 uppercase leading-relaxed max-w-[480px]">
                                        Mengajukan permohonan secara lisan maupun tertulis kepada petugas Subseksi Bantuan Hukum dan Penyuluhan;
                                    </p>
                                </div>
                            </div>

                            {{-- Step 02 - Kuning (Menjorok Kiri) --}}
                            <div class="flex items-stretch relative z-20 -mt-6 shadow-xl w-full -ml-4 md:-ml-10 bg-[#EBB843] border-b-4 border-b-white/20">
                                <span class="absolute -right-2 bottom-0 text-8xl md:text-9xl font-black text-white/[0.08] italic leading-none pointer-events-none">02</span>
                                <div class="text-white w-24 md:w-32 flex items-center justify-center text-3xl md:text-5xl py-8 flex-shrink-0">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </div>
                                <div class="p-8 lg:pr-40 h-[160px] flex flex-col justify-center relative overflow-hidden text-white flex-1 text-left">
                                    <h4 class="text-sm font-black uppercase tracking-widest mb-2 text-white">PENGISIAN FORMULIR</h4>
                                    <p class="text-[11px] text-white uppercase leading-relaxed max-w-[480px]">
                                        Mengisi formulir permohonan bantuan hukum pada fitur pendampingan hukum;
                                    </p>
                                </div>
                            </div>

                            {{-- Step 03 - Putih --}}
                            <div class="flex items-stretch relative z-10 -mt-6 shadow-lg w-full bg-white border-x border-gray-100 border-t-0 border-b-0">
                                <span class="absolute -right-2 bottom-0 text-8xl md:text-9xl font-black text-black/[0.02] italic leading-none pointer-events-none">03</span>
                                <div class="text-[#EBB843] w-24 md:w-32 flex items-center justify-center text-3xl md:text-5xl py-8 flex-shrink-0">
                                    <i class="fa-solid fa-folder-open"></i>
                                </div>
                                <div class="p-8 lg:pr-40 h-[160px] flex flex-col justify-center relative overflow-hidden text-[#2D2B29] flex-1 text-left">
                                    <h4 class="text-sm font-black uppercase tracking-widest mb-2 text-[#2D2B29]">BERKAS ADMINISTRASI</h4>
                                    <p class="text-[11px] text-slate-500 uppercase leading-relaxed max-w-[480px]">
                                        Menyerahkan berkas permohonan bantuan hukum yang meliputi FC KTP, FC KK, dan Surat Keterangan Tidak Mampu (SKTM);
                                    </p>
                                </div>
                            </div>

                            {{-- Step 04 - Coklat (Menempel Rapi) --}}
                            <div class="flex items-stretch relative z-0 mt-0 shadow-2xl w-full bg-[#2D2B29] border-x border-white/10 border-t-0 border-b-0">
                                <span class="absolute -right-2 bottom-0 text-8xl md:text-9xl font-black text-white/[0.03] italic leading-none pointer-events-none">04</span>
                                <div class="text-[#EBB843] w-24 md:w-32 flex items-center justify-center text-3xl md:text-5xl py-8 flex-shrink-0">
                                    <i class="fa-solid fa-building-columns"></i>
                                </div>
                                <div class="p-8 lg:pr-40 h-[160px] flex flex-col justify-center relative overflow-hidden text-white flex-1 text-left">
                                    <h4 class="text-sm font-black uppercase tracking-widest mb-2">PENYALURAN KE OBH</h4>
                                    <p class="text-[11px] text-slate-300 uppercase leading-relaxed max-w-[480px]">
                                        Permohonan diajukan kepada Organisasi Bantuan Hukum (OBH) yang terakreditasi melalui Subseksi Bantuan Hukum dan Penyuluhan.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- AKSES LAYANAN (SUDAH DIPERBAHARUI DENGAN ROUTE) --}}
                    <div>
                        <h3 class="text-xl font-black text-[#2D2B29] uppercase tracking-tighter mb-8 italic">
                            Akses Layanan Hukum
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <a href="{{ route('layanan.konsultasi-hukum') }}" class="group block p-6 border border-slate-200 hover:border-[#2D2B29] transition-all relative overflow-hidden">
                                <div class="relative z-10">
                                    <div class="text-[#EBB843] mb-4 text-xl"><i class="fa-solid fa-comments"></i></div>
                                    <h4 class="font-black text-[#2D2B29] text-[13px] uppercase tracking-wide group-hover:text-[#EBB843]">Konsultasi Hukum</h4>
                                </div>
                            </a>
                            <a href="{{ route('layanan.pendampingan-hukum') }}" class="group block p-6 border border-slate-200 hover:border-[#2D2B29] transition-all relative overflow-hidden">
                                <div class="relative z-10">
                                    <div class="text-[#EBB843] mb-4 text-xl"><i class="fa-solid fa-user-shield"></i></div>
                                    <h4 class="font-black text-[#2D2B29] text-[13px] uppercase tracking-wide group-hover:text-[#EBB843]">Pendampingan Hukum</h4>
                                </div>
                            </a>
                            <a href="{{ route('layanan.monitoring-bantuan') }}" class="group block p-6 border border-slate-200 hover:border-[#2D2B29] transition-all relative overflow-hidden">
                                <div class="relative z-10">
                                    <div class="text-[#EBB843] mb-4 text-xl"><i class="fa-solid fa-chart-line"></i></div>
                                    <h4 class="font-black text-[#2D2B29] text-[13px] uppercase tracking-wide group-hover:text-[#EBB843]">Monitoring</h4>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- SISI KANAN: SIDEBAR PROFESIONAL --}}
                <div class="lg:col-span-4">
                    <div class="space-y-6 sticky top-24">
                        
                        {{-- 1. MAKLUMAT PELAYANAN --}}
                        <div class="bg-white p-6 border-l-4 border-[#2D2B29] shadow-sm ring-1 ring-slate-100">
                            <h3 class="text-[#2D2B29] font-black uppercase tracking-[0.2em] text-[9px] mb-3">Maklumat Pelayanan</h3>
                            <p class="text-[10px] italic text-slate-500 leading-relaxed uppercase">
                                "Kami berjanji menyelenggarakan pelayanan bantuan hukum sesuai standar pelayanan yang ditetapkan, tanpa dipungut biaya apapun (Gratis)."
                            </p>
                        </div>

                        {{-- 2. JADWAL LAYANAN --}}
                        <div class="bg-[#2D2B29] p-8 text-white shadow-xl relative overflow-hidden group">
                            <i class="fa-solid fa-clock absolute -right-4 -bottom-4 text-white/[0.05] text-8xl"></i>
                            <h3 class="text-[#EBB843] font-black uppercase tracking-[0.2em] text-[10px] mb-6 border-b border-white/10 pb-4">Pos Bantuan Hukum</h3>
                            <div class="space-y-4 relative z-10">
                                <div>
                                    <span class="block text-[9px] text-white/40 uppercase mb-1">Hari Kerja</span>
                                    <p class="text-sm font-bold text-white">Senin s/d Kamis</p>
                                </div>
                                <div>
                                    <span class="block text-[9px] text-white/40 uppercase mb-1">Jam Layanan</span>
                                    <p class="text-sm font-bold text-[#EBB843]">09:00 — 12:00 WIB</p>
                                </div>
                            </div>
                        </div>

                        {{-- 3. DASAR HUKUM --}}
                        <div class="bg-slate-50 p-8 border border-slate-100">
                            <h3 class="text-[#2D2B29] font-black uppercase tracking-[0.2em] text-[10px] mb-6 border-b border-slate-200 pb-4">Landasan Hukum</h3>
                            <ul class="space-y-4">
                                <li class="flex gap-3">
                                    <span class="text-[#EBB843] font-black text-xs">01</span>
                                    <p class="text-[10px] text-slate-600 font-bold uppercase leading-tight">UU Nomor 16 Tahun 2011 Tentang Bantuan Hukum</p>
                                </li>
                                <li class="flex gap-3">
                                    <span class="text-[#EBB843] font-black text-xs">02</span>
                                    <p class="text-[10px] text-slate-600 font-bold uppercase leading-tight">Permenkumham No. 4 Tahun 2021</p>
                                </li>
                            </ul>
                        </div>

                        {{-- 4. MITRA OBH --}}
                        <div class="bg-white p-8 border border-slate-100 shadow-sm">
                            <h3 class="text-[#2D2B29] font-black uppercase tracking-[0.2em] text-[10px] mb-6 border-b border-slate-200 pb-4">Mitra Terakreditasi</h3>
                            <div class="grid grid-cols-2 gap-3 grayscale opacity-60 hover:opacity-100 transition-all cursor-default">
                                <div class="h-12 bg-slate-50 flex items-center justify-center border border-slate-100 text-[8px] font-bold text-slate-400 uppercase">Logo OBH 1</div>
                                <div class="h-12 bg-slate-50 flex items-center justify-center border border-slate-100 text-[8px] font-bold text-slate-400 uppercase">Logo OBH 2</div>
                                <div class="h-12 bg-slate-50 flex items-center justify-center border border-slate-100 text-[8px] font-bold text-slate-400 uppercase">Logo OBH 3</div>
                                <div class="h-12 bg-slate-50 flex items-center justify-center border border-slate-100 text-[8px] font-bold text-slate-400 uppercase">Lainnya</div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection