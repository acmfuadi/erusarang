@extends('layouts.app')

@section('content')

{{-- HERO SECTION --}}
<section class="relative h-[40vh] flex items-center bg-[#2D2B29] overflow-hidden">
    <div class="container mx-auto px-6 lg:px-20 relative z-10">
        <span class="text-[#EBB843] text-xs font-black uppercase tracking-[0.5em] mb-4 block">Suara Anda</span>
        <h1 class="text-3xl md:text-5xl text-white font-black uppercase tracking-tighter leading-none">
            Layanan <br><span class="text-white/20">Pengaduan</span>
        </h1>
    </div>
</section>

{{-- BREADCRUMBS --}}
<div class="bg-white border-b border-slate-100 py-4">
    <div class="container mx-auto px-6 lg:px-20 text-[10px] font-bold uppercase tracking-widest text-slate-400">
        <a href="/" class="hover:text-[#2D2B29]">Beranda</a> 
        <span class="mx-3 opacity-30">/</span> 
        <span class="text-[#2D2B29]">Layanan</span> 
        <span class="mx-3 opacity-30">/</span> 
        <span class="text-[#EBB843]">Layanan Pengaduan</span>
    </div>
</div>

<section class="pt-16 pb-24 bg-slate-50 overflow-visible">
    <div class="container mx-auto px-6 lg:px-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
            
            <div class="lg:col-span-7">
                {{-- STATUS MESSAGES --}}
                @if(session('success'))
                    <div class="mb-8 p-4 bg-[#2D2B29] text-[#EBB843] text-[10px] font-black uppercase tracking-widest shadow-lg flex items-center gap-3">
                        <i class="fa-solid fa-check-double text-lg"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-8 p-4 bg-red-600 text-white text-[10px] font-black uppercase tracking-widest shadow-lg">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="max-w-2xl mb-12">
                    <h2 class="text-2xl md:text-3xl text-[#2D2B29] leading-none uppercase tracking-wider mb-4 font-black">Formulir Pengaduan</h2>
                    <p class="text-slate-600 leading-relaxed text-sm">Sampaikan keluhan Anda secara aman. Kami menjamin kerahasiaan identitas pelapor.</p>
                </div>

                <form action="{{ route('layanan.pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    
                    <div class="space-y-4">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 pb-2">Tentang Anda</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="text" name="nama_pelapor" value="{{ old('nama_pelapor') }}" class="w-full bg-white border border-slate-200 px-4 py-3 text-sm font-medium focus:border-[#EBB843] focus:outline-none" placeholder="Nama Lengkap (Bisa Anonim)">
                            <input type="tel" name="whatsapp" value="{{ old('whatsapp') }}" required class="w-full bg-white border border-slate-200 px-4 py-3 text-sm font-medium focus:border-[#EBB843] focus:outline-none" placeholder="Nomor WhatsApp *">
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 pb-2">Detail Laporan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <select name="kategori" required class="w-full bg-white border border-slate-200 px-4 py-3 text-sm font-medium focus:border-[#EBB843] focus:outline-none">
                                <option value="" disabled selected>Pilih Jenis Laporan</option>
                                <option value="pungli" {{ old('kategori') == 'pungli' ? 'selected' : '' }}>Pungutan Liar (Pungli)</option>
                                <option value="pelayanan" {{ old('kategori') == 'pelayanan' ? 'selected' : '' }}>Pelayanan Kurang Memuaskan</option>
                                <option value="disiplin" {{ old('kategori') == 'disiplin' ? 'selected' : '' }}>Pegawai Tidak Sopan</option>
                            </select>
                            <input type="date" name="waktu_kejadian" value="{{ old('waktu_kejadian') }}" required class="w-full bg-white border border-slate-200 px-4 py-3 text-sm font-medium focus:border-[#EBB843] focus:outline-none">
                        </div>
                        <input type="text" name="lokasi" value="{{ old('lokasi') }}" required class="w-full bg-white border border-slate-200 px-4 py-3 text-sm font-medium focus:border-[#EBB843] focus:outline-none" placeholder="Lokasi Kejadian *">
                        <textarea name="isi_laporan" rows="4" required class="w-full bg-white border border-slate-200 px-4 py-3 text-sm font-medium focus:border-[#EBB843] focus:outline-none" placeholder="Kronologi kejadian... *">{{ old('isi_laporan') }}</textarea>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 pb-2">Lampiran Bukti</h3>
                        <div class="bg-white border border-slate-200 p-4">
                            <input type="file" name="lampiran" class="text-[10px] cursor-pointer w-full">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="bg-[#2D2B29] text-white text-[10px] font-black uppercase tracking-[0.2em] px-12 py-4 hover:bg-[#EBB843] hover:text-[#2D2B29] transition-all">
                            Kirim Laporan
                        </button>
                    </div>
                </form>
            </div>

            {{-- KANAL RESMI (SISI KANAN) --}}
            <div class="lg:col-span-5 sticky top-10">
                <div class="relative min-h-[500px]">
                    <div class="absolute top-0 left-0 right-0 h-[540px] bg-[#EBB843] z-10 shadow-xl"></div>
                    <div class="absolute top-10 left-12 z-40">
                        <h2 class="text-2xl text-white font-black uppercase tracking-wider">Kanal Resmi</h2>
                    </div>
                    <div class="absolute top-24 left-12 -right-8 bg-white z-50 shadow-2xl p-8 space-y-4 border-b-4 border-[#2D2B29]">
                        <div class="flex items-center gap-4 p-4 border border-slate-50">
                            <i class="fa-solid fa-bullhorn text-red-600 text-xl"></i>
                            <div>
                                <span class="font-black text-[#2D2B29] text-sm block uppercase">SP4N LAPOR!</span>
                                <p class="text-[10px] text-slate-500">Layanan Aspirasi Nasional</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 p-4 border border-slate-50">
                            <i class="fa-brands fa-whatsapp text-green-500 text-xl"></i>
                            <div>
                                <span class="font-black text-[#2D2B29] text-sm block uppercase">0823 2415 0260</span>
                                <p class="text-[10px] text-slate-500">WhatsApp Pengaduan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- MEKANISME --}}
<section class="pb-24 pt-20 bg-white">
    <div class="container mx-auto px-6 lg:px-20 text-center">
        <h2 class="text-2xl text-[#2D2B29] uppercase tracking-wider mb-16 font-black">Mekanisme Penanganan</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-8">
            @php
                $steps = [
                    ['icon' => 'fa-file-signature', 't' => 'Penerimaan'],
                    ['icon' => 'fa-list-check', 't' => 'Verifikasi'],
                    ['icon' => 'fa-magnifying-glass-chart', 't' => 'Telaah'],
                    ['icon' => 'fa-user-secret', 't' => 'Investigasi'],
                    ['icon' => 'fa-circle-check', 't' => 'Selesai']
                ];
            @endphp
            @foreach($steps as $s)
            <div class="flex flex-col items-center group">
                <div class="w-16 h-16 bg-[#EBB843] text-white rounded-full flex items-center justify-center mb-4 group-hover:bg-[#2D2B29] transition-all">
                    <i class="fa-solid {{ $s['icon'] }} text-xl"></i>
                </div>
                <h4 class="text-[10px] font-black uppercase tracking-widest">{{ $s['t'] }}</h4>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection