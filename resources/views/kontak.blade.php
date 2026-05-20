@extends('layouts.app')

@section('content')
    {{-- HERO SECTION --}}
    <section class="relative h-[40vh] flex items-center bg-[#2D2B29] overflow-hidden">
        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            <span class="text-[#EBB843] text-xs font-black uppercase tracking-[0.5em] mb-4 block">Hubungi Kami</span>
            <h1 class="text-4xl md:text-6xl text-white font-black uppercase tracking-tighter">
                Kontak & <br><span class="text-white/20">Lokasi Rutan</span>
            </h1>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="container mx-auto px-6 lg:px-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
                
                {{-- KIRI: INFO KONTAK --}}
                <div class="lg:col-span-4 space-y-12">
                    <div>
                        <h3 class="text-[10px] font-black uppercase tracking-[0.3em] text-[#EBB843] mb-6">Alamat Kantor</h3>
                        <p class="text-slate-600 leading-relaxed font-roboto">
                            Jl. Dr. Cipto No. 62, <br>
                            Kel. Sarirejo, Kec. Semarang Timur, <br>
                            Kota Semarang, Jawa Tengah 50125
                        </p>
                    </div>

                    <div>
                        <h3 class="text-[10px] font-black uppercase tracking-[0.3em] text-[#EBB843] mb-6">Saluran Komunikasi</h3>
                        <div class="space-y-4">
                            <div class="flex items-center gap-4 group">
                                <div class="w-10 h-10 bg-slate-50 flex items-center justify-center text-[#2D2B29] group-hover:bg-[#EBB843] transition-colors">
                                    <i class="fa-solid fa-phone-volume text-sm"></i>
                                </div>
                                <span class="text-sm font-bold text-slate-700">021-5255733</span>
                            </div>
                            <div class="flex items-center gap-4 group">
                                <div class="w-10 h-10 bg-slate-50 flex items-center justify-center text-[#2D2B29] group-hover:bg-[#EBB843] transition-colors">
                                    <i class="fa-solid fa-envelope-open-text text-sm"></i>
                                </div>
                                <span class="text-sm font-bold text-slate-700">rusarang@gmail.com</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-8 bg-[#2D2B29] text-white">
                        <h3 class="text-[#EBB843] text-[10px] font-black uppercase tracking-widest mb-4">Jam Pelayanan</h3>
                        <p class="text-xs leading-relaxed text-white/60 font-roboto">
                            Senin - Kamis: 08:00 - 15:00 WIB <br>
                            Jumat: 08:00 - 15:30 WIB <br>
                            Sabtu - Minggu: Tutup (Kecuali Jadwal Kunjungan)
                        </p>
                    </div>
                </div>

                {{-- KANAN: GOOGLE MAPS --}}
                <div class="lg:col-span-8">
                    <div class="w-full h-[500px] bg-slate-100 grayscale hover:grayscale-0 transition-all duration-700 border border-slate-200 shadow-2xl overflow-hidden relative group">
                        {{-- EMBED GOOGLE MAPS (Ganti Link Src jika perlu lokasi spesifik) --}}
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.226038481488!2d110.43048597587654!3d-6.982635993018261!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708cb70a1e649d%3A0x6b4c3e382b6b3e3e!2sRutan%20Kelas%20I%20Semarang!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                            class="w-full h-full border-0" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                        
                        {{-- Overlay Button --}}
                        <div class="absolute bottom-6 right-6 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="https://maps.app.goo.gl/..." target="_blank" class="bg-[#EBB843] text-[#2D2B29] px-6 py-3 text-[10px] font-black uppercase tracking-widest flex items-center gap-2 shadow-xl">
                                <i class="fa-solid fa-location-arrow"></i> Petunjuk Arah
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection