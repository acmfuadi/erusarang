@extends('layouts.app')

@section('content')

    {{-- ================= HERO SECTION ================= --}}
    <section class="relative h-[40vh] flex items-center bg-[#2D2B29] overflow-hidden">
        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            <span class="text-[#EBB843] text-xs font-black uppercase tracking-[0.5em] mb-4 block">Productive Prison</span>
            <h1 class="text-4xl md:text-6xl text-white font-black uppercase tracking-tighter">
                Pembinaan <br><span class="text-white/20">Kemandirian</span>
            </h1>
        </div>
    </section>

    {{-- ================= BREADCRUMBS ================= --}}
    <div class="bg-slate-50 border-b border-slate-100 py-4">
        <div class="container mx-auto px-6 lg:px-20 text-[10px] font-bold uppercase tracking-widest text-slate-400">
            <a href="/" class="hover:text-[#2D2B29]">Beranda</a> 
            <span class="mx-3">/</span> <span class="text-[#2D2B29]">Pembinaan</span> 
            <span class="mx-3">/</span> <span class="text-[#EBB843]">Kemandirian</span>
        </div>
    </div>

    {{-- ================= INTRO & BIDANG KEAHLIAN ================= --}}
    <section class="pt-24 pb-12 bg-[#F5F5F5]">
        <div class="container mx-auto px-6 lg:px-20">
            <div class="max-w-3xl mb-16">
                <div class="max-w-xl mb-6">
                    <h2 class="text-3xl md:text-4xl text-[#2D2B29] leading-none uppercase tracking-wider">
                        <span class="font-black">Dari Balik</span> <span class="font-medium ml-1">Jeruji</span>
                    </h2>
                </div>
                <p class="text-slate-600 leading-relaxed text-sm lg:text-base">
                    Kami membekali warga binaan dengan berbagai keterampilan praktis dan sertifikasi keahlian. Melalui bengkel kerja yang dikelola secara profesional, mereka dilatih untuk menghasilkan produk berkualitas tinggi yang memiliki nilai jual di pasar luas.
                </p>
            </div>

            {{-- GRID BIDANG KEAHLIAN --}}
            <div class="relative mb-0 w-full">
                <div class="hidden lg:flex relative w-full items-stretch">
                    
                    {{-- BOX 1: Pertanian --}}
                    <div class="flex-1 h-64 bg-[#2D2B29] flex flex-col justify-between p-8 relative z-10 border-r border-white/5 text-left">
                        <div class="relative z-10">
                            <p class="text-[11px] text-white/50 leading-relaxed uppercase tracking-wide max-w-[180px] font-medium">Budidaya tanaman pangan dan hortikultura produktif guna mendukung ketahanan pangan.</p>
                        </div>
                        <div class="flex flex-col z-10">
                            <h3 class="text-[9px] font-black uppercase tracking-widest text-[#EBB843] mb-1">Bidang Keahlian</h3>
                            <h4 class="text-white text-base font-bold italic uppercase tracking-[0.1em]">Pertanian</h4>
                        </div>
                    </div>

                    {{-- BOX 2: Perikanan --}}
                    <div class="flex-1 h-64 bg-[#2D2B29] flex flex-col justify-between p-8 relative z-10 border-r border-white/5 text-left">
                        <div class="relative z-10">
                            <p class="text-[11px] text-white/50 leading-relaxed uppercase tracking-wide max-w-[180px] font-medium">Pengelolaan budidaya ikan tawar air tenang dan sistem bioflok modern secara berkelanjutan.</p>
                        </div>
                        <div class="flex flex-col z-10">
                            <h3 class="text-[9px] font-black uppercase tracking-widest text-[#EBB843] mb-1">Bidang Keahlian</h3>
                            <h4 class="text-white text-base font-bold italic uppercase tracking-[0.1em]">Perikanan</h4>
                        </div>
                    </div>

                    {{-- BOX 3: Peternakan --}}
                    <div class="flex-1 h-64 bg-[#EBB843] flex flex-col justify-between p-8 relative z-20 translate-y-6 -mx-4 text-left border-l-4 border-l-white/40 shadow-none">
                        <div class="relative z-10">
                            <p class="text-[11px] text-white leading-relaxed uppercase tracking-wide max-w-[180px] font-bold">Pengembangan ternak unggas ayam petelur dengan manajemen pakan mandiri berkualitas tinggi.</p>
                        </div>
                        <div class="flex flex-col z-10">
                            <h3 class="text-[9px] font-black uppercase tracking-widest text-white mb-1">Bidang Keahlian</h3>
                            <h4 class="text-white text-base font-bold italic uppercase tracking-[0.1em]">Peternakan</h4>
                        </div>
                    </div>

                    {{-- BOX 4: Kerajinan --}}
                    <div class="flex-1 h-64 bg-white flex flex-col justify-between p-8 relative z-30 text-left border-l-4 border-l-slate-200 shadow-none">
                        <div class="relative z-10">
                            <p class="text-[11px] text-slate-500 leading-relaxed uppercase tracking-wide max-w-[180px] font-bold">Produksi furnitur dan kriya bernilai seni tinggi hasil workshop kemandirian rutan.</p>
                        </div>
                        <div class="flex flex-col z-10">
                            <h3 class="text-[9px] font-black uppercase tracking-widest text-[#EBB843] mb-1">Bidang Keahlian</h3>
                            <h4 class="text-[#2D2B29] text-base font-bold italic uppercase tracking-[0.1em]">Kerajinan Tangan</h4>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- ================= SHOWCASE SECTION ================= --}}
    <section class="relative pt-20 pb-24 bg-[#F5F5F5] overflow-visible w-full">
        
        {{-- DEKORASI BACKGROUND KUNING (HORIZONTAL LIST BORDER DI BAWAH) --}}
        <div class="absolute top-[250px] left-[12%] w-[42%] h-[500px] bg-[#EBB843] z-0 border-b-4 border-b-white/20"></div>
        
        {{-- DEKORASI BACKGROUND COKELAT (VERTIKAL LIST BORDER DI SAMPING KIRI) --}}
        <div class="absolute top-[280px] right-[12%] w-[40%] h-[500px] bg-[#2D2B29] z-0 border-l-4 border-l-white/20"></div>

        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            
            {{-- MAIN SHOWCASE CONTAINER (NO BORDER) --}}
            <div class="bg-white p-10 lg:p-16 relative z-20 shadow-none border-none">
                
                <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6 relative z-10">
                    <div class="max-w-xl">
                        <span class="text-[#EBB843] text-[10px] font-black uppercase tracking-widest block mb-2">Showcase Produk</span>
                        <h2 class="text-3xl md:text-4xl text-[#2D2B29] leading-none uppercase tracking-wider">
                            <span class="font-black">Hasil</span> <span class="font-medium ml-1">Karya</span>
                        </h2>
                    </div>
                    {{-- TOMBOL E-KATALOG DISERAGAMKAN DENGAN KONTAK --}}
                    <a href="#" class="bg-[#EBB843] text-[#2D2B29] px-10 py-4 text-[11px] font-black uppercase tracking-[0.2em] hover:bg-[#2D2B29] hover:text-white transition-all duration-300 border-none shadow-none">
                        E-Katalog Produk
                    </a>
                </div>

                {{-- SLIDER UNIT --}}
                <div class="relative">
                    <button class="absolute -left-6 lg:-left-12 top-1/2 -translate-y-1/2 z-30 text-slate-300 hover:text-[#EBB843] transition-colors duration-300">
                        <i class="fa-solid fa-chevron-left text-2xl lg:text-3xl"></i>
                    </button>
                    <button class="absolute -right-6 lg:-right-12 top-1/2 -translate-y-1/2 z-30 text-slate-300 hover:text-[#EBB843] transition-colors duration-300">
                        <i class="fa-solid fa-chevron-right text-2xl lg:text-3xl"></i>
                    </button>

                    <div class="flex gap-6 overflow-x-auto scrollbar-hide snap-x relative z-10 pb-4">
                        @forelse($products as $product)
                            <div class="min-w-[70%] md:min-w-[45%] lg:min-w-[23.5%] snap-start group/item cursor-pointer">
                                <div class="relative aspect-square overflow-hidden bg-slate-50 mb-5">
                                    <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover transition-transform duration-500 group-hover/item:scale-105">
                                </div>
                                <h5 class="font-bold text-[#2D2B29] text-[12px] uppercase tracking-[0.1em] mb-1 group-hover/item:text-[#EBB843] transition-colors line-clamp-1">
                                    {{ $product->name }}
                                </h5>
                                <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest">
                                    {{ $product->category ?? 'Workshop Kemandirian' }}
                                </p>
                            </div>
                        @empty
                            <p class="text-[10px] text-slate-300 uppercase tracking-widest w-full text-center py-10">Belum ada produk</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= SERTIFIKASI ================= --}}
    <section class="py-12 bg-white relative z-10">
        <div class="container mx-auto px-6 lg:px-20">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                
                <div class="lg:w-1/3">
                    <div class="w-20 h-20 bg-[#EBB843] flex items-center justify-center text-white text-3xl mb-8 shadow-none border-none">
                        <i class="fa-solid fa-certificate"></i>
                    </div>
                    <div class="max-w-xl mb-6">
                        <h2 class="text-3xl md:text-4xl text-[#2D2B29] leading-none uppercase tracking-wider">
                            <span class="font-black">Sertifikasi</span> <span class="font-medium ml-1">Keahlian</span>
                        </h2>
                    </div>
                    <p class="text-slate-600 leading-relaxed text-sm lg:text-base">
                        Bekerja sama dengan Balai Latihan Kerja (BLK) untuk memberikan sertifikat resmi bagi warga binaan yang lulus uji kompetensi.
                    </p>
                </div>

                <div class="lg:w-2/3 grid grid-cols-2 md:grid-cols-4 gap-8 grayscale opacity-40 self-center">
                    <div class="h-12 bg-slate-200 rounded"></div>
                    <div class="h-12 bg-slate-200 rounded"></div>
                    <div class="h-12 bg-slate-200 rounded"></div>
                    <div class="h-12 bg-slate-200 rounded"></div>
                </div>

            </div>
        </div>
    </section>

@endsection