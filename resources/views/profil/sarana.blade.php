@extends('layouts.app')

@section('content')

{{-- ================= HERO ================= --}}
<section class="relative h-[40vh] flex items-center bg-[#2D2B29]">
    <div class="container mx-auto px-6 lg:px-20">
        <span class="text-[#EBB843] text-xs font-black uppercase tracking-[0.5em] mb-4 block" data-aos="fade-right">
            Fasilitas Rutan
        </span>
        <h1 class="text-4xl md:text-6xl text-white font-black uppercase tracking-tighter leading-none" data-aos="fade-up">
            Sarana & <br><span class="text-white/20">Prasarana</span>
        </h1>
    </div>
</section>

{{-- ================= BREADCRUMB ================= --}}
<div class="bg-slate-50 border-b border-slate-200 py-4">
    <div class="container mx-auto px-6 lg:px-20 text-[10px] font-bold uppercase tracking-widest text-slate-400">
        <a href="{{ route('home') }}" class="hover:text-[#EBB843] transition-colors">Beranda</a> 
        <span class="mx-3">/</span>
        Profil 
        <span class="mx-3">/</span>
        <span class="text-[#EBB843]">Sarana & Prasarana</span>
    </div>
</div>

{{-- ================= INTRO ================= --}}
<section class="bg-white pt-20 pb-4 relative z-10">
    <div class="container mx-auto px-6 lg:px-20">
        <div class="max-w-3xl" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl text-[#2D2B29] leading-none uppercase tracking-wider mb-6">
                <span class="font-black">Dukungan</span> <span class="font-medium ml-1">Fasilitas Terbaik</span>
            </h2>
            <p class="text-slate-600 leading-relaxed font-medium">
                Rutan Kelas I Semarang terus berkomitmen melakukan pemeliharaan
                dan peningkatan sarana prasarana demi menjamin kenyamanan
                pelayanan publik serta keamanan bagi seluruh warga binaan.
            </p>
        </div>
    </div>
</section>

{{-- ================= SECTION KUNING (Fasilitas Utama) ================= --}}
<section class="relative py-12 overflow-hidden z-0">
    <div class="absolute top-0 left-0 h-full w-full lg:w-[90%] bg-[#EBB843] -z-10"></div>
    <div class="container mx-auto px-6 lg:px-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-16 transform -translate-y-4">
            @forelse($facilities->take(3) as $f)
            <div class="group flex flex-col" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div x-data="{ activeImage: 0, images: {{ $f->galleries->pluck('image')->prepend($f->image)->filter()->values() }} }" class="relative w-full aspect-[4/3] border border-white/60 overflow-hidden mb-6 bg-slate-200 shadow-none">
                    
                    <template x-for="(img, index) in images" :key="index">
                        <img x-show="activeImage === index" 
                             :src="'/storage/' + img" 
                             class="w-full h-full object-cover transition-opacity duration-500"
                             x-transition:enter="transition ease-out duration-500"
                             x-transition:enter-start="opacity-0"
                             x-transition:enter-end="opacity-100">
                    </template>

                    <template x-if="images.length > 1">
                        <div class="absolute inset-0 flex justify-between items-center px-4 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button @click="activeImage = activeImage === 0 ? images.length - 1 : activeImage - 1" class="text-white hover:scale-125 transition-transform text-2xl">
                                <i class="fa-solid fa-chevron-left"></i>
                            </button>
                            <button @click="activeImage = activeImage === images.length - 1 ? 0 : activeImage + 1" class="text-white hover:scale-125 transition-transform text-2xl">
                                <i class="fa-solid fa-chevron-right"></i>
                            </button>
                        </div>
                    </template>
                </div>

                <h3 class="text-lg font-bold text-white uppercase tracking-[0.1em] mb-4">{{ $f->title }}</h3>
                <p class="text-base font-normal text-white leading-snug">{{ $f->description }}</p>
            </div>
            @empty
                <p class="text-white font-bold italic">Data fasilitas belum tersedia.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- ================= SECTION COKELAT (Fasilitas Tambahan) ================= --}}
<section class="relative py-8 overflow-visible z-20 -mt-10">
    {{-- BACKGROUND COKELAT --}}
    <div class="absolute top-0 right-0 h-full w-full lg:w-[90%] bg-[#2D2B29] -z-10">
        {{-- LIST BORDER HORIZONTAL DI ATAS GRID --}}
        <div class="absolute top-0 left-0 w-full h-[1px] bg-white/10 border-t-4 border-t-white/20"></div>
    </div>
    
    <div class="container mx-auto px-6 lg:px-20 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-10 pt-16">
            @foreach($facilities->skip(3) as $f)
            <div class="group flex flex-col" data-aos="fade-up">
                {{-- Gambar --}}
                <div class="relative w-full aspect-video border border-white/10 overflow-hidden bg-slate-800 shadow-none">
                    @if($f->image)
                        <img src="{{ asset('storage/' . $f->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-600 font-bold text-[10px]">NO IMAGE</div>
                    @endif
                </div>

                {{-- Kotak Teks --}}
                <div class="p-8 lg:pr-40 h-[160px] flex flex-col justify-center relative overflow-hidden border border-white/10 border-l-4 border-l-white/20 border-t-0 text-left">
                    <h3 class="text-sm font-black text-white uppercase tracking-[0.2em] mb-2">{{ $f->title }}</h3>
                    <p class="text-[11px] font-medium text-white/40 leading-relaxed uppercase tracking-wider line-clamp-3">
                        {{ $f->description }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= FOOTER INFO ================= --}}
<section class="bg-white py-24 relative z-10">
    <div class="container mx-auto px-6 text-center max-w-4xl">
        <h2 class="text-[#2D2B29] text-2xl md:text-3xl font-black uppercase tracking-wider mb-6" data-aos="fade-up">
            Informasi <span class="text-[#EBB843]">Transparan</span>
        </h2>
        
        <p class="text-slate-600 text-sm md:text-base leading-relaxed mb-10 px-4 lg:px-20 font-medium" data-aos="fade-up" data-aos-delay="100">
            Akses data sarana prasarana kami secara terbuka. Anda dapat melihat rincian inventaris terbaru melalui dokumen resmi kami di bawah ini.
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-4" data-aos="zoom-in" data-aos-delay="200">
            <a href="{{ route('inventaris.download') }}" target="_blank" class="bg-[#2D2B29] text-white px-10 py-4 text-[11px] font-black uppercase tracking-[0.2em] hover:bg-[#EBB843] hover:text-[#2D2B29] transition-all duration-300 shadow-none">
                <i class="fa-solid fa-file-pdf mr-2 text-red-500"></i> Lihat Inventaris
            </a>

            <a href="{{ route('kontak') }}" class="bg-[#EBB843] text-[#2D2B29] px-10 py-4 text-[11px] font-black uppercase tracking-[0.2em] hover:bg-[#2D2B29] hover:text-white transition-all duration-300 border-none shadow-none">
                Kontak Administrasi
            </a>
        </div>
    </div>
</section>

@endsection