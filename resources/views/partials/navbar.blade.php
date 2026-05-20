{{-- ======================================================================
     NAVBAR SECTION: DYNAMIC E-RUSARANG (CONNECTED TO FILAMENT)
     ====================================================================== --}}
<nav x-data="{ mobileMenuOpen: false, showSiap: false, openMenu: null }" 
     class="bg-white sticky top-0 z-[110] border-b border-slate-100 shadow-sm font-roboto">
    
    <div class="container mx-auto px-6 lg:px-16 flex justify-between items-center py-3 md:py-0">
        
        {{-- Branding Area --}}
        <div class="flex-shrink-0">
            <a href="{{ route('home') }}" class="flex items-center gap-3 md:gap-4 py-4 focus:outline-none group">
                <div class="h-12 w-12 md:h-14 md:w-14 flex items-center justify-center transition-transform duration-500 group-hover:scale-105">
                    <img src="{{ asset('assets/img/logo-rusarang.png') }}" alt="Logo" class="h-full w-auto object-contain">
                </div>
                <div class="flex flex-col justify-center text-left">
                    <h1 class="text-xl md:text-2xl tracking-tighter text-[#2D2B29] leading-none font-tech italic uppercase">
                        <span class="font-[1000]">E-RUSARANG</span><span class="text-[#EBB843] font-[1000] ml-0.5">_</span>
                    </h1>
                    <span class="text-[8px] md:text-[9px] font-bold text-slate-500 tracking-[0.15em] mt-1.5 uppercase leading-none">
                        Rutan Kelas I <span class="text-slate-400 font-medium">Semarang</span>
                    </span>
                </div>
            </a>
        </div>

        {{-- Group Navigasi Desktop (DINAMIS) --}}
        <div class="hidden lg:flex items-center ml-auto">
            <div class="flex items-center gap-7 pr-8 border-r border-slate-100">
                
                {{-- LOOPING MENU UTAMA DARI FILAMENT --}}
                @foreach($navbar_menus as $menu)
                    <div class="relative group" 
                         @mouseenter="openMenu = '{{ $menu->id }}'" 
                         @mouseleave="openMenu = null">
                        
                        <a href="{{ $menu->url }}" class="flex items-center gap-1.5 text-[13px] font-semibold text-slate-700 hover:text-[#EBB843] py-8 transition-colors uppercase focus:outline-none">
                            {{ $menu->label }}
                            @if($menu->children->count() > 0)
                                <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-300" 
                                   :class="openMenu === '{{ $menu->id }}' ? 'rotate-180' : ''"></i>
                            @endif
                        </a>

                        {{-- DROPDOWN SUBMENU DINAMIS --}}
                        @if($menu->children->count() > 0)
                            <div x-show="openMenu === '{{ $menu->id }}'" 
                                 x-transition:enter="transition opacity duration-200 ease-out"
                                 x-transition:enter-start="opacity-0 translate-y-2"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition opacity duration-150 ease-in"
                                 class="absolute left-0 w-64 bg-white border border-slate-100 shadow-xl py-4 z-[120]" 
                                 x-cloak>
                                <div class="flex flex-col">
                                    @foreach($menu->children as $submenu)
                                        <a href="{{ $submenu->url }}" class="px-6 py-2.5 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-[#EBB843] transition-all border-l-2 border-transparent hover:border-[#EBB843] uppercase tracking-wider">
                                            {{ $submenu->label }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach

                {{-- SEARCH BUTTON --}}
                <button type="button" class="text-slate-400 hover:text-[#EBB843] p-2 ml-2 transition-colors">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </button>
            </div>

            {{-- Tombol SIAP --}}
            <div class="flex items-center pl-10">
                <button @click="showSiap = true; document.body.style.overflow = 'hidden'" 
                   class="flex items-center justify-center w-32 h-11 border-2 border-[#2D2B29] group hover:bg-[#EBB843] hover:border-[#EBB843] transition-all duration-300">
                    <span class="font-roboto italic font-black text-xl text-[#2D2B29] group-hover:text-white uppercase leading-none transition-colors duration-300">SIAP</span>
                </button>
            </div>
        </div>

        {{-- Mobile Toggle --}}
        <div class="lg:hidden">
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-[#2D2B29] p-2">
                <i class="fa-solid" :class="mobileMenuOpen ? 'fa-xmark' : 'fa-bars-staggered'"></i>
            </button>
        </div>
    </div>

    {{-- INTERFACE SIAP FULL SCREEN --}}
    <template x-teleport="body">
        <div x-show="showSiap" 
             x-transition:enter="transition opacity duration-200"
             x-transition:leave="transition opacity duration-150"
             class="fixed inset-0 z-[300] bg-[#2D2B29] flex flex-col p-8 md:p-20"
             x-cloak>
            
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('assets/img/logo-rusarang.png') }}" class="h-10 w-auto brightness-0 invert opacity-50">
                    <span class="text-[#EBB843] font-black italic text-2xl uppercase">SIAP_</span>
                </div>
                <button @click="showSiap = false; document.body.style.overflow = 'auto'" 
                        class="text-white hover:text-[#EBB843] transition-colors flex items-center gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-widest">Tutup</span>
                    <i class="fa-solid fa-xmark text-2xl"></i>
                </button>
            </div>

            <div class="flex-1 flex items-center">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-20 gap-y-12 w-full max-w-5xl">
                    <a href="#" @click="$dispatch('open-verify-modal'); showSiap = false; document.body.style.overflow = 'auto'" class="group border-l border-white/10 pl-8 py-2 hover:border-[#EBB843] transition-all">
                        <h3 class="text-3xl font-black text-white uppercase group-hover:text-[#EBB843] transition-colors">Kunjungan</h3>
                        <p class="text-white/30 text-[10px] uppercase tracking-[0.2em] mt-2">Pendaftaran kunjungan online & offline</p>
                    </a>
                    <a href="{{ route('layanan.integrasi') }}" @click="showSiap = false; document.body.style.overflow = 'auto'" class="group border-l border-white/10 pl-8 py-2 hover:border-[#EBB843] transition-all">
                        <h3 class="text-3xl font-black text-white uppercase group-hover:text-[#EBB843] transition-colors">Integrasi</h3>
                        <p class="text-white/30 text-[10px] uppercase tracking-[0.2em] mt-2">Layanan pengajuan PB, CB, dan CMB</p>
                    </a>
                </div>
            </div>

            <div class="text-[10px] font-bold text-white/10 uppercase tracking-[0.4em] border-t border-white/5 pt-8">
                Rutan Kelas I Semarang Ecosystem © 2026
            </div>
        </div>
    </template>
</nav>