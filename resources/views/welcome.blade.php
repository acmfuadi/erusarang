@extends('layouts.app')

@section('content')

{{-- 1. STYLES KHUSUS BERANDA --}}
<style>
    /* Animasi Running Text */
    @keyframes marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .animate-marquee {
        display: inline-flex;
        animation: marquee 40s linear infinite;
        min-width: 200%;
    }
    .animate-marquee:hover { animation-play-state: paused; }
    
    /* Memastikan iframe responsif */
    .aspect-video iframe { width: 100%; height: 100%; }

    /* CSS Segitiga (Panah) agar pasti muncul */
    .arrow-cut {
        width: 0; 
        height: 0; 
        border-top: 35px solid transparent;
        border-bottom: 35px solid transparent;
        border-right: 30px solid white; /* Memotong ke arah dalam */
    }
</style>

{{-- 2. RUNNING TEXT --}}
<header class="w-full z-[100]">
    <div class="bg-[#2D2B29] text-white py-2.5 overflow-hidden">
        <div class="container mx-auto px-6 flex items-center">
            <div class="flex items-center shrink-0 mr-8">
                <span class="text-[11px] font-light uppercase tracking-[0.3em] text-[#EBB843]">Pemberitahuan</span>
                <span class="mx-4 text-white/20 font-light">|</span>
            </div>

            <div class="relative flex overflow-x-hidden">
                <div class="animate-marquee whitespace-nowrap flex items-center gap-12">
                    <span class="text-[13px] font-normal tracking-wide text-white/90">
                        {{ $announcement->content ?? 'Selamat datang di portal resmi Rutan Kelas I Semarang — Zona Integritas menuju Wilayah Bebas dari Korupsi (WBK)' }}
                    </span>
                    <span class="text-[#EBB843] opacity-40">•</span>
                    <span class="text-[13px] font-normal tracking-wide text-white/90">
                        Layanan kunjungan tatap muka terbatas tersedia sesuai dengan jadwal yang telah ditentukan.
                    </span>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- 3. NAVBAR --}}
@include('partials.navbar')

{{-- 4. MAIN CONTENT --}}
<main>
    {{-- Section Slider --}}
<section class="relative h-[400px] md:h-[600px] bg-[#2D2B29] overflow-hidden shadow-sm font-roboto" 
    x-data="{ 
        active: 0, 
        total: {{ count($sliders ?? []) }},
        autoplay() {
            setInterval(() => {
                this.active = (this.active === this.total - 1) ? 0 : this.active + 1;
            }, 7000); // Slide bergeser otomatis setiap 7 detik
        }
    }" 
    x-init="autoplay()">
    
    @foreach($sliders as $index => $slider)
    <div class="absolute inset-0 w-full h-full" 
         x-show="active === {{ $index }}" 
         x-transition:enter="transition ease-out duration-1000" 
         x-transition:enter-start="opacity-0 scale-105" 
         x-transition:enter-end="opacity-100 scale-100" 
         x-transition:leave="transition ease-in duration-500" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0">

         {{-- Background Image & Overlay --}}
         <div class="absolute inset-0">
            <img src="{{ asset('storage/' . $slider->image) }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/50"></div> 
        </div>

        <div class="container mx-auto h-full px-6 md:px-20 flex items-center relative z-10">
            <div class="w-full">
                {{-- 1. Judul Atas (Label): Tetap Uppercase untuk estetika badge --}}
                @if($slider->title)
                <div class="mb-4">
                    <span class="bg-[#EBB843] text-[#2D2B29] px-3 py-1 font-black text-[10px] md:text-xs uppercase tracking-[0.2em] inline-block shadow-lg leading-none">
                        {{ $slider->title }}
                    </span>
                </div>
                @endif

                {{-- 2. Subtitle (Judul Utama): Mengikuti input Admin (Uppercase/Lowercase) --}}
                @if($slider->subtitle)
                <h2 class="text-white font-[900] tracking-[0.015em] mb-6 {{ $slider->subtitle_font_size ?? 'text-4xl md:text-6xl' }} leading-[1.1] max-w-4xl drop-shadow-md">
                    @php
                        $subLines = explode("\n", str_replace("\r", "", $slider->subtitle));
                        $subLines = array_slice($subLines, 0, 3); 
                    @endphp
                    @foreach($subLines as $subLine)
                        <span class="block">{{ trim($subLine) }}</span>
                    @endforeach
                </h2>
                @endif

                {{-- 3. Keterangan: Mengikuti input Admin (Uppercase/Lowercase) --}}
                @if($slider->description)
                <div class="mb-10 block">
                    <div class="text-white/70 font-light leading-relaxed {{ $slider->desc_font_size ?? 'text-sm md:text-lg' }} max-w-xl border-l-2 border-[#EBB843]/40 pl-5">
                        {{ $slider->description }}
                    </div>
                </div>
                @endif

                {{-- Tombol Aksi --}}
                <a href="{{ $slider->link ?? '#' }}" class="inline-flex items-center gap-4 bg-white px-8 py-3 text-[#2D2B29] text-[11px] font-black uppercase tracking-[0.2em] hover:bg-[#EBB843] hover:text-white transition-all duration-500 group">
                    Selengkapnya
                    <i class="fa-solid fa-arrow-right-long group-hover:translate-x-2 transition-transform"></i>
                </a>
            </div>
        </div>
    </div>
    @endforeach

    {{-- Slider Navigation (Panah) --}}
    <div class="absolute inset-y-0 left-0 flex items-center z-30">
        <button @click="active = (active === 0 ? total - 1 : active - 1)" 
                class="w-12 h-12 flex items-center justify-center border-y border-r border-white/10 bg-black/10 hover:bg-black/30 text-white/40 hover:text-white transition-all">
            <i class="fa-solid fa-chevron-left text-xs"></i>
        </button>
    </div>
    <div class="absolute inset-y-0 right-0 flex items-center z-30">
        <button @click="active = (active === total - 1 ? 0 : active + 1)" 
                class="w-12 h-12 flex items-center justify-center border-y border-l border-white/10 bg-black/10 hover:bg-black/30 text-white/40 hover:text-white transition-all">
            <i class="fa-solid fa-chevron-right text-xs"></i>
        </button>
    </div>

    {{-- Indikator Bawah (Garis) --}}
    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 z-30 flex gap-3">
        @foreach($sliders as $index => $slider)
        <button @click="active = {{ $index }}" 
                class="h-[2px] transition-all duration-700"
                :class="active === {{ $index }} ? 'w-12 bg-[#EBB843]' : 'w-4 bg-white/20 hover:bg-white/40'"></button>
        @endforeach
    </div>
</section>

    {{-- Section Papan Kontrol - py-24 Standard & Sharp Button --}}
<section class="relative py-24 font-roboto overflow-hidden bg-[#FBFBFB]">
    
    {{-- BACKGROUND IMAGE (Natural Grayscale) --}}
    <div class="absolute bottom-0 left-0 right-0 z-0 h-1/2 bg-[#D1D5DB] border-t border-slate-300">
        <img src="{{ asset('assets/img/bg/bg-rutan-semarang.jpg') }}" 
             class="w-full h-full object-cover saturate-0 contrast-125 brightness-90 opacity-60" 
             alt="Background Rutan Semarang">
        <div class="absolute inset-0 bg-slate-900/5"></div>
    </div>

    <div class="container mx-auto px-6 md:px-10 lg:px-20 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-start">
            
            {{-- SISI KIRI: JUDUL & DESKRIPSI --}}
            <div class="lg:col-span-5 flex flex-col z-30 pt-4 md:pt-8">
                <div class="mb-8 uppercase tracking-wider">
                    <h2 class="text-3xl md:text-4xl text-[#2D2B29] leading-none mb-2">
                        <span class="font-black">PAPAN</span> 
                        <span class="font-medium ml-1">KONTROL</span>
                    </h2>
                    <h2 class="text-3xl md:text-4xl text-[#2D2B29] leading-none mb-8">
                        <span class="font-black">JUMBLAH</span> 
                        <span class="font-medium ml-1">PENGHUNI</span>
                    </h2>

                    <div class="max-w-sm border-l-4 border-[#EBB843] pl-6 py-1">
                        <p class="text-base font-medium text-slate-500 normal-case tracking-normal leading-relaxed italic">
                            Dashboard monitoring real-time data hunian, kapasitas, dan personel pengamanan untuk transparansi operasional Rutan.
                        </p>
                    </div>
                </div>

                <div class="mt-4">
                    {{-- TOMBOL: Diarahkan ke route baru & Buka di tab baru --}}
                    <a href="{{ route('control-panel.detail') }}" 
                       target="_blank"
                       class="inline-flex items-center group bg-[#2D2B29] text-white px-8 py-4 rounded-none font-black uppercase text-[11px] tracking-[0.3em] shadow-xl hover:bg-[#EBB843] hover:text-[#2D2B29] transition-all duration-300">
                        View Details
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-4 transform group-hover:translate-x-2 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- SISI KANAN: GRID ASIMETRIS --}}
            <div class="lg:col-span-7 flex flex-wrap md:flex-nowrap gap-0 items-center justify-center lg:justify-end pr-4">
                <div class="flex flex-col gap-0 z-10 shrink-0">
                    <div class="bg-[#EBB843] p-10 flex flex-col relative overflow-hidden border border-white/40" style="width: 340px; height: 300px;">
                        <div class="absolute -right-4 -bottom-4 opacity-10 text-white pointer-events-none">
                            <i class="fa-solid fa-handcuffs text-[180px]"></i>
                        </div>
                        <div class="flex flex-col z-10">
                            <span class="text-6xl font-black text-white tracking-normal leading-none">{{ $occupancy->tahanan ?? 14 }}</span>
                            <h4 class="text-lg font-bold text-white uppercase tracking-[0.2em] mt-2">Tahanan</h4>
                        </div>
                        <div class="mt-auto z-10 pr-16">
                            <p class="text-base font-normal text-white leading-snug">Jumlah tahanan aktif yang masih dalam proses peradilan.</p>
                        </div>
                    </div>
                    <div class="bg-white p-10 flex flex-col relative overflow-hidden border border-slate-100" style="width: 340px; height: 300px;">
                        <div class="absolute -right-4 -bottom-4 opacity-5 text-[#2D2B29] pointer-events-none">
                            <i class="fa-solid fa-user-shield text-[180px]"></i>
                        </div>
                        <div class="flex flex-col z-10">
                            <span class="text-6xl font-black text-[#2D2B29] tracking-normal leading-none">{{ $occupancy->narapidana ?? 96 }}</span>
                            <h4 class="text-lg font-bold text-[#2D2B29] uppercase tracking-[0.2em] mt-2">Narapidana</h4>
                        </div>
                        <div class="mt-auto z-10 pr-16">
                            <div class="w-12 h-1 bg-[#EBB843] mb-4"></div>
                            <p class="text-base font-normal text-slate-600 leading-snug">Data warga binaan yang telah mendapatkan putusan hukum tetap.</p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-0 -ml-12 z-20 shrink-0"> 
                    <div class="bg-[#2D2B29] p-8 flex flex-col relative overflow-hidden border border-white/10 border-l-4 border-l-[#EBB843]/40" style="width: 310px; height: 270px;">
                        <div class="absolute -right-4 -bottom-4 opacity-5 text-white pointer-events-none">
                            <i class="fa-solid fa-building-shield text-[150px]"></i>
                        </div>
                        <div class="flex flex-col z-10">
                            <span class="text-5xl font-black text-[#EBB843] tracking-normal leading-none">{{ $occupancy->kapasitas ?? 630 }}</span>
                            <h4 class="text-base font-bold text-white uppercase tracking-[0.2em] mt-2">Kapasitas</h4>
                        </div>
                        <div class="mt-auto z-10"><p class="text-base font-normal text-white/60 leading-snug">Total daya tampung standar hunian rutan.</p></div>
                    </div>
                    <div class="bg-[#2D2B29] p-8 flex flex-col relative overflow-hidden border border-white/10 border-l-4 border-l-white/20 border-t-0" style="width: 310px; height: 270px;">
                        <div class="absolute -right-4 -bottom-4 opacity-5 text-white pointer-events-none">
                            <i class="fa-solid fa-users text-[150px]"></i>
                        </div>
                        <div class="flex flex-col z-10">
                            <span class="text-5xl font-black text-white tracking-normal leading-none">{{ $occupancy->isi ?? 110 }}</span>
                            <h4 class="text-base font-bold text-white uppercase tracking-[0.2em] mt-2">Isi Hunian</h4>
                        </div>
                        <div class="mt-auto z-10">
                            @php $total = $occupancy->isi ?? 110; $kapasitas = $occupancy->kapasitas ?? 630; $persen = $kapasitas > 0 ? round(($total / $kapasitas) * 100) : 0; @endphp
                            <div class="w-full bg-white/5 h-1 mb-2 overflow-hidden rounded-full"><div class="bg-[#EBB843] h-full" style="width: {{ min($persen, 100) }}%"></div></div>
                            <p class="text-[11px] font-black text-[#EBB843] uppercase italic tracking-widest">Okupansi {{ $persen }}%</p>
                        </div>
                    </div>
                </div> 
            </div> 
        </div>
    </div>
</section>

{{-- ======================================================================
     SECTION: KABAR RUTAN - FINAL PROFESSIONAL UI (SMOOTH & STABLE)
     ====================================================================== --}}
<section class="py-24 bg-[#F8F9FA] overflow-hidden" x-data="{ active: 0 }">

    {{-- 1. HEADER SECTION (ADOPTED STYLE) --}}
    <div class="container mx-auto px-6 md:px-10 lg:px-20 mb-16 flex flex-col md:flex-row md:items-end justify-between gap-8">
        <div>
            <h2 class="text-3xl md:text-4xl uppercase tracking-wide text-[#2D2B29]">
                <span class="font-bold">Kabar</span>
                <span class="font-normal ml-1">Rutan</span>
            </h2>
            <p class="text-sm text-gray-500 mt-3">
                Informasi dan publikasi terkini
            </p>
        </div>

        {{-- UPDATE: news.index ke berita.index --}}
        <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-3 bg-[#2D2B29] text-white px-8 py-3 text-[11px] font-bold uppercase tracking-widest hover:bg-[#EBB843] hover:text-[#2D2B29] transition duration-500">
            Semua Berita
            <i class="fa-solid fa-arrow-right-long text-xs"></i>
        </a>
    </div>

    {{-- 2. MAIN GRID CONTAINER --}}
    <div class="container mx-auto px-6 md:px-10 lg:px-20 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

        {{-- SISI KIRI: LIST BERITA --}}
        <div class="lg:col-span-6 flex flex-col gap-0 relative z-20">
            @forelse($news->take(3) as $index => $item)
                <div class="relative cursor-pointer group h-[130px]" 
                     @click="active = {{ $index }}" 
                     @mouseenter="active = {{ $index }}">
                    
                    <div class="absolute inset-y-0 left-[-100vw] transition-all duration-700 ease-in-out z-0 border border-white/10 border-l-4 border-r-4"
                         :class="active === {{ $index }} 
                            ? 'bg-[#EBB843] border-l-white border-r-white/40 z-20 right-[-40px]' 
                            : 'bg-[#2D2B29] border-l-white/20 border-r-white/10 {{ !$loop->first ? 'border-t-0' : '' }} z-10 right-[-20px]'">
                    </div>
                    
                    <div class="relative h-full flex items-center pl-4 transition-all duration-500 z-30"
                         :class="active === {{ $index }} ? 'translate-x-3' : ''">
                        
                        <div class="flex items-baseline gap-8 w-full mr-6">
                            <span class="text-[11px] font-semibold uppercase tracking-wider whitespace-nowrap min-w-[90px]" 
                                  :class="active === {{ $index }} ? 'text-[#2D2B29]/70' : 'text-white/70'">
                                {{ $item->created_at->format('d M Y') }}
                            </span>

                            <h4 class="text-sm md:text-base leading-relaxed tracking-wide transition-all duration-500 line-clamp-2 flex-1" 
                                :class="active === {{ $index }} 
                                    ? 'text-[#2D2B29] font-bold' 
                                    : 'text-white/60 font-normal group-hover:text-white'">
                                {{ $item->title }}
                            </h4>
                        </div>
                    </div>

                    <div x-show="active === {{ $index }}" 
                         x-transition:enter="transition ease-out duration-500"
                         x-transition:enter-start="opacity-0 scale-90"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute top-1/2 -translate-y-1/2 z-40 right-[-25px] text-2xl text-[#2D2B29]/20">
                        <i class="fa-solid fa-caret-left"></i>
                    </div>
                </div>
            @empty
                <div class="h-[130px] bg-[#2D2B29] flex items-center justify-center text-white/40 text-xs">Tidak ada berita</div>
            @endforelse
        </div>


        {{-- SISI KANAN: BINGKAI PORTAL --}}
        <div class="lg:col-span-6 relative z-10 flex justify-center lg:justify-end py-6">
            <div class="relative w-full max-w-[440px]">
                
                <div class="absolute inset-y-0 -left-6 -right-6 flex items-center justify-between pointer-events-none z-50">
                    <button @click="active = (active === 0 ? {{ $news->take(3)->count() - 1 }} : active - 1)" 
                            class="h-11 w-11 bg-[#2D2B29] text-white flex items-center justify-center hover:bg-[#EBB843] hover:text-[#2D2B29] transition-all duration-300 pointer-events-auto border-b-2 border-[#EBB843] shadow-sm">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <button @click="active = (active === {{ $news->take(3)->count() - 1 }} ? 0 : active + 1)" 
                            class="h-11 w-11 bg-[#2D2B29] text-white flex items-center justify-center hover:bg-[#EBB843] hover:text-[#2D2B29] transition-all duration-300 pointer-events-auto border-b-2 border-[#EBB843] shadow-sm">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
                </div>

                <div class="bg-white border border-gray-200 shadow-sm flex flex-col overflow-hidden w-full h-[450px] relative z-40">
                    
                    <div class="relative h-[230px] overflow-hidden bg-gray-100">
                        @foreach($news->take(3) as $index => $item)
                            <img x-show="active === {{ $index }}" 
                                 x-transition:enter="transition opacity duration-1000 ease-in-out" 
                                 x-transition:leave="transition opacity duration-500 ease-in-out"
                                 src="{{ asset('storage/' . $item->image) }}" 
                                 class="absolute inset-0 w-full h-full object-cover">
                        @endforeach
                    </div>

                    <div class="p-8 flex flex-col flex-1 bg-white">
                        @foreach($news->take(3) as $index => $item)
                            <div x-show="active === {{ $index }}" 
                                 x-transition:enter="transition all duration-700 ease-out"
                                 x-transition:enter-start="opacity-0 translate-y-2"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 class="flex flex-col h-full">
                                
                                <span class="text-[10px] text-gray-400 font-semibold uppercase tracking-widest block mb-2">
                                    {{ $item->created_at->format('d M Y') }}
                                </span>
                                
                                <h3 class="text-lg font-bold text-[#2D2B29] leading-snug mb-3 tracking-wide line-clamp-2">
                                    {{ $item->title }}
                                </h3>
                                
                                <p class="text-sm text-gray-500 font-normal leading-relaxed line-clamp-2 opacity-90">
                                    {{ Str::limit(strip_tags($item->content), 110) }}
                                </p>

                                <div class="mt-auto pt-6 flex justify-between items-center">
                                    <div class="flex gap-2">
                                        @foreach($news->take(3) as $i => $dot)
                                            <button @click="active = {{ $i }}"
                                                    class="h-[3px] rounded-full transition-all duration-500" 
                                                    :class="active === {{ $i }} ? 'w-8 bg-[#EBB843]' : 'w-3 bg-gray-200'"></button>
                                        @endforeach
                                    </div>
                                    
                                    {{-- UPDATE: news.show ke berita.show --}}
                                    <a href="{{ route('berita.show', $item->slug) }}" class="group flex items-center gap-2 text-[10px] font-black text-[#2D2B29] uppercase tracking-widest hover:text-[#EBB843] transition-colors duration-300">
                                        Baca Berita <i class="fa-solid fa-arrow-right-long text-[#EBB843] group-hover:translate-x-1 transition-transform"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

    {{-- Section Galeri --}}
    <section class="py-24 bg-[#EBB843] font-roboto relative overflow-hidden">
        <div class="container mx-auto px-6 lg:px-24">
            <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-8">
                <div class="max-w-xl">
                    <h2 class="text-3xl md:text-4xl text-[#2D2B29] leading-none uppercase tracking-wider"><span class="font-black">Galeri</span> <span class="font-medium ml-1">Multimedia</span></h2>
                </div>
                <div class="flex bg-[#2D2B29]/10 p-1">
                    <button onclick="switchTab('foto')" id="btn-foto" class="px-8 py-2.5 text-[10px] font-bold uppercase tracking-widest bg-[#2D2B29] text-white">Foto</button>
                    <button onclick="switchTab('video')" id="btn-video" class="px-8 py-2.5 text-[10px] font-bold uppercase tracking-widest text-[#2D2B29]">Video</button>
                </div>
            </div>

            <div id="content-foto" class="tab-content animate-fade-in">
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    @foreach($photos->take(5) as $index => $photo)
                        <div class="group relative aspect-square bg-black overflow-hidden cursor-pointer shadow-sm" onclick="openZoom('{{ asset('storage/' . $photo->path) }}', '{{ $photo->caption }}', '{{ $photo->created_at->format('d F Y') }}')">
                            <img src="{{ asset('storage/' . $photo->path) }}" class="w-full h-full object-cover group-hover:opacity-60 transition-all">
                            <div class="absolute inset-0 flex flex-col justify-end p-4 opacity-0 group-hover:opacity-100 transition-all"><p class="text-white text-[10px] font-medium uppercase tracking-wide leading-tight">{{ $photo->caption }}</p></div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div id="content-video" class="tab-content hidden animate-fade-in">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($videos->take(3) as $video)
                        <div class="aspect-video bg-black shadow-lg">
                            <iframe class="w-full h-full" src="{{ $video->path }}" frameborder="0" allowfullscreen></iframe>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</main>

{{-- 5. MODAL ZOOM --}}
<div id="zoomModal" class="fixed inset-0 z-[999] bg-black/90 backdrop-blur-sm hidden flex-col items-center justify-center p-6" onclick="closeZoom()">
    <button class="absolute top-8 right-8 text-white/40 hover:text-white transition-colors duration-300"><i class="fa-solid fa-xmark text-3xl"></i></button>
    <div class="max-w-5xl w-full flex flex-col items-center space-y-6" onclick="event.stopPropagation()">
        <img id="zoomImg" src="" class="max-w-full max-h-[70vh] object-contain shadow-2xl border border-white/5">
        <div class="text-center">
            <span id="zoomDate" class="text-[#EBB843] text-[10px] font-bold uppercase tracking-[0.4em] block mb-2"></span>
            <h3 id="zoomCaption" class="text-white text-xs md:text-sm font-light uppercase tracking-[0.2em] max-w-3xl px-6 leading-relaxed"></h3>
        </div>
    </div>
</div>

{{-- 6. SCRIPTS --}}
@push('scripts')
<script>
    function switchTab(type) {
        const f = document.getElementById('content-foto'), v = document.getElementById('content-video');
        const bf = document.getElementById('btn-foto'), bv = document.getElementById('btn-video');
        if(type === 'foto') {
            f.classList.remove('hidden'); v.classList.add('hidden');
            bf.className = "px-8 py-2.5 text-[10px] font-bold uppercase tracking-widest bg-[#2D2B29] text-white";
            bv.className = "px-8 py-2.5 text-[10px] font-bold uppercase tracking-widest text-[#2D2B29]";
        } else {
            f.classList.add('hidden'); v.classList.remove('hidden');
            bv.className = "px-8 py-2.5 text-[10px] font-bold uppercase tracking-widest bg-[#2D2B29] text-white";
            bf.className = "px-8 py-2.5 text-[10px] font-bold uppercase tracking-widest text-[#2D2B29]";
        }
    }

    function openZoom(src, caption, date) {
        const modal = document.getElementById('zoomModal');
        document.getElementById('zoomImg').src = src;
        document.getElementById('zoomCaption').innerText = caption;
        document.getElementById('zoomDate').innerText = date;
        modal.classList.remove('hidden'); modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeZoom() {
        document.getElementById('zoomModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
</script>
@endpush

@endsection