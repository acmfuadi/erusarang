@extends('layouts.app')

@section('content')
@include('partials.navbar')

<section class="relative h-[300px] md:h-[400px] font-roboto overflow-hidden bg-[#FBFBFB]">
    
    {{-- BACKGROUND IMAGE - Proporsional, Smooth & Deep (Sesuai kesepakatan filter terakhir) --}}
    <div class="absolute inset-0 z-0 bg-[#D1D5DB]">
        <img src="{{ asset('assets/img/bg/bg-rutan-semarang.jpg') }}" 
             class="w-full h-full object-cover saturate-0 contrast-100 brightness-[0.40] opacity-80" 
             alt="Background Rutan Semarang">
        
        {{-- Overlay Gradient Gelap - Menjaga area teks tetap bersih --}}
        <div class="absolute inset-0 bg-gradient-to-r from-black/50 via-transparent to-transparent border-t border-slate-300"></div>
    </div>

    {{-- CONTENT CONTAINER --}}
    <div class="container mx-auto px-6 md:px-10 lg:px-20 relative z-10 h-full flex flex-col justify-center">
        
        {{-- BREADCRUMB - Penempatan User Friendly di atas judul --}}
        <nav class="flex items-center gap-3 text-[10px] font-black uppercase tracking-[0.3em] text-[#EBB843] mb-6">
            <a href="{{ route('home') }}" class="text-white/60 hover:text-white transition-colors">Home</a>
            <i class="fa-solid fa-chevron-right text-[8px] text-white/20"></i>
            <span class="text-white/40">Control Panel Details</span>
        </nav>

        <div class="lg:col-span-5 flex flex-col z-30">
            <div class="mb-0 uppercase tracking-wider">
                {{-- Baris Judul 1: Putih Bersih --}}
                <h2 class="text-3xl md:text-4xl text-white leading-none mb-2">
                    <span class="font-black">PAPAN</span> 
                    <span class="font-medium ml-1">KONTROL</span>
                </h2>
                
                {{-- Baris Judul 2: Putih Bersih --}}
                <h2 class="text-3xl md:text-4xl text-white leading-none">
                    <span class="font-black">LALU LINTAS</span> 
                    <span class="font-medium ml-1">PENGHUNI</span>
                </h2>
                {{-- Keterangan dihapus total agar tampilan clean --}}
            </div>
        </div>
    </div>

    {{-- TAB NAVIGATION - Ultra Minimalist (Updated Labels) --}}
<div class="absolute bottom-0 left-0 right-0 bg-white border-t border-slate-100 z-20">
    <div class="container mx-auto px-6 md:px-10 lg:px-20">
        <div class="flex items-center gap-x-12">
            
            {{-- Tab: Petugas (Active) --}}
            <button class="relative py-5">
                <span class="text-[11px] font-black uppercase tracking-[0.2em] text-[#2D2B29]">
                    Petugas
                </span>
                {{-- Indikator Aktif Sangat Tipis --}}
                <div class="absolute bottom-0 left-0 right-0 h-[2px] bg-[#EBB843]"></div>
            </button>

            {{-- Tab: Rincian Jenis --}}
            <button class="group py-5">
                <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400 group-hover:text-[#2D2B29] transition-colors">
                    Rincian Jenis
                </span>
            </button>

            {{-- Tab: Uraian Kegiatan --}}
            <button class="group py-5">
                <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400 group-hover:text-[#2D2B29] transition-colors">
                    Uraian Kegiatan
                </span>
            </button>

            {{-- Tab: Keterangan --}}
            <button class="group py-5">
                <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400 group-hover:text-[#2D2B29] transition-colors">
                    Keterangan
                </span>
            </button>

        </div>
    </div>
</div>
</section>

{{-- MAIN CONTENT AREA - Uniformed Professional Style --}}
<main class="bg-[#F8FAFC] min-h-screen">
    
    {{-- Header Info Section --}}
    <div class="container mx-auto px-6 md:px-10 lg:px-20 pt-16">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-slate-200 pb-8">
            <div class="max-w-3xl">
                <p class="text-[13px] leading-relaxed text-slate-500 font-regular">
                    "Menyajikan statistik data hunian harian mencakup petugas piket, rincian jenis penghuni, serta uraian kegiatan harian secara transparan dan akuntabel."
                </p>
            </div>
            <div class="text-right">
                <span class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-1">Terakhir Diperbarui</span>
                <span class="text-sm font-black text-[#2D2B29]">21 Januari 2026</span>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 md:px-10 lg:px-20 py-12 space-y-24">
        
        {{-- 1. SECTION: DATA PETUGAS --}}
        <section id="petugas">
            <div class="flex items-center gap-4 mb-8">
                <h3 class="text-[11px] font-black uppercase tracking-[0.3em] text-[#2D2B29] border-l-4 border-[#EBB843] pl-4">Data Petugas Piket</h3>
                <div class="h-[1px] flex-grow bg-slate-100"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $petugas = [
                        ['label' => 'Karupam', 'nama' => 'DALIM PANDU M.', 'ket' => 'Hadir'],
                        ['label' => 'Wakarupam', 'nama' => 'HANID RAMI M.', 'ket' => 'Hadir'],
                        ['label' => 'Pintu Utama', 'nama' => 'FIDUNG & PAJI', 'ket' => 'Standby'],
                        ['label' => 'Anggota Jaga', 'nama' => 'RENO & SATRIA', 'ket' => 'Lengkap']
                    ];
                @endphp
                @foreach($petugas as $p)
                <div class="bg-white p-6 border border-slate-100 rounded-sm hover:shadow-md transition-shadow">
                    <p class="text-[9px] font-black uppercase tracking-widest text-slate-400 mb-2">{{ $p['label'] }}</p>
                    <p class="text-[13px] font-black text-[#2D2B29] mb-1 italic">{{ $p['nama'] }}</p>
                    <span class="text-[10px] font-bold text-[#EBB843] uppercase tracking-tighter">{{ $p['ket'] }}</span>
                </div>
                @endforeach
            </div>
        </section>

        {{-- 2. SECTION: RINCIAN JENIS --}}
        <section id="rincian-jenis">
            <div class="flex items-center gap-4 mb-8">
                <h3 class="text-[11px] font-black uppercase tracking-[0.3em] text-[#2D2B29] border-l-4 border-[#EBB843] pl-4">Rincian Jenis Penghuni</h3>
                <div class="h-[1px] flex-grow bg-slate-100"></div>
            </div>

            <div class="bg-white border border-slate-200 rounded-sm overflow-hidden shadow-sm">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-black uppercase tracking-widest text-slate-500">
                            <th class="px-6 py-5 text-left">Jenis Penghuni</th>
                            <th class="px-6 py-5 text-center">Tambah</th>
                            <th class="px-6 py-5 text-center bg-blue-50/50 text-blue-600">Isi</th>
                            <th class="px-6 py-5 text-center">Kurang</th>
                            <th class="px-6 py-5 text-center">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="text-[12px]">
                        @foreach(['TAHANAN (PRIA)' => 14, 'NARAPIDANA (PRIA)' => 96] as $jenis => $isi)
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-5 font-black text-[#2D2B29]">{{ $jenis }}</td>
                            <td class="px-6 py-5 text-center text-slate-300">-</td>
                            <td class="px-6 py-5 text-center font-black text-blue-600 bg-blue-50/30">{{ $isi }}</td>
                            <td class="px-6 py-5 text-center text-slate-300">-</td>
                            <td class="px-6 py-5 text-center font-black text-slate-900">{{ $isi }}</td>
                        </tr>
                        @endforeach
                        <tr class="bg-slate-900 text-white">
                            <td class="px-6 py-5 text-right font-black uppercase tracking-[0.2em] text-[10px]">Total Keseluruhan</td>
                            <td class="px-6 py-5 text-center">-</td>
                            <td class="px-6 py-5 text-center font-black text-[#EBB843] text-sm italic">110</td>
                            <td class="px-6 py-5 text-center">-</td>
                            <td class="px-6 py-5 text-center font-black text-[#EBB843] text-sm italic">110</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- 3. SECTION: URAIAN KEGIATAN --}}
        <section id="uraian-kegiatan">
            <div class="flex items-center gap-4 mb-8">
                <h3 class="text-[11px] font-black uppercase tracking-[0.3em] text-[#2D2B29] border-l-4 border-red-600 pl-4">Uraian Kegiatan Harian</h3>
                <div class="h-[1px] flex-grow bg-slate-100"></div>
            </div>

            <div class="bg-white border border-slate-200 rounded-sm overflow-hidden shadow-sm text-[12px]">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-black uppercase tracking-widest text-slate-500">
                            <th class="px-6 py-5 text-left w-16">NO</th>
                            <th class="px-6 py-5 text-left">Uraian Kegiatan</th>
                            <th class="px-6 py-5 text-center">Jumlah</th>
                            <th class="px-6 py-5 text-center">Keluar</th>
                            <th class="px-6 py-5 text-center">Masuk</th>
                            <th class="px-6 py-5 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-6 font-bold text-slate-400">01.</td>
                            <td class="px-6 py-6 font-black text-[#2D2B29] uppercase tracking-tight">Sidang Pengadilan Kejaksaan</td>
                            <td class="px-6 py-6 text-center">
                                <span class="w-8 h-8 rounded-full border-2 border-slate-900 inline-flex items-center justify-center font-black">1</span>
                            </td>
                            <td class="px-6 py-6 text-center font-black text-red-600 bg-red-50/20">10.55</td>
                            <td class="px-6 py-6 text-center font-black text-green-600 bg-green-50/20">14.25</td>
                            <td class="px-6 py-6 font-black text-slate-400 uppercase italic tracking-tighter">Sidang Offline</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- 4. SECTION: KETERANGAN --}}
        <section id="keterangan" class="pb-24">
            <div class="flex items-center gap-4 mb-8">
                <h3 class="text-[11px] font-black uppercase tracking-[0.3em] text-[#2D2B29] border-l-4 border-slate-400 pl-4">Keterangan Tambahan</h3>
                <div class="h-[1px] flex-grow bg-slate-100"></div>
            </div>

            <div class="bg-white p-8 border border-slate-200 rounded-sm italic">
                <div class="flex gap-6 items-start">
                    <span class="w-8 h-8 rounded-full bg-slate-900 text-white flex items-center justify-center text-[11px] font-black flex-none">1</span>
                    <p class="text-[13px] text-slate-600 leading-relaxed font-medium">
                        "1 Orang Tahanan atas nama <span class="text-[#2D2B29] font-black not-italic">Danar Sugiarto</span> sedang melaksanakan Sidang Offline dengan pengawalan dari pihak <span class="text-[#2D2B29] font-black not-italic">Kejari Kebumen</span>."
                    </p>
                </div>
            </div>
        </section>

    </div>
</main>