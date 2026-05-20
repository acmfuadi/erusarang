{{-- ======================================================================
     FOOTER SECTION: E-RUSARANG PROFESSIONAL & CLEAN (FINAL VERSION)
     ====================================================================== --}}
<footer class="bg-[#2D2B29] pt-16 md:pt-20 pb-10 font-roboto text-white relative">
    {{-- Garis Aksen Emas di Puncak Footer --}}
    <div class="absolute top-0 left-0 w-full h-[3px] bg-[#EBB843]"></div>

    <div class="container mx-auto px-6 lg:px-24">
        
        {{-- 1. BRAND & ADDRESS SECTION --}}
        <div class="mb-12 md:mb-16 text-center md:text-left">
            {{-- Logo Instansi (Proporsi Seimbang) --}}
            <div class="flex items-center justify-center md:justify-start gap-5 md:gap-8 mb-8 opacity-95">
                {{-- Logo Kemenimipas --}}
                <img src="{{ asset('assets/img/logo-kemenimipas.png') }}" 
                     class="h-12 md:h-14 w-auto object-contain" alt="Logo Kemenimipas">
                
                <div class="w-[1px] h-8 md:h-10 bg-white/10"></div>
                
                {{-- Logo Pemasyarakatan (Sedikit lebih tinggi tanpa scale paksaan) --}}
                <img src="{{ asset('assets/img/logo-pemasyarakatan.png') }}" 
                     class="h-14 md:h-16 w-auto object-contain" alt="Logo Pemasyarakatan">
            </div>
            
            {{-- Nama Instansi (All White) --}}
            <h2 class="text-xl md:text-2xl font-bold text-white leading-tight mb-4 uppercase tracking-[0.05em] font-roboto">
                Rumah Tahanan Negara<br>
                <span class="text-white">Kelas I Semarang</span>
            </h2>
            
            <p class="text-white/40 font-light text-xs md:text-sm tracking-wide max-w-md mx-auto md:ml-0">
                Jl. Dr. Cipto No. 62, Kota Semarang,<br class="md:hidden"> Jawa Tengah 50125
            </p>
        </div>

        {{-- 2. CONTACT & SOCIAL SECTION --}}
        <div class="flex flex-col md:flex-row justify-between items-center md:items-end gap-10 mb-12">
            {{-- Kontak Informasi --}}
            <div class="flex flex-col sm:flex-row gap-6 md:gap-12 w-full md:w-auto">
                <div class="flex items-center justify-center md:justify-start gap-4">
                    <span class="text-white/30 text-[8px] md:text-[9px] font-black uppercase tracking-[0.3em]">Telp:</span>
                    <span class="text-sm font-light tracking-widest text-white/80 italic">082324150260</span>
                </div>
                <div class="flex items-center justify-center md:justify-start gap-4">
                    <span class="text-white/30 text-[8px] md:text-[9px] font-black uppercase tracking-[0.3em]">Email:</span>
                    <span class="text-sm font-light tracking-widest text-white/80 italic lowercase">rutansemarang@gmail.com</span>
                </div>
            </div>

            {{-- Media Sosial & Links --}}
            <div class="flex flex-col items-center md:items-end gap-6 w-full md:w-auto">
                <div class="grid grid-cols-5 gap-2">
                    @php
                        $socials = [
                            ['icon' => 'fa-facebook-f', 'link' => 'https://web.facebook.com/people/Rutan-Semarang/61564291190598/#'],
                            ['icon' => 'fa-x-twitter', 'link' => '#'],
                            ['icon' => 'fa-instagram', 'link' => 'https://www.instagram.com/rutan_semarang/'],
                            ['icon' => 'fa-tiktok', 'link' => 'https://www.tiktok.com/@rutansemarang'],
                            ['icon' => 'fa-youtube', 'link' => 'https://www.youtube.com/@rutansemarang']
                        ];
                    @endphp
                    @foreach($socials as $social)
                    <a href="{{ $social['link'] }}" target="_blank" rel="noopener" class="w-10 h-10 flex items-center justify-center bg-white/5 border border-white/5 text-white/40 hover:bg-[#EBB843] hover:text-[#2D2B29] transition-all duration-500">
                        <i class="fa-brands {{ $social['icon'] }} text-sm"></i>
                    </a>
                    @endforeach
                </div>

                {{-- Link Legal & Kontak --}}
                <div class="flex gap-6 text-[9px] font-black uppercase tracking-[0.3em] text-white/30">
                    <a href="{{ route('kontak') }}" class="hover:text-[#EBB843] transition-colors">Kontak</a>
                    <a href="{{ route('prasyarat') }}" class="hover:text-[#EBB843] transition-colors">Prasyarat</a>
                    <a href="{{ route('privasi') }}" class="hover:text-[#EBB843] transition-colors">Privasi</a>
                </div>
            </div>
        </div>

        {{-- 3. COPYRIGHT AREA --}}
        <div class="pt-8 border-t border-white/5">
            <div class="text-center">
                <p class="text-[8px] md:text-[9px] text-white/20 font-bold tracking-[0.2em] md:tracking-[0.3em] uppercase">
                    {{-- Simbol © sebagai Secret Link ke Instagram Pengembang --}}
                    <a href="https://www.instagram.com/acmfuadi/" target="_blank" rel="noopener" class="hover:text-[#EBB843] transition-colors focus:outline-none">&copy;</a> 
                    2026 <span class="text-white/40">Rutan Kelas I Semarang</span> - Hak Cipta Dilindungi
                </p>
            </div>
        </div>
    </div>
</footer>