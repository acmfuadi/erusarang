@extends('layouts.app')

@section('content')
    {{-- 1. HERO SECTION --}}
    <section class="relative h-[65vh] flex items-center overflow-hidden bg-[#2D2B29]">
        <img src="{{ asset('assets/img/pembinaan.jpg') }}" class="absolute inset-0 w-full h-full object-cover opacity-40 transform scale-105">
        <div class="absolute inset-0 bg-gradient-to-r from-[#2D2B29] via-[#2D2B29]/40 to-transparent"></div>
        
        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            <span class="text-[#EBB843] text-[10px] font-black uppercase tracking-[0.5em] mb-4 block">Reintegrasi Sosial</span>
            <h1 class="text-6xl md:text-8xl text-white font-black uppercase tracking-tighter leading-none">
                Pembinaan <br><span class="text-[#EBB843] italic font-light">Kepribadian</span>
            </h1>
        </div>
    </section>

    {{-- 2. KONTEN UTAMA --}}
    <section class="py-20 bg-slate-50 relative overflow-hidden">
        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            
            {{-- INTRO AWAL (TETAP CENTERED) --}}
            <div class="container mx-auto mb-16 text-center">
                <div class="flex flex-col items-center">
                    <h2 class="text-2xl md:text-3xl text-[#2D2B29] leading-none uppercase tracking-wider mb-8">
                        <span class="font-black">Membangun</span> 
                        <span class="font-medium ml-1">Karakter & Integritas</span>
                    </h2>
                    <p class="text-slate-500 leading-relaxed text-sm md:text-base font-normal max-w-4xl mx-auto font-roboto text-center">
                        Pembinaan kepribadian merupakan titik awal perubahan melalui pendekatan 
                        <span class="font-bold text-[#2D2B29]">spiritual serta kesadaran berbangsa</span>. 
                        Program ini dirancang secara sistematis untuk membentuk warga binaan agar memiliki 
                        <span class="font-bold text-[#2D2B29]">moralitas yang baik dan kesadaran hukum yang tinggi</span>.
                    </p>
                </div>
            </div>

            {{-- 3. GRID KOTAK PROGRAM --}}
            <div class="relative h-[420px] mb-20 hidden md:block">
                {{-- KOTAK HITAM --}}
                <div class="absolute left-0 top-0 w-[35%] h-[320px] bg-[#2D2B29] flex flex-col justify-end z-10 p-8 lg:pr-40 overflow-hidden border border-white/10 border-t-0 text-left">
                    <div class="absolute -right-6 -bottom-6 opacity-5 text-white pointer-events-none">
                        <i class="fa-solid fa-mosque text-[150px]"></i>
                    </div>
                    <h4 class="absolute top-16 left-10 text-[#EBB843] text-2xl font-black uppercase tracking-[0.2em] leading-tight">
                        Pembinaan <br>Kerohanian
                    </h4>
                    <div class="relative z-10">
                        <div class="w-12 h-[2px] bg-[#EBB843] mb-4"></div>
                        <p class="text-white/70 text-[14px] font-normal leading-relaxed">
                            Meliputi kegiatan pengajian rutin, ibadah gereja, dan konseling spiritual bagi seluruh warga binaan.
                        </p>
                    </div>
                </div>

                {{-- KOTAK KUNING --}}
                <div class="absolute left-[32.5%] top-10 w-[35%] h-[320px] bg-[#EBB843] flex flex-col justify-end z-20 p-8 lg:pr-40 overflow-hidden border border-white/10 border-l-4 border-l-white/20 border-t-0 text-left">
                    <div class="absolute -right-6 -bottom-6 opacity-20 text-white pointer-events-none">
                        <i class="fa-solid fa-flag text-[150px]"></i>
                    </div>
                    <h4 class="absolute top-16 left-10 text-white text-2xl font-black uppercase tracking-[0.2em] leading-tight">
                        Kesadaran <br>Berbangsa
                    </h4>
                    <div class="relative z-10">
                        <div class="w-12 h-[2px] bg-white mb-4"></div>
                        <p class="text-white text-[14px] font-normal leading-relaxed">
                            Upacara bendera, penyuluhan hukum, dan pembinaan bela negara untuk meningkatkan cinta tanah air.
                        </p>
                    </div>
                </div>

                {{-- KOTAK PUTIH --}}
                <div class="absolute left-[65%] top-0 w-[35%] h-[320px] bg-white flex flex-col justify-end z-30 p-8 lg:pr-40 overflow-hidden border border-slate-100 border-l-4 border-l-slate-200 border-t-0 text-left">
                    <div class="absolute -right-6 -bottom-6 opacity-5 text-[#2D2B29] pointer-events-none">
                        <i class="fa-solid fa-book-open text-[150px]"></i>
                    </div>
                    <h4 class="absolute top-16 left-10 text-[#2D2B29] text-2xl font-black uppercase tracking-[0.2em] leading-tight">
                        Pembinaan <br>Intelektual
                    </h4>
                    <div class="relative z-10">
                        <div class="w-12 h-[2px] bg-[#2D2B29] mb-4"></div>
                        <p class="text-slate-600 text-[14px] font-normal leading-relaxed">
                            Perpustakaan keliling, kelas diskusi, dan literasi dasar untuk mengembangkan wawasan intelektual.
                        </p>
                    </div>
                </div>
            </div>

            {{-- 4. JADWAL KEGIATAN (RATA KIRI) --}}
            <div class="mt-20">
                {{-- INTRO JADWAL (RATA KIRI) --}}
                <div class="mb-12 text-left">
                    <h2 class="text-2xl md:text-3xl text-[#2D2B29] leading-none uppercase tracking-wider mb-6">
                        <span class="font-black">Jadwal</span> 
                        <span class="font-medium ml-1">Kegiatan</span>
                    </h2>
                    <p class="text-slate-500 leading-relaxed text-sm md:text-base font-normal max-w-3xl font-roboto">
                        Pelaksanaan program pembinaan kepribadian dilakukan secara 
                        <span class="font-bold text-[#2D2B29]">rutin dan terukur</span> guna memastikan pencapaian target 
                        <span class="font-bold text-[#2D2B29]">reintegrasi sosial</span> yang optimal bagi warga binaan.
                    </p>
                </div>
                
                <div class="overflow-hidden border border-slate-200 rounded-sm bg-white">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-[#2D2B29] text-[#EBB843] text-[10px] uppercase tracking-[0.3em]">
                            <tr>
                                <th class="p-6 text-center border-r border-white/5 w-40">Hari</th>
                                <th class="p-6">Agenda & Waktu Pelaksanaan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm font-medium">
                            @forelse($schedules as $schedule)
                                <tr>
                                    <td class="p-6 font-black text-center bg-slate-50 border-r border-slate-100 uppercase align-top">
                                        {{ $schedule->day }}
                                    </td>
                                    <td class="p-6">
                                        @php
                                            $agendas = explode("\n", str_replace("\r", "", $schedule->agenda));
                                            $agendas = array_filter(array_map('trim', $agendas));
                                        @endphp
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
                                            @foreach($agendas as $item)
                                                <div class="flex items-start gap-3">
                                                    <div class="w-1.5 h-1.5 rounded-full bg-[#2D2B29] mt-2 shrink-0"></div>
                                                    <div class="leading-relaxed {{ $schedule->is_highlighted ? 'text-blue-600 font-bold italic' : 'text-slate-600' }}">
                                                        {{ $item }}
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="p-10 text-center text-slate-400 italic font-normal">Belum ada jadwal kegiatan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection