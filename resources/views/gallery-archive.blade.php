@extends('layouts.app')

@section('content')
{{-- 1. PANGGIL NAVBAR DI SINI (Wajib untuk setiap halaman selain welcome) --}}
@include('partials.navbar')

<style>
    /* Hero Text Styles */
    .hero-title { letter-spacing: -0.05em; line-height: 0.9; }
    .hero-subtitle { letter-spacing: 0.3em; }
    
    /* Pagination Styling */
    .archive-pagination nav svg { width: 1.5rem; }
    .archive-pagination nav p { display: none; }
    .archive-pagination a, .archive-pagination span {
        border: 1px solid #2D2B29 !important;
        background: transparent !important;
        color: #2D2B29 !important;
        font-weight: 700 !important;
        font-size: 10px !important;
        padding: 8px 16px !important;
        margin: 0 3px !important;
        transition: 0.3s;
    }
    .archive-pagination span[aria-current="page"] {
        background: #2D2B29 !important;
        color: white !important;
    }
    .archive-pagination a:hover {
        background: #EBB843 !important;
        border-color: #EBB843 !important;
        color: white !important;
    }

    @keyframes fadeInBlur {
        from { opacity: 0; filter: blur(10px); transform: translateY(20px); }
        to { opacity: 1; filter: blur(0); transform: translateY(0); }
    }
    .animate-hero { animation: fadeInBlur 1s ease-out forwards; }
</style>

{{-- 2. SUB-NAVIGASI (FILTER) --}}
{{-- Note: sticky top disesuaikan agar pas di bawah navbar utama --}}
<nav class="bg-white py-6 sticky top-[72px] z-40 border-b border-gray-100 shadow-sm">
    <div class="container mx-auto px-6 lg:px-24 flex flex-col md:flex-row justify-between items-center gap-4">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-[#2D2B29] transition-colors">Beranda</a>
            <span>/</span>
            <span class="text-[#2D2B29]">Arsip Multimedia</span>
        </div>
        
        {{-- Tab Switcher --}}
        <div class="flex bg-[#2D2B29]/5 p-1 rounded-sm">
            <a href="?type=foto" class="px-8 py-2.5 text-[10px] font-bold uppercase tracking-widest transition-all duration-300 {{ $type == 'foto' ? 'bg-[#2D2B29] text-white shadow-lg' : 'text-[#2D2B29]/60 hover:text-[#2D2B29]' }}">Koleksi Foto</a>
            <a href="?type=video" class="px-8 py-2.5 text-[10px] font-bold uppercase tracking-widest transition-all duration-300 {{ $type == 'video' ? 'bg-[#2D2B29] text-white shadow-lg' : 'text-[#2D2B29]/60 hover:text-[#2D2B29]' }}">Koleksi Video</a>
        </div>
    </div>
</nav>

{{-- 3. HERO BANNER --}}
<div class="relative w-full h-[350px] md:h-[500px] bg-[#2D2B29] overflow-hidden flex items-center">
    {{-- Background Image --}}
    <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&q=80" 
         class="absolute inset-0 w-full h-full object-cover opacity-20 grayscale scale-110 transition-transform duration-[10s] hover:scale-100">
    
    <div class="container mx-auto px-6 lg:px-24 relative z-10">
        <div class="max-w-4xl border-l-[6px] border-[#EBB843] pl-8 md:pl-12 py-4 animate-hero">
            <span class="hero-subtitle text-[#EBB843] text-[10px] md:text-[12px] font-black uppercase block mb-6">
                Dokumentasi & Memori Digital
            </span>
            
            <h1 class="hero-title text-white text-5xl md:text-8xl font-[900] uppercase italic">
                Arsip <span class="font-light text-white/40 block md:inline mt-2 md:mt-0 tracking-tighter not-italic">Multimedia</span>
            </h1>
            
            <p class="text-white/50 text-xs md:text-sm font-light mt-10 tracking-[0.2em] max-w-lg leading-relaxed uppercase border-t border-white/10 pt-6">
                Menjelajahi dokumentasi visual resmi satuan kerja dalam format arsip yang terorganisir secara sistematis.
            </p>
        </div>
    </div>
</div>

{{-- 4. MAIN CONTENT GRID --}}
<main class="py-24 container mx-auto px-6 lg:px-24">
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6 animate-fade-in">
        @foreach($items as $item)
            @if($type == 'foto')
                {{-- Foto Item --}}
                <div class="group relative aspect-square bg-slate-200 overflow-hidden cursor-pointer shadow-sm hover:shadow-2xl transition-all duration-500 rounded-sm"
                     onclick="openZoom('{{ asset('storage/' . $item->path) }}', '{{ $item->caption }}', '{{ $item->created_at->format('d F Y') }}')">
                    
                    <img src="{{ asset('storage/' . $item->path) }}" 
                         alt="{{ $item->caption }}"
                         class="w-full h-full object-cover grayscale-[40%] group-hover:grayscale-0 group-hover:scale-110 transition-all duration-700 ease-in-out">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-[#2D2B29] via-[#2D2B29]/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-5">
                        <span class="text-[#EBB843] text-[8px] font-black uppercase tracking-[0.3em] mb-2 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            {{ $item->created_at->format('d M Y') }}
                        </span>
                        <p class="text-white text-[10px] font-medium uppercase tracking-wider leading-snug line-clamp-2 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-700 delay-75">
                            {{ $item->caption }}
                        </p>
                    </div>
                </div>
            @else
                {{-- Video Item --}}
                @php
                    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $item->path, $match);
                    $videoId = $match[1] ?? null;
                @endphp
                <div class="flex flex-col gap-4 group">
                    <div class="aspect-video bg-[#2D2B29] overflow-hidden relative shadow-lg ring-1 ring-white/5 group-hover:ring-[#EBB843]/50 transition-all duration-500">
                        @if($videoId)
                            <iframe class="w-full h-full opacity-90 group-hover:opacity-100 transition-opacity" 
                                    src="https://www.youtube.com/embed/{{ $videoId }}?rel=0&modestbranding=1" 
                                    frameborder="0" allowfullscreen></iframe>
                        @endif
                    </div>
                    <div class="border-l-2 border-slate-200 group-hover:border-[#EBB843] pl-4 transition-all duration-500">
                        <span class="text-[#EBB843] text-[8px] font-bold uppercase tracking-widest block mb-1 opacity-0 group-hover:opacity-100 transition-all transform -translate-x-2 group-hover:translate-x-0">Dokumentasi Video</span>
                        <p class="text-[#2D2B29] text-[10px] font-bold uppercase tracking-widest line-clamp-1 italic">{{ $item->caption }}</p>
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-24 flex justify-center archive-pagination">
        {{ $items->appends(['type' => $type])->links() }}
    </div>
</main>

{{-- Pastikan script openZoom tersedia di sini atau di layouts/app --}}
@endsection