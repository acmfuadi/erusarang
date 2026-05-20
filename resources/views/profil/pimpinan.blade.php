@extends('layouts.app')

@section('content')

{{-- CSS KHUSUS UNTUK SCROLLBAR & LAYOUT --}}
<style>
    .custom-scrollbar::-webkit-scrollbar { width: 3px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f8fafc; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .pilar-coklat-content { min-height: 600px; padding-bottom: 80px; }
</style>

{{-- ALPINE DATA --}}
<section class="relative bg-white overflow-hidden" 
    x-data="{ 
        activePimpinan: 0, 
        activeCategory: 'STRUKTURAL',
        setCategory(cat, firstIdx) {
            this.activeCategory = cat;
            this.activePimpinan = firstIdx;
        }
    }">
    
    {{-- BACKGROUND LAYER --}}
    <div class="absolute inset-0 flex pointer-events-none">
        {{-- PILAR KIRI (COKELAT) --}}
        <div class="lg:w-[32%] h-full flex flex-col">
            <div class="h-[280px] bg-white relative z-20 shadow-sm"></div>
            {{-- GANTI LIST TRANSPARAN DENGAN LIST BORDER HORIZONTAL --}}
            <div class="bg-[#2D2B29] border-t-4 border-t-white/20 h-full flex-grow"></div>
        </div>

        {{-- MAIN AREA (PUTIH) --}}
        <div class="flex-1 bg-white">
             <div class="h-[180px] border-b border-slate-100 w-full bg-slate-50"></div>
        </div>

        {{-- PILAR KANAN (KUNING) --}}
        <div class="lg:w-[24%] h-full mt-32 relative">
            <div class="absolute -top-32 left-0 right-0 h-32 bg-slate-50"></div>
            {{-- GANTI LIST TRANSPARAN DENGAN LIST BORDER HORIZONTAL --}}
            <div class="w-full h-full bg-[#EBB843] border-t-4 border-t-white/20 relative z-30 shadow-none"></div>
        </div>
    </div>

    <div class="container mx-auto px-6 lg:px-20 relative z-40">
        <div class="flex flex-col lg:flex-row min-h-[850px]">

            {{-- SIDEBAR KIRI: Navigasi Kategori --}}
            <aside class="lg:w-[32%] flex flex-col lg:-ml-20">
                <div class="h-[280px] flex flex-col justify-center pl-20 space-y-6">
                    @php
                        $struktural = $pejabat->where('kategori', 'STRUKTURAL');
                        $fungsional = $pejabat->where('kategori', 'FUNGSIONAL');
                        $pelaksana  = $pejabat->where('kategori', 'PELAKSANA');

                        $cats = [
                            ['label' => 'STRUKTURAL', 'data' => $struktural],
                            ['label' => 'FUNGSIONAL', 'data' => $fungsional],
                            ['label' => 'PELAKSANA',  'data' => $pelaksana],
                        ];
                    @endphp

                    @foreach($cats as $cat)
                        @php $firstPerson = $cat['data']->first(); @endphp
                        @if($firstPerson)
                        <button @click="setCategory('{{ $cat['label'] }}', {{ $pejabat->search($firstPerson) }})" 
                                class="group flex items-center text-left focus:outline-none">
                            <div :class="activeCategory === '{{ $cat['label'] }}' ? 'w-10 bg-[#EBB843]' : 'w-0'" 
                                 class="h-[2px] transition-all duration-500 mr-0 group-hover:mr-3 group-hover:w-6 group-hover:bg-[#EBB843]"></div>
                            <span :class="activeCategory === '{{ $cat['label'] }}' ? 'text-[#EBB843] scale-105' : 'text-slate-500 font-bold'" 
                                  class="text-[12px] uppercase tracking-[0.3em] transition-all">{{ $cat['label'] }}</span>
                        </button>
                        @endif
                    @endforeach
                </div>

                {{-- PILAR COKELAT CONTENT --}}
                <div class="flex-grow flex flex-col items-center justify-center py-10 pl-20 pilar-coklat-content">
                    @foreach($pejabat as $index => $p)
                    <div x-show="activePimpinan === {{ $index }}" x-transition.opacity class="flex flex-col items-center">
                        
                        <div class="mb-8 text-center">
                            <h4 class="text-[#EBB843] text-[11px] font-black uppercase tracking-[0.3em] opacity-90">
                                {{ $p->jabatan }}
                            </h4>
                        </div>

                        <div class="w-[260px] aspect-[3/4] border border-white/20 p-1.5 bg-white/5 shadow-none relative overflow-hidden group">
                            @if($p->foto)
                                <img src="{{ asset('storage/' . $p->foto) }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                            @else
                                <div class="w-full h-full bg-[#1a1a1a] flex items-center justify-center text-white/5 text-8xl font-black italic uppercase">{{ substr($p->nama, 0, 1) }}</div>
                            @endif
                        </div>

                        <div class="mt-10 text-center px-4 text-white">
                            @php $nameArray = explode(' ', $p->nama, 2); @endphp
                            <h3 class="text-2xl uppercase tracking-[0.05em] leading-tight">
                                <span class="font-black">{{ $nameArray[0] }}</span>
                                @if(isset($nameArray[1]))
                                    <span class="font-light block mt-1 text-xl opacity-90">{{ $nameArray[1] }}</span>
                                @endif
                            </h3>
                            <p class="text-[10px] text-[#EBB843] mt-3 uppercase font-black tracking-[0.3em] opacity-80">
                                NIP. {{ $p->nip ?? '-' }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </aside>

            {{-- MAIN CONTENT: Biografi --}}
            <main class="flex-1 flex flex-col bg-white">
                <div class="h-[180px] flex items-center px-16 bg-slate-50 border-b border-slate-100 shrink-0">
                    <h2 class="text-6xl font-light text-[#2D2B29] uppercase tracking-tighter italic opacity-90">Biografi</h2>
                </div>
                <div class="flex-1 relative bg-white overflow-hidden">
                    <div class="absolute inset-0 overflow-y-auto custom-scrollbar scroll-smooth" style="height: 100%;"> 
                        @foreach($pejabat as $index => $p)
                            <div x-show="activePimpinan === {{ $index }}" 
                                 x-transition.opacity
                                 class="px-16 pt-16">
                                <div class="prose prose-slate max-w-none">
                                    <div class="text-slate-600 text-[16px] font-normal leading-[1.7] text-justify space-y-6 tracking-normal pb-20">
                                        {!! $p->biografi ?? '<p class="italic opacity-50">Data biografi belum tersedia.</p>' !!}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </main>

            {{-- SIDEBAR KANAN: Pilar Kuning --}}
            <aside class="lg:w-[24%] flex flex-col items-center justify-start mt-32 py-12 lg:-mr-20 shrink-0 z-50">
                <div class="flex flex-col gap-10 sticky top-48 items-center w-full">
                    @foreach($pejabat as $index => $p)
                        <div x-show="activeCategory === '{{ $p->kategori }}'"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-90"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="relative cursor-pointer flex flex-col items-center" 
                             @click="activePimpinan = {{ $index }}">
                            
                            <div :class="activePimpinan === {{ $index }} ? 'scale-110 border-white opacity-100' : 'scale-90 border-white/20 opacity-40 hover:opacity-80'"
                                 class="w-32 h-32 rounded-full bg-[#2D2B29] border-[3px] flex items-center justify-center transition-all duration-500 overflow-hidden shadow-none">
                                @if($p->foto)
                                    <img src="{{ asset('storage/' . $p->foto) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-[#1a1a1a]">
                                        <span class="text-white font-black text-2xl uppercase opacity-40">{{ substr($p->nama, 0, 2) }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </aside>

        </div>
    </div>
</section>

@endsection