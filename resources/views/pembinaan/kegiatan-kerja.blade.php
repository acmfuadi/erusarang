@extends('layouts.app')

@section('content')
    {{-- HERO SECTION --}}
    <section class="relative h-[40vh] flex items-center bg-[#2D2B29] overflow-hidden">
        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            <span class="text-[#EBB843] text-xs font-black uppercase tracking-[0.5em] mb-4 block">Workshop Area</span>
            <h1 class="text-4xl md:text-6xl text-white font-black uppercase tracking-tighter">
                Kegiatan <br><span class="text-white/20">Kerja (Giatja)</span>
            </h1>
        </div>
    </section>

    {{-- BREADCRUMBS --}}
    <div class="bg-slate-100 border-b border-slate-200 py-4">
        <div class="container mx-auto px-6 lg:px-20 text-[10px] font-bold uppercase tracking-widest text-slate-400">
            <a href="/" class="hover:text-[#2D2B29]">Beranda</a> 
            <span class="mx-3">/</span> <span class="text-[#2D2B29]">Pembinaan</span> 
            <span class="mx-3">/</span> <span class="text-[#EBB843]">Kegiatan Kerja</span>
        </div>
    </div>

    <section class="py-20 bg-slate-50">
        <div class="container mx-auto px-6 lg:px-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
                
                {{-- SISI KIRI: WORKSHOP LIST --}}
                <div class="lg:col-span-7">
                    {{-- JUDUL & NARASI --}}
                    <div class="max-w-3xl mb-8"> {{-- Margin-bottom dikurangi --}}
                        <h2 class="text-3xl md:text-4xl text-[#2D2B29] leading-none uppercase tracking-wider mb-6">
                            <span class="font-black">Sentra</span> <span class="font-medium ml-1">Produksi Efektif</span>
                        </h2>
                        <p class="text-slate-600 leading-relaxed font-medium text-justify">
                            Rutan Kelas I Semarang terus berkomitmen dalam mendayagunakan hasil kerja secara optimal, serta mengelola hasil produksi secara profesional guna menjamin kemandirian serta keterampilan bagi seluruh warga binaan.
                        </p>
                    </div>

                    {{-- Jarak mt-20 diubah menjadi mt-10 agar tidak terlalu lebar --}}
                    <div class="relative mt-10">
                        {{-- 1. PERIKANAN --}}
                        <div class="relative z-10 p-8 lg:pr-40 h-[160px] flex flex-col justify-center bg-[#2D2B29] text-white overflow-hidden border-b border-white/10 text-left">
                            <div class="absolute top-10 right-10 flex flex-col items-end">
                                <span class="text-sm font-black italic uppercase tracking-widest text-[#EBB843]">Perikanan</span>
                                <i class="fa-solid fa-fish-fins text-white/5 text-7xl mt-1"></i>
                            </div>
                            <div class="relative">
                                <div class="w-12 h-[2px] bg-[#EBB843] mb-4"></div>
                                <p class="text-[11px] text-slate-300 uppercase leading-relaxed max-w-[450px]">
                                    Program budidaya ikan air tawar secara intensif dan berkelanjutan yang melibatkan warga binaan untuk memenuhi kebutuhan pasar lokal dan internal.
                                </p>
                            </div>
                        </div>

                        {{-- 2. PETERNAKAN (COKLAT) --}}
                        <div class="relative z-30 p-8 lg:pr-40 h-[160px] flex flex-col justify-center bg-[#2D2B29] text-white overflow-hidden border-b-4 border-b-white/20 text-left border-x border-white/10 border-t-0">
                            <div class="absolute top-10 right-10 flex flex-col items-end">
                                <span class="text-sm font-black italic uppercase tracking-widest text-[#EBB843]">Peternakan</span>
                                <i class="fa-solid fa-cow text-white/5 text-7xl mt-1"></i>
                            </div>
                            <div class="relative">
                                <div class="w-12 h-[2px] bg-[#EBB843] mb-4"></div>
                                <p class="text-[11px] text-slate-300 uppercase leading-relaxed max-w-[450px]">
                                    Pengelolaan ternak unggas dan mamalia yang terintegrasi dengan sistem manajemen pakan modern serta pengawasan kesehatan hewan secara berkala.
                                </p>
                            </div>
                        </div>

                        {{-- 3. PERTANIAN (KUNING) --}}
                        <div class="relative z-20 p-8 lg:pr-40 h-[160px] flex flex-col justify-center bg-[#EBB843] text-white -mt-6 -translate-x-10 overflow-hidden border-b-4 border-b-white/40 text-left">
                            <div class="absolute top-10 right-10 flex flex-col items-end">
                                <span class="text-sm font-black italic uppercase tracking-widest text-white">Pertanian</span>
                                <i class="fa-solid fa-leaf text-white/20 text-7xl mt-1"></i>
                            </div>
                            <div class="relative">
                                <div class="w-12 h-[2px] bg-white mb-4"></div>
                                <p class="text-[11px] text-white uppercase leading-relaxed max-w-[450px]">
                                    Optimalisasi lahan produktif rutan melalui penanaman sayuran organik dan tanaman pangan berkualitas tinggi untuk mendukung ketahanan pangan.
                                </p>
                            </div>
                        </div>

                        {{-- 4. KERAJINAN TANGAN --}}
                        <div class="relative z-10 p-8 lg:pr-40 h-[160px] flex flex-col justify-center bg-white text-[#2D2B29] -mt-6 overflow-hidden border-b border-slate-200 text-left">
                            <div class="absolute top-10 right-10 flex flex-col items-end">
                                <span class="text-sm font-black italic uppercase tracking-widest text-slate-300">Kerajinan Tangan</span>
                                <i class="fa-solid fa-hammer text-slate-100 text-7xl mt-1"></i>
                            </div>
                            <div class="relative">
                                <div class="w-12 h-[2px] bg-[#EBB843] mb-4"></div>
                                <p class="text-[11px] text-slate-600 uppercase leading-relaxed max-w-[450px]">
                                    Produksi berbagai karya seni dan kriya yang menggabungkan estetika tradisional dengan sentuhan modern melalui tangan terampil warga binaan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SISI KANAN TETAP (DILOCK) --}}
                <div class="lg:col-span-5">
                    <div class="p-8 lg:p-12 bg-white relative border border-slate-200 shadow-sm">
                        <div class="mb-12">
                            <h2 class="text-2xl md:text-3xl text-[#2D2B29] leading-none uppercase tracking-wider mb-6">
                                <span class="font-black">Manajemen</span> <span class="font-medium ml-1">Produksi</span>
                            </h2>
                            <p class="text-slate-600 leading-relaxed font-medium text-justify">
                                Berkomitmen melakukan pemeliharaan standar mutu demi menjamin kualitas pelayanan publik serta kontribusi nyata bagi negara.
                            </p>
                        </div>

                        <div class="space-y-8">
                            <div class="flex items-stretch -mr-16 lg:-mr-24 bg-[#2D2B29]">
                                <div class="w-24 min-h-[110px] bg-white border-y border-l border-slate-200 flex items-center justify-center text-[#2D2B29] text-3xl shrink-0">
                                    <i class="fa-solid fa-chart-line"></i>
                                </div>
                                <div class="p-6 flex flex-col justify-center border-l-4 border-white/20">
                                    <h4 class="text-xs font-black text-[#EBB843] uppercase tracking-widest mb-2">Kontribusi PNBP</h4>
                                    <p class="text-[10px] text-slate-300 leading-relaxed uppercase">Optimalisasi hasil karya warga binaan sebagai wujud nyata setoran pendapatan negara bukan pajak.</p>
                                </div>
                            </div>
                            <div class="flex items-stretch -mr-16 lg:-mr-24 bg-[#EBB843]">
                                <div class="w-24 min-h-[110px] bg-white border-y border-l border-slate-200 flex items-center justify-center text-[#2D2B29] text-3xl shrink-0">
                                    <i class="fa-solid fa-hand-holding-dollar"></i>
                                </div>
                                <div class="p-6 flex flex-col justify-center border-l-4 border-white/40">
                                    <h4 class="text-xs font-black text-white uppercase tracking-widest mb-2">Premi Warga Binaan</h4>
                                    <p class="text-[10px] text-white leading-relaxed uppercase">Pemberian upah atau premi bagi warga binaan sebagai bentuk apresiasi atas produktivitas dan kemandirian.</p>
                                </div>
                            </div>
                            <div class="flex items-stretch -mr-16 lg:-mr-24 bg-white border border-slate-200">
                                <div class="w-24 min-h-[110px] bg-slate-50 border-r border-slate-200 flex items-center justify-center text-[#2D2B29] text-3xl shrink-0">
                                    <i class="fa-solid fa-shield-halved"></i>
                                </div>
                                <div class="p-6 flex flex-col justify-center border-l-4 border-slate-200">
                                    <h4 class="text-xs font-black text-[#2D2B29] uppercase tracking-widest mb-2">Standar Mutu</h4>
                                    <p class="text-[10px] text-slate-500 leading-relaxed uppercase">Jaminan kualitas produk melalui pengawasan yang disiplin serta berkelanjutan di setiap lini produksi.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection