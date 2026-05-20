@extends('layouts.app')

@section('content')
    {{-- HERO SECTION --}}
    <section class="relative h-[40vh] flex items-center bg-[#2D2B29] overflow-hidden">
        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            <span class="text-[#EBB843] text-xs font-black uppercase tracking-[0.5em] mb-4 block">Pelayanan Publik</span>
            <h1 class="text-4xl md:text-6xl text-white font-black uppercase tracking-tighter">
                Layanan <br><span class="text-white/20">Kunjungan</span>
            </h1>
        </div>
    </section>

    {{-- BREADCRUMBS --}}
    <div class="bg-slate-50 border-b border-slate-100 py-4">
        <div class="container mx-auto px-6 lg:px-20 text-[10px] font-bold uppercase tracking-widest text-slate-400">
            <a href="/" class="hover:text-[#2D2B29]">Beranda</a> 
            <span class="mx-3">/</span> <span class="text-[#2D2B29]">Layanan</span> 
            <span class="mx-3">/</span> <span class="text-[#EBB843]">Layanan Kunjungan</span>
        </div>
    </div>

    <section class="py-20 bg-white">
        <div class="container mx-auto px-6 lg:px-20">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
                
                {{-- SISI KIRI: JADWAL & PERSYARATAN --}}
                <div class="lg:col-span-8">
                    {{-- JADWAL --}}
                    <div class="mb-16">
                        <h2 class="text-2xl font-black text-[#2D2B29] uppercase tracking-tighter mb-8 flex items-center gap-4">
                            <span class="bg-[#EBB843] text-white px-3 py-1 text-sm">01</span> Jadwal Kunjungan
                        </h2>
                        <div class="overflow-hidden border border-slate-100 shadow-sm">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-100">
                                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Hari</th>
                                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Waktu</th>
                                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Kategori</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm">
                                    <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
                                        <td class="px-6 py-4 font-bold text-[#2D2B29]">Senin & Rabu</td>
                                        <td class="px-6 py-4 text-slate-600">09:00 - 11:30 WIB</td>
                                        <td class="px-6 py-4"><span class="bg-blue-100 text-blue-700 px-3 py-1 text-[10px] font-bold uppercase tracking-widest">Tahanan</span></td>
                                    </tr>
                                    <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
                                        <td class="px-6 py-4 font-bold text-[#2D2B29]">Selasa & Kamis</td>
                                        <td class="px-6 py-4 text-slate-600">09:00 - 11:30 WIB</td>
                                        <td class="px-6 py-4"><span class="bg-green-100 text-green-700 px-3 py-1 text-[10px] font-bold uppercase tracking-widest">Narapidana</span></td>
                                    </tr>
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-6 py-4 font-bold text-[#2D2B29]">Sabtu</td>
                                        <td class="px-6 py-4 text-slate-600">08:30 - 11:00 WIB</td>
                                        <td class="px-6 py-4"><span class="bg-amber-100 text-amber-700 px-3 py-1 text-[10px] font-bold uppercase tracking-widest">Khusus Titipan Barang</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- ALUR KUNJUNGAN --}}
                    <div class="mb-16">
                        <h2 class="text-2xl font-black text-[#2D2B29] uppercase tracking-tighter mb-8 flex items-center gap-4">
                            <span class="bg-[#2D2B29] text-white px-3 py-1 text-sm">02</span> Alur Pendaftaran
                        </h2>
                        
                        <div class="space-y-6 mt-8">
                            @php
                                $alurs = [
                                    ['step' => 'Ambil Nomor Antrian', 'desc' => 'Pengunjung mengambil nomor antrian di mesin yang telah disediakan di area depan.'],
                                    ['step' => 'Pendaftaran & Verifikasi', 'desc' => 'Menyerahkan kartu identitas asli (KTP/SIM) dan surat izin kunjungan kepada petugas loket.'],
                                    ['step' => 'Pemeriksaan Barang & Badan', 'desc' => 'Melewati pemeriksaan X-Ray untuk barang bawaan dan body checking di area portir.'],
                                    ['step' => 'Masuk Ruang Kunjungan', 'desc' => 'Menunggu panggilan petugas untuk memasuki area pertemuan sesuai dengan nomor antrian.'],
                                ];
                            @endphp
                            @foreach($alurs as $index => $alur)
                            <div class="flex gap-6 group">
                                <div class="flex-shrink-0 w-12 h-12 rounded-full border-2 border-slate-100 flex items-center justify-center font-black text-slate-300 group-hover:border-[#EBB843] group-hover:text-[#EBB843] transition-all">
                                    {{ $index + 1 }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-[#2D2B29] uppercase text-sm mb-1">{{ $alur['step'] }}</h4>
                                    <p class="text-xs text-slate-500 leading-relaxed">{{ $alur['desc'] }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- SISI KANAN: SYARAT & KETENTUAN (STICKY) --}}
                <div class="lg:col-span-4">
                    <div class="sticky top-32 space-y-8">
                        <div class="bg-[#2D2B29] p-8 text-white">
                            <h3 class="text-[#EBB843] font-black uppercase tracking-widest text-xs mb-6 border-b border-white/10 pb-4">Persyaratan Wajib</h3>
                            <ul class="space-y-4">
                                <li class="flex gap-3 items-start text-xs leading-relaxed">
                                    <i class="fa-solid fa-check text-[#EBB843] mt-1"></i>
                                    <span>Membawa KTP asli atau dokumen identitas resmi lainnya.</span>
                                </li>
                                <li class="flex gap-3 items-start text-xs leading-relaxed text-white/60">
                                    <i class="fa-solid fa-check text-[#EBB843] mt-1"></i>
                                    <span>Berpakaian rapi dan sopan (Dilarang memakai kaos oblong & celana pendek).</span>
                                </li>
                                <li class="flex gap-3 items-start text-xs leading-relaxed text-white/60">
                                    <i class="fa-solid fa-check text-[#EBB843] mt-1"></i>
                                    <span>Tahanan wajib membawa Surat Izin Kunjungan dari Pihak Penahan.</span>
                                </li>
                            </ul>
                        </div>

                        <div class="bg-red-50 p-8 border border-red-100">
                            <h3 class="text-red-700 font-black uppercase tracking-widest text-[10px] mb-4">Barang Terlarang</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="text-center p-3 bg-white border border-red-100 rounded">
                                    <i class="fa-solid fa-mobile-screen text-red-400 mb-2"></i>
                                    <p class="text-[9px] font-bold text-red-800 uppercase">Handphone</p>
                                </div>
                                <div class="text-center p-3 bg-white border border-red-100 rounded">
                                    <i class="fa-solid fa-pills text-red-400 mb-2"></i>
                                    <p class="text-[9px] font-bold text-red-800 uppercase">Narkoba</p>
                                </div>
                                <div class="text-center p-3 bg-white border border-red-100 rounded">
                                    <i class="fa-solid fa-gun text-red-400 mb-2"></i>
                                    <p class="text-[9px] font-bold text-red-800 uppercase">Senjata</p>
                                </div>
                                <div class="text-center p-3 bg-white border border-red-100 rounded">
                                    <i class="fa-solid fa-bottle-vial text-red-400 mb-2"></i>
                                    <p class="text-[9px] font-bold text-red-800 uppercase">Miras</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection