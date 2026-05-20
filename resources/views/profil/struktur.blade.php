@extends('layouts.app')

@section('content')
    {{-- 1. HERO SECTION --}}
    <section class="relative h-[40vh] flex items-center bg-[#2D2B29] overflow-hidden">
        <div class="absolute inset-0 bg-[#EBB843]/10 z-0"></div>
        <div class="container mx-auto px-6 lg:px-20 relative z-10 text-center md:text-left">
            <span class="text-[#EBB843] text-xs font-black uppercase tracking-[0.5em] mb-4 block">Manajemen Rutan</span>
            <h1 class="text-4xl md:text-6xl text-white font-black uppercase tracking-tighter leading-tight">
                Struktur <br><span class="text-white/20 italic">Organisasi</span>
            </h1>
        </div>
    </section>

    {{-- 2. BREADCRUMBS --}}
    <div class="bg-white border-b border-slate-100 py-4">
        <div class="container mx-auto px-6 lg:px-20 text-[10px] font-bold uppercase tracking-widest text-slate-400">
            <a href="/" class="hover:text-[#2D2B29]">Beranda</a> 
            <span class="mx-3">/</span> <span class="text-[#2D2B29]">Profil</span> 
            <span class="mx-3">/</span> <span class="text-[#EBB843]">Struktur Organisasi</span>
        </div>
    </div>

    {{-- 3. STRUKTUR ORGANISASI (FLAT DESIGN - NO WATERMARK - NO SHADOWS) --}}
    <section class="py-24 bg-[#F9FBFC] relative overflow-hidden font-roboto" x-data="{ activeTooltip: null }">
        
        {{-- IMAGE WATERMARK DIHAPUS DI SINI --}}

        <div class="container mx-auto px-4 relative z-10">
            <div class="w-full overflow-x-auto pb-64 custom-scrollbar">
                <div class="min-w-[1250px] relative flex flex-col items-center pt-10">
                    
                    {{-- LEVEL 1: KEPALA RUTAN --}}
                    @php $karutan = $pejabat->where('jabatan', 'Kepala Rutan')->first() ?? $pejabat->first(); @endphp
                    <div class="relative z-50 flex flex-col items-center">
                        <div class="relative group" @mouseenter="activeTooltip = 'karutan'" @mouseleave="activeTooltip = null">
                            <div class="bg-white border-2 border-[#2D2B29] py-5 px-16 text-center group-hover:bg-[#EBB843] group-hover:border-[#EBB843] transition-all duration-300 cursor-pointer">
                                <h3 class="font-roboto font-black text-lg text-[#2D2B29] group-hover:text-white uppercase leading-none tracking-[0.2em]">Kepala Rutan</h3>
                            </div>
                            
                            {{-- Tooltip Karutan (No Shadow) --}}
                            <div x-show="activeTooltip === 'karutan'" x-cloak x-transition.opacity class="absolute z-[100] top-full left-1/2 -translate-x-1/2 mt-4 w-72 pointer-events-none">
                                <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-0 h-0 border-l-[10px] border-l-transparent border-r-[10px] border-r-transparent border-b-[10px] border-b-[#2D2B29]"></div>
                                <div class="bg-[#2D2B29] text-white p-6 text-center border border-white/10">
                                    <div class="w-24 h-24 mx-auto border border-white/20 mb-4 bg-slate-800 overflow-hidden">
                                        <img src="{{ $karutan && $karutan->foto ? asset('storage/'.$karutan->foto) : 'https://ui-avatars.com/api/?name=Admin' }}" class="w-full h-full object-cover">
                                    </div>
                                    <h4 class="text-xs font-black uppercase text-white tracking-widest leading-tight">{{ $karutan->nama ?? 'BELUM DIATUR' }}</h4>
                                    <p class="text-[9px] text-[#EBB843] mt-2 font-bold uppercase">NIP. {{ $karutan->nip ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="w-[2px] h-12 bg-[#2D2B29]"></div>
                    </div>

                    {{-- LEVEL 2: TATA USAHA --}}
                    @php $tu = $pejabat->where('jabatan', 'LIKE', '%Tata Usaha%')->first(); @endphp
                    <div class="relative w-full h-24 flex justify-center">
                        <div class="absolute left-1/2 top-0 w-[2px] h-full bg-[#2D2B29] -translate-x-1/2"></div>
                        <div class="relative w-[1000px] flex justify-end items-center">
                            <div class="absolute top-1/2 left-1/2 right-[256px] border-t-2 border-dashed border-[#2D2B29] -translate-y-1/2"></div>
                            <div class="relative group" @mouseenter="activeTooltip = 'tu'" @mouseleave="activeTooltip = null">
                                <div class="bg-white border-2 border-[#2D2B29] py-4 px-10 text-center w-64 group-hover:bg-[#EBB843] group-hover:border-[#EBB843] transition-all duration-300 cursor-pointer z-20">
                                    <h4 class="font-roboto font-black text-xs text-[#2D2B29] group-hover:text-white uppercase leading-relaxed tracking-[0.15em]">Kepala Urusan Tata Usaha</h4>
                                </div>
                                <div x-show="activeTooltip === 'tu'" x-cloak x-transition.opacity class="absolute z-[100] top-full left-1/2 -translate-x-1/2 mt-4 w-64 pointer-events-none">
                                    <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-0 h-0 border-l-[10px] border-l-transparent border-r-[10px] border-r-transparent border-b-[10px] border-b-[#2D2B29]"></div>
                                    <div class="bg-[#2D2B29] text-white p-5 text-center border border-white/10">
                                        <div class="w-16 h-16 mx-auto border border-white/20 mb-3 overflow-hidden">
                                            <img src="{{ $tu && $tu->foto ? asset('storage/'.$tu->foto) : 'https://ui-avatars.com/api/?name=TU' }}" class="w-full h-full object-cover">
                                        </div>
                                        <h4 class="text-[10px] font-black uppercase tracking-wider">{{ $tu->nama ?? 'BELUM DIATUR' }}</h4>
                                        <p class="text-[8px] text-[#EBB843] mt-1 font-bold">NIP. {{ $tu->nip ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="w-[2px] h-12 bg-[#2D2B29]"></div>

                    {{-- LEVEL 3: SEKSI UTAMA --}}
                    <div class="relative w-[1100px]">
                        <div class="absolute top-0 left-[16.6%] right-[16.6%] h-[2px] bg-[#2D2B29]"></div>
                        <div class="grid grid-cols-3 w-full">
                            @php
                                $map = [
                                    ['id' => 'kpr', 'key' => 'Pengamanan', 'label' => 'Ka. Kesatuan Pengamanan Rutan'],
                                    ['id' => 'pelayanan', 'key' => 'Pelayanan', 'label' => 'Ka. Seksi Pelayanan Tahanan'],
                                    ['id' => 'pengelolaan', 'key' => 'Pengelolaan', 'label' => 'Ka. Seksi Pengelolaan']
                                ];
                            @endphp
                            @foreach($map as $sec)
                                @php $person = $pejabat->where('jabatan', 'LIKE', "%{$sec['key']}%")->first(); @endphp
                                <div class="flex flex-col items-center">
                                    <div class="w-[2px] h-10 bg-[#2D2B29]"></div>
                                    <div class="relative group" @mouseenter="activeTooltip = '{{ $sec['id'] }}'" @mouseleave="activeTooltip = null">
                                        <div class="bg-white border-2 border-[#2D2B29] p-5 text-center w-72 min-h-[95px] flex items-center justify-center group-hover:bg-[#EBB843] group-hover:border-[#EBB843] transition-all duration-300 cursor-pointer">
                                            <h4 class="font-roboto font-black text-[11px] text-[#2D2B29] group-hover:text-white uppercase leading-relaxed tracking-[0.12em]">{{ $sec['label'] }}</h4>
                                        </div>
                                        <div x-show="activeTooltip === '{{ $sec['id'] }}'" x-cloak x-transition.opacity class="absolute z-[100] top-full left-1/2 -translate-x-1/2 mt-4 w-64 pointer-events-none">
                                            <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-0 h-0 border-l-[10px] border-l-transparent border-r-[10px] border-r-transparent border-b-[10px] border-b-[#2D2B29]"></div>
                                            <div class="bg-[#2D2B29] text-white p-5 text-center border border-white/10">
                                                <div class="w-16 h-16 mx-auto border border-white/20 mb-3 overflow-hidden">
                                                    <img src="{{ $person && $person->foto ? asset('storage/'.$person->foto) : 'https://ui-avatars.com/api/?name=Staf' }}" class="w-full h-full object-cover">
                                                </div>
                                                <h4 class="text-[10px] font-black uppercase tracking-wider">{{ $person->nama ?? 'BELUM DIATUR' }}</h4>
                                                <p class="text-[8px] text-[#EBB843] mt-1 font-bold uppercase">NIP. {{ $person->nip ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="w-[2px] h-12 bg-[#2D2B29]"></div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- LEVEL 4: KASUBSI / STAF DETAIL --}}
                    <div class="relative w-[1250px]">
                        <div class="grid grid-cols-7 gap-0">
                            {{-- CABANG KPR --}}
                            <div class="col-span-2 relative">
                                <div class="absolute top-0 left-[25%] right-[25%] h-[2px] bg-[#2D2B29]"></div>
                                <div class="flex w-full">
                                    @foreach([['l'=>'Staf KPR'], ['l'=>'Regu Pengamanan']] as $item)
                                    <div class="w-1/2 flex flex-col items-center px-1">
                                        <div class="w-[2px] h-8 bg-[#2D2B29]"></div>
                                        <div class="bg-white border-2 border-[#2D2B29] p-2 text-center w-full min-h-[60px] flex items-center justify-center group hover:bg-[#EBB843] hover:border-[#EBB843] transition-all cursor-pointer relative">
                                            <span class="font-roboto font-black text-[9px] text-[#2D2B29] group-hover:text-white uppercase leading-tight tracking-[0.1em]">{!! $item['l'] !!}</span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- CABANG PELAYANAN --}}
                            <div class="col-span-3 relative">
                                <div class="absolute top-0 left-[16.6%] right-[16.6%] h-[2px] bg-[#2D2B29]"></div>
                                <div class="flex w-full">
                                    @php
                                        $pelSub = [
                                            ['id' => 'adm', 'key' => 'Administrasi', 'l' => 'Kasubsi Adm'],
                                            ['id' => 'bim', 'key' => 'Bimbingan', 'l' => 'Kasubsi Bim-Giat'],
                                            ['id' => 'bankum', 'key' => 'Bantuan Hukum', 'l' => 'Kasubsi Bankum']
                                        ];
                                    @endphp
                                    @foreach($pelSub as $item)
                                    @php $p = $pejabat->where('jabatan', 'LIKE', "%{$item['key']}%")->first(); @endphp
                                    <div class="w-1/3 flex flex-col items-center px-1">
                                        <div class="w-[2px] h-8 bg-[#2D2B29]"></div>
                                        <div class="relative w-full group" @mouseenter="activeTooltip = '{{ $item['id'] }}'" @mouseleave="activeTooltip = null">
                                            <div class="bg-white border-2 border-[#2D2B29] p-2 text-center w-full min-h-[60px] flex items-center justify-center group-hover:bg-[#EBB843] group-hover:border-[#EBB843] transition-all duration-300 cursor-pointer">
                                                <span class="font-roboto font-black text-[9px] text-[#2D2B29] group-hover:text-white uppercase leading-tight tracking-[0.1em]">{{ $item['l'] }}</span>
                                            </div>
                                            <div x-show="activeTooltip === '{{ $item['id'] }}'" x-cloak class="absolute z-[100] top-full left-1/2 -translate-x-1/2 mt-4 w-52 pointer-events-none">
                                                <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-0 h-0 border-l-[8px] border-l-transparent border-r-[8px] border-r-transparent border-b-[8px] border-b-[#2D2B29]"></div>
                                                <div class="bg-[#2D2B29] text-white p-4 text-center border border-white/10">
                                                    <div class="w-16 h-16 mx-auto border border-white/20 mb-3 overflow-hidden">
                                                        <img src="{{ $p && $p->foto ? asset('storage/'.$p->foto) : 'https://ui-avatars.com/api/?name=Staff' }}" class="w-full h-full object-cover">
                                                    </div>
                                                    <h4 class="text-[10px] font-black uppercase tracking-wider leading-tight">{{ $p->nama ?? 'BELUM DIATUR' }}</h4>
                                                    <p class="text-[8px] text-[#EBB843] mt-2 font-bold uppercase tracking-widest">NIP. {{ $p->nip ?? '-' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- CABANG PENGELOLAAN --}}
                            <div class="col-span-2 relative">
                                <div class="absolute top-0 left-[25%] right-[25%] h-[2px] bg-[#2D2B29]"></div>
                                <div class="flex w-full">
                                    @php
                                        $pengSub = [
                                            ['id' => 'umum', 'key' => 'Umum', 'l' => 'Kasubsi Umum'],
                                            ['id' => 'keu', 'key' => 'Keuangan', 'l' => 'Kasubsi Keuangan']
                                        ];
                                    @endphp
                                    @foreach($pengSub as $item)
                                    @php $p = $pejabat->where('jabatan', 'LIKE', "%{$item['key']}%")->first(); @endphp
                                    <div class="w-1/2 flex flex-col items-center px-1">
                                        <div class="w-[2px] h-8 bg-[#2D2B29]"></div>
                                        <div class="relative w-full group" @mouseenter="activeTooltip = '{{ $item['id'] }}'" @mouseleave="activeTooltip = null">
                                            <div class="bg-white border-2 border-[#2D2B29] p-2 text-center w-full min-h-[60px] flex items-center justify-center group-hover:bg-[#EBB843] group-hover:border-[#EBB843] transition-all duration-300 cursor-pointer">
                                                <span class="font-roboto font-black text-[9px] text-[#2D2B29] group-hover:text-white uppercase leading-tight tracking-[0.1em]">{{ $item['l'] }}</span>
                                            </div>
                                            <div x-show="activeTooltip === '{{ $item['id'] }}'" x-cloak class="absolute z-[100] top-full left-1/2 -translate-x-1/2 mt-4 w-52 pointer-events-none">
                                                <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-0 h-0 border-l-[8px] border-l-transparent border-r-[8px] border-r-transparent border-b-[8px] border-b-[#2D2B29]"></div>
                                                <div class="bg-[#2D2B29] text-white p-4 text-center border border-white/10">
                                                    <div class="w-16 h-16 mx-auto border border-white/20 mb-3 overflow-hidden">
                                                        <img src="{{ $p && $p->foto ? asset('storage/'.$p->foto) : 'https://ui-avatars.com/api/?name=Staff' }}" class="w-full h-full object-cover">
                                                    </div>
                                                    <h4 class="text-[10px] font-black uppercase tracking-wider leading-tight">{{ $p->nama ?? 'BELUM DIATUR' }}</h4>
                                                    <p class="text-[8px] text-[#EBB843] mt-2 font-bold uppercase tracking-widest">NIP. {{ $p->nip ?? '-' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. TUPOKSI SECTION (FLAT DESIGN) --}}
    <section class="py-24 bg-white relative overflow-hidden">
        <div class="container mx-auto px-6 lg:px-20 mb-16 text-center">
            <div class="flex flex-col items-center">
                <h2 class="text-2xl md:text-4xl text-[#2D2B29] leading-none uppercase tracking-wider mb-8">
                    <span class="font-black">Tugas Pokok</span> 
                    <span class="font-medium ml-1">& Fungsi</span>
                </h2>
                <p class="text-slate-500 leading-relaxed text-sm md:text-base font-normal max-w-4xl mx-auto font-roboto text-center">
                    Berdasarkan peraturan yang berlaku, setiap bagian di Rumah Tahanan Negara Kelas I Semarang mengemban tanggung jawab 
                    <span class="font-bold text-[#2D2B29]">terintegrasi dan profesional</span>. 
                    Kami memastikan setiap lini fungsi manajemen berjalan optimal guna mewujudkan transformasi birokrasi yang 
                    <span class="font-bold text-[#2D2B29]">transparan, akuntabel, dan berorientasi pada pelayanan publik</span>.
                </p>
            </div>
        </div>

        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            <div class="max-w-5xl mx-auto relative pt-6">
                
                {{-- CARD 01 & 02 (HITAM - NO SHADOW) --}}
                <div class="relative z-50 w-full bg-[#2D2B29] p-10 md:px-12 md:py-10 mb-[-20px] translate-x-[-5%] overflow-hidden border-b-4 border-b-white/20">
                    {{-- Item 01 --}}
                    <div class="relative z-10 flex items-start mb-16">
                        <div class="absolute -left-16 -bottom-16 opacity-10 pointer-events-none">
                            <span class="text-white text-[160px] font-black leading-none tracking-tighter">01</span>
                        </div>
                        <div class="w-1/3 relative z-20">
                            <h4 class="text-white text-base font-bold leading-tight mb-1 uppercase tracking-widest">KEPALA RUTAN</h4>
                            <div class="w-8 h-[2px] bg-[#EBB843] mt-2"></div>
                        </div>
                        <div class="w-2/3 pt-8 relative z-20 pl-6">
                            <p class="text-white/60 text-sm font-normal leading-relaxed text-right tracking-wide">
                                Memimpin dan mengendalikan pelaksanaan tugas Rutan sesuai dengan peraturan perundang-undangan yang berlaku.
                            </p>
                        </div>
                    </div>
                    
                    {{-- Item 02 --}}
                    <div class="relative z-10 flex items-start">
                        <div class="absolute -left-16 -bottom-20 opacity-10 pointer-events-none">
                            <span class="text-white text-[160px] font-black leading-none tracking-tighter">02</span>
                        </div>
                        <div class="w-1/3 relative z-20">
                            <h4 class="text-white text-base font-bold leading-tight mb-1 uppercase tracking-widest">KESATUAN PENGAMANAN</h4>
                            <div class="w-8 h-[2px] bg-[#EBB843] mt-2"></div>
                        </div>
                        <div class="w-2/3 pt-8 relative z-20 pl-6">
                            <p class="text-white/60 text-sm font-normal leading-relaxed text-right tracking-wide">
                                Menjaga keamanan dan ketertiban Rutan, pengawalan narapidana, serta pemeriksaan rutin blok hunian.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- CARD 03 (KUNING - NO SHADOW) --}}
                <div class="relative z-40 w-full bg-[#EBB843] p-10 md:px-12 md:py-10 mb-[-20px] translate-x-[5%] overflow-hidden border-b-4 border-b-white/40">
                    <div class="absolute -left-16 -bottom-16 opacity-20 pointer-events-none">
                        <span class="text-white text-[160px] font-black leading-none tracking-tighter">03</span>
                    </div>
                    <div class="relative z-10 flex items-start">
                        <div class="w-1/3 relative z-20">
                            <h4 class="text-white text-base font-bold leading-tight mb-1 uppercase tracking-widest">PELAYANAN TAHANAN</h4>
                            <div class="w-8 h-[2px] bg-white mt-2"></div>
                        </div>
                        <div class="w-2/3 pt-8 relative z-20 pl-6">
                            <p class="text-white text-sm font-medium leading-relaxed text-right tracking-wide">
                                Melaksanakan pendaftaran, registrasi, perawatan kesehatan, dan bimbingan rohani bagi para warga binaan.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- CARD 04 (PUTIH - NO SHADOW) --}}
                <div class="relative z-20 w-full bg-white p-10 md:px-12 md:py-10 border border-slate-100 translate-x-[-5%] overflow-hidden">
                    <div class="absolute -left-16 -bottom-16 opacity-5 pointer-events-none">
                        <span class="text-[#2D2B29] text-[160px] font-black leading-none tracking-tighter">04</span>
                    </div>
                    <div class="relative z-10 flex items-start">
                        <div class="w-1/3 relative z-20">
                            <h4 class="text-[#2D2B29] text-base font-bold leading-tight mb-1 uppercase tracking-widest">SEKSI PENGELOLAAN</h4>
                            <div class="w-8 h-[2px] bg-[#EBB843] mt-2"></div>
                        </div>
                        <div class="w-2/3 pt-8 relative z-20 pl-6">
                            <p class="text-[#2D2B29]/60 text-sm font-normal leading-relaxed text-right tracking-wide">
                                Mengelola urusan kepegawaian, keuangan, persuratan, serta sarana prasarana penunjang organisasi.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <style>
        [x-cloak] { display: none !important; }
        .custom-scrollbar::-webkit-scrollbar { height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #2D2B29; border-radius: 10px; }
    </style>
@endsection