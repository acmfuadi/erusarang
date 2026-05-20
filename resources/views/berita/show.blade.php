@extends('layouts.app')

@section('content')
    {{-- PROGRESS BAR (Optional Tech Detail) --}}
    <div class="fixed top-0 left-0 w-full h-1 z-[150] bg-slate-100">
        <div id="scrollBar" class="h-full bg-[#EBB843] w-0 transition-all duration-150"></div>
    </div>

    <article class="pt-16 pb-24 bg-white font-roboto">
        <div class="container mx-auto px-6 lg:px-20">
            
            {{-- 1. HEADER: Judul & Meta --}}
            <div class="max-w-4xl mx-auto mb-12">
                <a href="{{ route('berita.index') }}" class="text-[10px] font-black uppercase tracking-[0.3em] text-[#EBB843] hover:text-[#2D2B29] transition-colors flex items-center gap-3 mb-8">
                    <i class="fa-solid fa-arrow-left-long"></i> Kembali ke Arsip
                </a>
                
                <h1 class="text-3xl md:text-5xl font-black text-[#2D2B29] leading-[1.1] uppercase tracking-tighter mb-8">
                    {{ $item->title }}
                </h1>

                <div class="flex flex-wrap items-center gap-6 py-6 border-y border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-[#2D2B29] flex items-center justify-center text-[10px] text-white font-bold italic">
                            R
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Admin Rutan</span>
                    </div>
                    <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                        <i class="fa-regular fa-calendar text-[#EBB843]"></i>
                        {{ $item->created_at->format('d F Y') }}
                    </div>
                    <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                        <i class="fa-regular fa-clock text-[#EBB843]"></i>
                        {{ $item->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>

            {{-- 2. FEATURED IMAGE --}}
            <div class="max-w-5xl mx-auto mb-16 relative">
                <div class="aspect-[21/9] overflow-hidden bg-slate-100 border border-slate-200 shadow-2xl">
                    <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-full object-cover" alt="{{ $item->title }}">
                </div>
                {{-- Caption --}}
                <p class="mt-4 text-[10px] text-slate-400 italic text-center uppercase tracking-widest">
                    Dokumentasi: Hubungan Masyarakat Rutan Kelas I Semarang
                </p>
            </div>

            {{-- 3. CONTENT AREA --}}
            <div class="max-w-3xl mx-auto">
                <div class="prose prose-slate prose-lg max-w-none 
                            prose-headings:uppercase prose-headings:font-black prose-headings:tracking-tighter prose-headings:text-[#2D2B29]
                            prose-p:text-slate-600 prose-p:leading-relaxed 
                            prose-strong:text-[#2D2B29] prose-strong:font-bold
                            prose-img:rounded-none prose-img:border prose-img:border-slate-100 shadow-sm">
                    
                    {!! $item->content !!}

                </div>

                {{-- TAGS / SHARE --}}
                <div class="mt-20 pt-10 border-t border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-8">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-black uppercase text-slate-300 mr-2 tracking-widest">Bagikan:</span>
                        <a href="#" class="w-10 h-10 flex items-center justify-center border border-slate-100 text-slate-400 hover:bg-[#EBB843] hover:text-[#2D2B29] hover:border-[#EBB843] transition-all">
                            <i class="fa-brands fa-facebook-f text-sm"></i>
                        </a>
                        <a href="#" class="w-10 h-10 flex items-center justify-center border border-slate-100 text-slate-400 hover:bg-[#EBB843] hover:text-[#2D2B29] hover:border-[#EBB843] transition-all">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </article>

    {{-- 4. BERITA LAINNYA --}}
    <section class="py-24 bg-slate-50 border-t border-slate-100">
        <div class="container mx-auto px-6 lg:px-20">
            <h4 class="text-xl font-black text-[#2D2B29] uppercase tracking-tighter mb-12 italic underline decoration-[#EBB843] decoration-4 underline-offset-8">
                Berita Terkait Lainnya
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                @foreach($other_news as $other)
                    <a href="{{ route('berita.show', $other->slug) }}" class="group block">
                        <div class="aspect-video overflow-hidden bg-white mb-4 border border-slate-200">
                            <img src="{{ asset('storage/' . $other->image) }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-105">
                        </div>
                        <h5 class="text-sm font-bold text-[#2D2B29] uppercase leading-tight group-hover:text-[#EBB843] transition-colors">
                            {{ $other->title }}
                        </h5>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <script>
        // Scroll Indicator Logic
        window.onscroll = function() {
            let winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            let height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            let scrolled = (winScroll / height) * 100;
            document.getElementById("scrollBar").style.width = scrolled + "%";
        };
    </script>
@endsection