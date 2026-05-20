@extends('layouts.app')

@section('content')
    {{-- 1. HERO SECTION --}}
    <section class="relative h-[50vh] flex items-center bg-[#2D2B29] overflow-hidden">
        <div class="absolute inset-0 bg-[#EBB843]/10 z-0"></div>
        <div class="container mx-auto px-6 lg:px-20 relative z-10 text-center md:text-left">
            <span class="text-[#EBB843] text-xs font-black uppercase tracking-[0.5em] mb-4 block">Komitmen Layanan</span>
            <h1 class="text-4xl md:text-6xl text-white font-black uppercase tracking-tighter leading-tight">
                Visi, Misi & <br><span class="text-white/20 italic">Nilai Organisasi</span>
            </h1>
        </div>
    </section>

    {{-- 2. BREADCRUMBS --}}
    <div class="bg-white border-b border-slate-100 py-4">
        <div class="container mx-auto px-6 lg:px-20 text-[10px] font-bold uppercase tracking-widest text-slate-400">
            <a href="/" class="hover:text-[#2D2B29]">Beranda</a> 
            <span class="mx-3">/</span> 
            <span class="text-[#2D2B29]">Profil</span> 
            <span class="mx-3">/</span> 
            <span class="text-[#EBB843]">Visi & Misi</span>
        </div>
    </div>

    {{-- 3. CONTENT AREA: VISI & MISI (FLAT DESIGN - NO SHADOW) --}}
    <section class="pt-24 pb-0 bg-slate-50 overflow-hidden font-roboto text-left">
        
        {{-- KALIMAT PEMBUKA --}}
        <div class="container mx-auto px-6 lg:px-20 mb-20 text-center">
            <div class="flex flex-col items-center">
                <h2 class="text-2xl md:text-4xl text-[#2D2B29] leading-none uppercase tracking-wider mb-8">
                    <span class="font-black">Visi &</span> 
                    <span class="font-medium ml-1">Misi</span>
                </h2>
                <p class="text-slate-500 leading-relaxed text-sm md:text-base font-normal max-w-4xl mx-auto font-roboto text-center">
                    Rumah Tahanan Negara Kelas I Semarang berkomitmen mewujudkan penegakan hukum dan pelayanan yang 
                    <span class="font-bold text-[#2D2B29]">berintegritas, berkeadilan, serta modern</span>. 
                    Selaras dengan <span class="font-bold text-[#2D2B29]">Asta Cita 1 dan 7 Presiden</span>, kami mengemban misi transformasi birokrasi yang transparan dan humanis guna mendukung keamanan nasional yang tangguh menuju Indonesia Emas 2045.
                </p>
            </div>
        </div>

        {{-- GRID VISI & MISI (PATEN STYLE - NO SHADOW) --}}
        <div class="relative w-full flex flex-col md:flex-row items-start font-roboto">
            
            {{-- SISI KIRI (VISI) --}}
            <div class="w-full md:w-[55%] flex flex-col z-0">
                {{-- Visi Presiden --}}
                <div class="bg-[#EBB843] p-8 lg:pl-40 lg:pr-32 h-[160px] flex flex-col justify-center relative overflow-hidden text-left">
                    <div class="absolute left-4 bottom-4 grid grid-cols-4 gap-2 opacity-20 pointer-events-none">
                        @for ($i = 0; $i < 12; $i++) <div class="w-1 h-1 bg-white rounded-full"></div> @endfor
                    </div>
                    <div class="flex flex-col z-10">
                        <h3 class="text-[9px] font-black uppercase tracking-widest text-white/70 mb-2 italic">Visi Presiden</h3>
                        <p class="text-base md:text-lg font-bold text-white leading-tight italic uppercase tracking-[0.1em]">
                            "Bersama Indonesia Maju Menuju Indonesia Emas 2045"
                        </p>
                    </div>
                </div>

                {{-- Visi Kementerian (WHITE BOX) --}}
                <div class="bg-white p-8 lg:pl-40 lg:pr-32 h-[160px] flex flex-col justify-center relative overflow-hidden border-b border-slate-100 text-left">
                    <div class="absolute left-4 bottom-4 grid grid-cols-4 gap-2 opacity-10 pointer-events-none">
                        @for ($i = 0; $i < 12; $i++) <div class="w-1 h-1 bg-[#2D2B29] rounded-full"></div> @endfor
                    </div>
                    <div class="flex flex-col z-10">
                        <h3 class="text-[9px] font-black uppercase tracking-widest text-[#EBB843] mb-2 italic">Visi Kementerian</h3>
                        <p class="text-sm md:text-base font-bold text-[#2D2B29] leading-snug italic uppercase tracking-[0.1em]">
                            "Penegakan Hukum & Pelayanan yang Berintegritas & Berkeadilan"
                        </p>
                    </div>
                </div>
            </div>

            {{-- SISI KANAN (MISI) - NO SHADOW --}}
            <div class="w-full md:w-[55%] flex flex-col z-10 md:-ml-[5%] mt-6 md:mt-[3rem] bg-[#2D2B29]">
                
                {{-- Misi 01 --}}
                <div class="p-8 lg:pr-40 h-[160px] flex flex-col justify-center relative overflow-hidden border border-white/10 border-l-4 border-l-white/20 border-t-0 text-left">
                    <div class="absolute right-4 bottom-4 grid grid-cols-4 gap-2 opacity-15 pointer-events-none">
                        @for ($i = 0; $i < 12; $i++) <div class="w-1 h-1 bg-white rounded-full"></div> @endfor
                    </div>
                    <div class="flex flex-col z-10">
                        <span class="text-4xl font-black text-[#EBB843] leading-none">01</span>
                        <h4 class="text-[9px] font-black uppercase tracking-widest text-[#EBB843] mt-2 mb-2 italic">Misi Pertama</h4>
                        <p class="text-[11px] md:text-xs text-white/90 leading-relaxed uppercase tracking-wide">
                            Mewujudkan penegakan hukum dan pelayanan yang berintegritas dan berkeadilan.
                        </p>
                    </div>
                </div>

                {{-- Misi 02 --}}
                <div class="p-8 lg:pr-40 h-[160px] flex flex-col justify-center relative overflow-hidden border border-white/10 border-l-4 border-l-white/20 border-t-0 text-left">
                    <div class="absolute right-4 bottom-4 grid grid-cols-4 gap-2 opacity-15 pointer-events-none">
                        @for ($i = 0; $i < 12; $i++) <div class="w-1 h-1 bg-white rounded-full"></div> @endfor
                    </div>
                    <div class="flex flex-col z-10">
                        <span class="text-4xl font-black text-white/40 leading-none">02</span>
                        <h4 class="text-[9px] font-black uppercase tracking-widest text-[#EBB843] mt-2 mb-2 italic">Misi Kedua</h4>
                        <p class="text-[11px] md:text-xs text-white/90 leading-relaxed uppercase tracking-wide">
                            Mewujudkan tata kelola penyelenggaraan yang modern, profesional, dan berintegritas.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. TATA NILAI PRIMA (NO SHADOW) --}}
        <div class="bg-[#EBB843] pt-24 pb-24 mt-32 mb-0 relative overflow-hidden">
            <div class="absolute left-0 top-0 opacity-10 pointer-events-none">
                <div class="w-96 h-96 border-[40px] border-white rounded-full -ml-48 -mt-48"></div>
            </div>

            <div class="container mx-auto px-6 lg:px-40 relative z-10">
                <div class="flex flex-col mb-16 items-center text-center">
                    <h2 class="text-2xl md:text-4xl text-white leading-none uppercase tracking-wider">
                        <span class="font-black">Tata Nilai</span> 
                        <span class="font-medium ml-1 text-white/90">PRIMA</span>
                    </h2>
                    <span class="text-[#2D2B29] text-[10px] md:text-xs font-bold uppercase tracking-[0.3em] mt-4 block font-roboto opacity-80">
                        Core Value Kementerian Imigrasi dan Pemasyarakatan
                    </span>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 lg:gap-5">
                    @php
                        $values = [
                            ['l' => 'P', 'n' => 'Profesional', 'd' => 'Bekerja tuntas dan akurat berdasarkan kompetensi terbaik untuk hasil maksimal.'],
                            ['l' => 'R', 'n' => 'Responsif', 'd' => 'Cepat tanggap dan proaktif dalam memberikan solusi bagi masyarakat.'],
                            ['l' => 'I', 'n' => 'Integritas', 'd' => 'Keselarasan antara pikiran, perkataan dan perbuatan berdasarkan etika moral.'],
                            ['l' => 'M', 'n' => 'Modern', 'd' => 'Pemanfaatan teknologi informasi terkini demi efisiensi dan transparansi layanan.'],
                            ['l' => 'A', 'n' => 'Akuntabel', 'd' => 'Setiap proses dan hasil kerja dapat dipertanggungjawabkan secara hukum.']
                        ];
                    @endphp

                    @foreach($values as $v)
                    <div class="group aspect-square bg-white flex flex-col p-6 lg:p-8 relative overflow-hidden text-left transition-all duration-500 ease-in-out hover:bg-[#2D2B29]">
                        <div class="relative z-10 flex flex-col h-full justify-center transition-all duration-500 group-hover:opacity-0 group-hover:-translate-y-10">
                            <span class="text-6xl font-black text-[#2D2B29] block tracking-tighter">{{ $v['l'] }}</span>
                            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mt-2">{{ $v['n'] }}</h4>
                            <div class="w-8 h-1 bg-[#EBB843] mt-4"></div>
                        </div>

                        <div class="absolute inset-0 p-6 lg:p-8 flex flex-col justify-center opacity-0 translate-y-10 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-500">
                            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-[#EBB843] mb-3">{{ $v['n'] }}</h4>
                            <p class="text-[12px] font-normal text-white/90 leading-relaxed font-roboto">{{ $v['d'] }}</p>
                            <div class="mt-4 w-full h-[1px] bg-white/10"></div>
                        </div>
                        <div class="absolute bottom-0 left-0 w-0 group-hover:w-full h-1.5 bg-[#EBB843] transition-all duration-500"></div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection