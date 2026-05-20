@extends('layouts.app')

@section('content')
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 lg:px-20">
            <h2 class="text-4xl font-black text-[#2D2B29] uppercase tracking-tighter mb-12">
                Arsip <span class="text-[#EBB843]">Berita_</span>
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($all_news as $item)
                <article class="group">
                    {{-- UPDATE: news.show menjadi berita.show --}}
                    <a href="{{ route('berita.show', $item->slug) }}" class="block overflow-hidden bg-slate-100 aspect-video mb-6 relative">
                        <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700">
                        <div class="absolute bottom-0 left-0 bg-[#EBB843] text-[#2D2B29] text-[9px] font-black px-3 py-1 uppercase italic">
                            {{ $item->created_at->format('d M Y') }}
                        </div>
                    </a>
                    <h3 class="text-lg font-bold text-[#2D2B29] leading-tight group-hover:text-[#EBB843] transition-colors uppercase">
                        {{-- UPDATE: news.show menjadi berita.show --}}
                        <a href="{{ route('berita.show', $item->slug) }}">{{ $item->title }}</a>
                    </h3>
                </article>
                @endforeach
            </div>

            {{-- PAGINATION --}}
            <div class="mt-20">
                {{ $all_news->links() }}
            </div>
        </div>
    </section>
@endsection