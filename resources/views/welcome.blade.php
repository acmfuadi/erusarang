<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-RUSARANG — Rutan Kelas I Semarang</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&family=Share+Tech&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'roboto': ['Roboto', 'sans-serif'],
                        'tech': ['Share Tech', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        
        /* Animasi Running Text */
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: inline-flex;
            animation: marquee 40s linear infinite;
            min-width: 200%;
        }
        .animate-marquee:hover { animation-play-state: paused; }
    </style>
</head>
<body class="font-roboto bg-white text-slate-900">

    <header class="w-full z-[100]">
        
        <div class="bg-[#2D2B29] text-white py-2.5 overflow-hidden">
            <div class="container mx-auto px-6 flex items-center">
                <div class="flex items-center shrink-0 mr-8">
                    <span class="text-[11px] font-light uppercase tracking-[0.3em] text-[#EBB843]">Pemberitahuan</span>
                    <span class="mx-4 text-white/20 font-light">|</span>
                </div>

                <div class="relative flex overflow-x-hidden">
                    <div class="animate-marquee whitespace-nowrap flex items-center gap-12">
                        <span class="text-[13px] font-normal tracking-wide text-white/90">
                            {{ $announcement->content ?? 'Selamat datang di portal resmi Rutan Kelas I Semarang — Zona Integritas menuju Wilayah Bebas dari Korupsi (WBK)' }}
                        </span>
                        <span class="text-[#EBB843] opacity-40">•</span>
                        <span class="text-[13px] font-normal tracking-wide text-white/90">
                            Layanan kunjungan tatap muka terbatas tersedia sesuai dengan jadwal yang telah ditentukan.
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <nav class="bg-white sticky top-0 z-[110] border-b border-slate-100 shadow-sm py-3">
            <div class="container mx-auto px-6 md:px-12 flex justify-between items-center">
                
                <div class="flex items-center gap-4">
                    <div class="h-12 w-12 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="h-full w-auto object-contain">
                    </div>

                    <div class="flex flex-col justify-center">
                        <h1 class="text-2xl font-bold tracking-normal text-slate-900 leading-none font-tech italic">
                            <span class="font-[900] antialiased">E-RUSARANG</span><span class="text-[#EBB843] font-black ml-0.5">_</span>
                        </h1>
                        <span class="text-[9px] font-bold text-slate-500 tracking-[0.15em] mt-1.5 uppercase">
                            Rutan Kelas I <span class="text-slate-400 font-medium">Semarang</span>
                        </span>
                    </div>
                </div>

                <div class="hidden lg:flex items-center gap-10 ml-auto pr-8" x-data="{ openMenu: null }">
    
    <div class="relative" @mouseenter="openMenu = 'profil'" @mouseleave="openMenu = null">
        <button class="flex items-center gap-1 text-[15px] font-medium text-slate-600 hover:text-[#EBB843] transition-colors duration-300 font-roboto tracking-wide py-4">
            Profil <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-300" :class="openMenu === 'profil' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'profil'" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             class="absolute left-0 w-56 bg-white border border-slate-100 shadow-xl rounded-sm z-[120] py-2" x-cloak>
            <a href="#" class="block px-6 py-3 text-[13px] font-medium text-slate-500 hover:bg-slate-50 hover:text-[#EBB843] transition-all">Sejarah</a>
            <a href="#" class="block px-6 py-3 text-[13px] font-medium text-slate-500 hover:bg-slate-50 hover:text-[#EBB843] transition-all">Visi Misi</a>
            <a href="#" class="block px-6 py-3 text-[13px] font-medium text-slate-500 hover:bg-slate-50 hover:text-[#EBB843] transition-all">Struktur Organisasi</a>
        </div>
    </div>

    <div class="relative" @mouseenter="openMenu = 'layanan'" @mouseleave="openMenu = null">
        <button class="flex items-center gap-1 text-[15px] font-medium text-slate-600 hover:text-[#EBB843] transition-colors duration-300 font-roboto tracking-wide py-4">
            Layanan <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-300" :class="openMenu === 'layanan' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'layanan'" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="absolute left-0 w-56 bg-white border border-slate-100 shadow-xl rounded-sm z-[120] py-2" x-cloak>
            <a href="#" class="block px-6 py-3 text-[13px] font-medium text-slate-500 hover:bg-slate-50 hover:text-[#EBB843] transition-all">Bantuan Hukum</a>
        </div>
    </div>

    <div class="relative" @mouseenter="openMenu = 'pembinaan'" @mouseleave="openMenu = null">
        <button class="flex items-center gap-1 text-[15px] font-medium text-slate-600 hover:text-[#EBB843] transition-colors duration-300 font-roboto tracking-wide py-4">
            Pembinaan <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-300" :class="openMenu === 'pembinaan' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'pembinaan'" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="absolute left-0 w-56 bg-white border border-slate-100 shadow-xl rounded-sm z-[120] py-2" x-cloak>
            <a href="#" class="block px-6 py-3 text-[13px] font-medium text-slate-500 hover:bg-slate-50 hover:text-[#EBB843] transition-all">Kemandirian</a>
            <a href="#" class="block px-6 py-3 text-[13px] font-medium text-slate-500 hover:bg-slate-50 hover:text-[#EBB843] transition-all">Kepribadian</a>
        </div>
    </div>

    <a href="#" class="text-[15px] font-medium text-slate-600 hover:text-[#EBB843] transition-colors duration-300 font-roboto tracking-wide py-4">
        Berita
    </a>

    <a href="#" class="text-[15px] font-medium text-slate-600 hover:text-[#EBB843] transition-colors duration-300 font-roboto tracking-wide py-4">
        Pengaduan
    </a>

</div>

                <div class="flex items-center">
                    <button class="text-slate-400 hover:text-[#EBB843] transition-all p-2">
                        <i class="fa-solid fa-magnifying-glass text-lg"></i>
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <section class="relative h-[400px] md:h-[600px] bg-white overflow-hidden shadow-sm font-roboto" x-data="{ active: 0, total: {{ count($sliders) }} }">
    
    @foreach($sliders as $index => $slider)
    <div class="absolute inset-0 w-full h-full" 
         x-show="active === {{ $index }}" 
         x-transition:enter="transition ease-out duration-1000" 
         x-transition:enter-start="opacity-0 scale-105" 
         x-transition:enter-end="opacity-100 scale-100" 
         x-transition:leave="transition ease-in duration-500" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0">
        
        <div class="absolute inset-0">
            <img src="{{ asset('storage/' . $slider->image) }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/45"></div> 
        </div>

        <div class="container mx-auto h-full px-6 md:px-20 flex items-center relative z-10">
            <div class="w-full">
                
                @if($slider->title)
                <div class="mb-2 {{ $slider->title_font_size ?? 'text-sm' }}">
                    <span class="bg-[#EBB843] text-white px-3 py-1 font-medium inline-block shadow-lg leading-none">
                        {{ $slider->title }}
                    </span>
                </div>
                @endif

                @if($slider->subtitle)
                <div class="text-white font-thin tracking-tight mb-4 {{ $slider->subtitle_font_size ?? 'text-6xl' }} leading-[1.05] max-w-4xl">
                    @php
                        $subLines = explode("\n", str_replace("\r", "", $slider->subtitle));
                        $subLines = array_slice($subLines, 0, 3); 
                    @endphp
                    @foreach($subLines as $subLine)
                        <span class="block">
                            {{ trim($subLine) }}
                        </span>
                    @endforeach
                </div>
                @endif

                @if($slider->description)
                <div class="mb-10 block">
                    <div class="text-white/80 font-light leading-relaxed {{ $slider->desc_font_size ?? 'text-base' }}" 
                         style="width: 450px; word-wrap: break-word; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $slider->description }}
                    </div>
                </div>
                @endif

                <a href="{{ $slider->link ?? '#' }}" class="inline-flex items-center gap-4 bg-white px-8 py-3 text-[#2D2B29] text-[11px] font-bold uppercase tracking-[0.2em] hover:bg-[#EBB843] hover:text-white transition-all duration-500 group">
                    Selengkapnya
                    <i class="fa-solid fa-arrow-right-long group-hover:translate-x-2 transition-transform"></i>
                </a>
            </div>
        </div>
    </div>
    @endforeach

    <div class="absolute inset-y-0 left-0 flex items-center z-30">
        <button @click="active = (active === 0 ? total - 1 : active - 1)" 
                class="w-12 h-12 flex items-center justify-center border-y border-r border-white/10 bg-black/10 hover:bg-black/30 text-white/40 hover:text-white transition-all">
            <i class="fa-solid fa-chevron-left text-xs"></i>
        </button>
    </div>

    <div class="absolute inset-y-0 right-0 flex items-center z-30">
        <button @click="active = (active === total - 1 ? 0 : active + 1)" 
                class="w-12 h-12 flex items-center justify-center border-y border-l border-white/10 bg-black/10 hover:bg-black/30 text-white/40 hover:text-white transition-all">
            <i class="fa-solid fa-chevron-right text-xs"></i>
        </button>
    </div>

    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 z-30 flex gap-3">
        @foreach($sliders as $index => $slider)
        <button @click="active = {{ $index }}" 
                class="h-[2px] transition-all duration-700"
                :class="active === {{ $index }} ? 'w-12 bg-[#EBB843]' : 'w-4 bg-white/20 hover:bg-white/40'"></button>
        @endforeach
    </div>

</section>

    <section class="bg-gray-50 py-16 font-roboto">
    <div class="container mx-auto px-6 md:px-20">
        <div class="flex flex-col lg:flex-row gap-12">
            
            <div class="lg:w-3/4">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-[#2D2B29] tracking-tight">Statistik Hunian</h2>
                    <p class="text-gray-500 font-light mt-1">Data real-time jumlah warga binaan</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white p-6 border-b-4 border-[#EBB843] shadow-sm hover:shadow-md transition-shadow">
                        <p class="text-xs uppercase tracking-widest text-gray-400 font-bold mb-2">Tahanan</p>
                        <span class="text-4xl font-light text-[#2D2B29]">450</span>
                    </div>

                    <div class="bg-white p-6 border-b-4 border-[#2D2B29] shadow-sm hover:shadow-md transition-shadow">
                        <p class="text-xs uppercase tracking-widest text-gray-400 font-bold mb-2">Narapidana</p>
                        <span class="text-4xl font-light text-[#2D2B29]">820</span>
                    </div>

                    <div class="bg-[#2D2B29] p-6 shadow-sm">
                        <p class="text-xs uppercase tracking-widest text-gray-300 font-bold mb-2">Total</p>
                        <span class="text-4xl font-light text-white">1.270</span>
                    </div>

                    <div class="bg-white p-6 border border-gray-100 shadow-sm">
                        <p class="text-xs uppercase tracking-widest text-gray-400 font-bold mb-2">Kapasitas</p>
                        <span class="text-4xl font-light text-red-600">500</span>
                    </div>
                </div>

                <div class="mt-6 flex justify-between items-center border-t border-gray-200 pt-4">
                    <p class="text-[11px] text-gray-400 italic">Sinkronisasi terakhir: 20:42 WIB</p>
                    <a href="#" class="bg-[#2D2B29] text-white text-[10px] uppercase tracking-widest px-4 py-2 font-bold hover:bg-[#EBB843] transition-colors">
                        Rincian Data
                    </a>
                </div>
            </div>

            <div class="hidden lg:block w-[1px] bg-gray-200"></div>

            <div class="lg:w-1/4 flex flex-col gap-3">
                <div class="mb-4 lg:mb-8">
                    <h3 class="text-xs uppercase tracking-[0.3em] font-bold text-gray-400">Layanan Internal</h3>
                </div>

                <a href="#" class="group flex items-center justify-between border border-gray-200 bg-white p-4 hover:border-[#EBB843] transition-all duration-300">
                    <span class="text-xs uppercase tracking-widest font-bold text-[#2D2B29] group-hover:text-[#EBB843]">Koperasi</span>
                    <i class="fa-solid fa-cart-shopping text-gray-300 group-hover:text-[#EBB843] group-hover:translate-x-1 transition-all"></i>
                </a>

                <a href="#" class="group flex items-center justify-between border border-gray-200 bg-white p-4 hover:border-[#EBB843] transition-all duration-300">
                    <span class="text-xs uppercase tracking-widest font-bold text-[#2D2B29] group-hover:text-[#EBB843]">Lalu Lintas P2U</span>
                    <i class="fa-solid fa-user-check text-gray-300 group-hover:text-[#EBB843] group-hover:translate-x-1 transition-all"></i>
                </a>

                <a href="#" class="group flex items-center justify-between border border-gray-200 bg-white p-4 hover:border-[#EBB843] transition-all duration-300">
                    <span class="text-xs uppercase tracking-widest font-bold text-[#2D2B29] group-hover:text-[#EBB843]">Agenda Pimpinan</span>
                    <i class="fa-solid fa-calendar-check text-gray-300 group-hover:text-[#EBB843] group-hover:translate-x-1 transition-all"></i>
                </a>
            </div>

        </div>
    </div>
</section>

<section class="py-20 bg-white font-roboto">
    <div class="container mx-auto px-6 md:px-20">
        
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
            <div class="max-w-xl">
                <div class="mb-3">
                    <span class="text-[#EBB843] text-xs font-bold uppercase tracking-[0.3em]">Warta Terbaru</span>
                </div>
                <h2 class="text-4xl font-thin text-[#2D2B29] leading-tight">Seputar Kegiatan & Informasi Terkini</h2>
            </div>
            <a href="#" class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#2D2B29] border-b-2 border-[#EBB843] pb-1 hover:text-[#EBB843] transition-all">
                Lihat Semua Berita
            </a>
        </div>

        <div class="flex flex-col lg:flex-row gap-12">
            
            <div class="lg:w-7/12 group cursor-pointer">
                <div class="relative h-[450px] overflow-hidden mb-6 shadow-sm">
                    <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1200&q=80" 
                         class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105">
                    <div class="absolute top-4 left-4">
                        <span class="bg-[#EBB843] text-white text-[10px] font-bold px-4 py-1.5 uppercase tracking-widest shadow-lg">
                            Berita Utama
                        </span>
                    </div>
                </div>
                
                <div class="flex items-center gap-3 mb-4">
                    <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">19 JANUARI 2026</span>
                    <span class="w-1 h-1 rounded-full bg-[#EBB843]"></span>
                    <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">ADMIN</span>
                </div>

                <h3 class="text-3xl font-medium text-[#2D2B29] leading-tight mb-4 group-hover:text-[#EBB843] transition-colors">
                    Langkah Strategis Instansi Dalam Mewujudkan Pelayanan Publik Berbasis HAM
                </h3>
                
                <p class="text-gray-500 font-light leading-relaxed mb-8 line-clamp-2">
                    Melalui serangkaian inovasi digital dan pelatihan intensif bagi seluruh jajaran petugas, kami berkomitmen untuk memastikan setiap warga binaan mendapatkan haknya secara adil.
                </p>

                <a href="#" class="inline-flex items-center gap-3 bg-[#2D2B29] text-white px-8 py-3 text-[10px] font-bold uppercase tracking-[0.2em] hover:bg-[#EBB843] transition-all group">
                    Baca Selengkapnya
                    <i class="fa-solid fa-arrow-right-long group-hover:translate-x-2 transition-transform"></i>
                </a>
            </div>

            <div class="lg:w-5/12 flex flex-col gap-8">
                @php
                    // Data Dummy agar tidak error Undefined Variable
                    $dummyNews = [
                        ['title' => 'Penyuluhan Kesehatan Rutin Bagi Warga Binaan Pemasyarakatan', 'tag' => 'Kegiatan'],
                        ['title' => 'Sosialisasi Bahaya Narkoba Bersama Aparat Penegak Hukum', 'tag' => 'Keamanan'],
                        ['title' => 'Peningkatan Sarana Ibadah Untuk Pembinaan Kepribadian', 'tag' => 'Pembinaan'],
                        ['title' => 'Kunjungan Kerja Kakanwil Terkait Evaluasi Kinerja Akhir Tahun', 'tag' => 'Internal']
                    ];
                @endphp

                @foreach($dummyNews as $newsItem)
                <article class="flex gap-5 group cursor-pointer">
                    <div class="w-32 h-24 flex-shrink-0 overflow-hidden shadow-sm bg-gray-100">
                        <img src="https://images.unsplash.com/photo-1505664194779-8beaceb93744?auto=format&fit=crop&w=400&q=80" 
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    </div>
                    
                    <div class="flex flex-col justify-center">
                        <span class="text-[9px] text-[#EBB843] font-bold uppercase tracking-widest mb-1">{{ $newsItem['tag'] }}</span>
                        <h4 class="text-base font-medium text-[#2D2B29] leading-snug group-hover:text-[#EBB843] transition-colors line-clamp-2">
                            {{ $newsItem['title'] }}
                        </h4>
                        <span class="text-[9px] text-gray-400 mt-2 font-medium uppercase tracking-tighter">18 Januari 2026</span>
                    </div>
                </article>
                @endforeach
            </div>

        </div>
    </div>
</section>

<section class="py-24 bg-[#EBB843] font-['Roboto'] relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-[1px] bg-black/5"></div>

    <div class="container mx-auto px-6 lg:px-24">
        
        <div class="mb-12">
            <h2 class="text-4xl font-black text-[#1a1918] uppercase tracking-tight mb-8">
                Galeri Rutan
            </h2>
            
            <div class="flex items-center border-b border-[#1a1918]/10">
                <button onclick="switchTab('foto')" id="btn-foto" 
                        class="tab-btn bg-[#1a1918] text-white px-10 py-3 text-xs font-bold uppercase tracking-widest transition-all duration-300">
                    Foto
                </button>
                <button onclick="switchTab('video')" id="btn-video" 
                        class="tab-btn bg-transparent text-[#1a1918]/60 px-10 py-3 text-xs font-bold uppercase tracking-widest hover:text-[#1a1918] transition-all duration-300">
                    Video
                </button>
            </div>
        </div>

        <div id="content-foto" class="tab-content">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                @php
                    $items = [
                        ['img' => 'asset_1.jpg', 'title' => 'Pembinaan Kemandirian'],
                        ['img' => 'asset_2.jpg', 'title' => 'Layanan Kunjungan'],
                        ['img' => 'asset_3.jpg', 'title' => 'Giat Rohani'],
                        ['img' => 'asset_4.jpg', 'title' => 'Cek Kesehatan'],
                        ['img' => 'asset_5.jpg', 'title' => 'Sidang TPP'],
                    ];
                @endphp

                @foreach($items as $item)
                <div class="group relative aspect-square bg-[#1a1918] overflow-hidden border border-black/5 cursor-pointer shadow-sm hover:shadow-xl transition-shadow duration-500"
                     onclick="openZoom('{{ $item['img'] }}', '{{ $item['title'] }}')">
                    
                    <img src="{{ $item['img'] }}" class="w-full h-full object-cover opacity-90 group-hover:scale-110 group-hover:opacity-100 transition-all duration-700">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                        <p class="text-white text-[10px] font-bold uppercase tracking-wider">{{ $item['title'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="flex justify-center mt-16">
                <button class="bg-[#1a1918] text-white px-12 py-4 text-[11px] font-bold uppercase tracking-[0.3em] border border-[#1a1918] hover:bg-white hover:text-[#1a1918] transition-all duration-500 shadow-lg">
                    Lebih Banyak
                </button>
            </div>
        </div>

        <div id="content-video" class="tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach(range(1, 3) as $v)
                <div class="aspect-video bg-[#1a1918] border border-black/10 shadow-lg flex items-center justify-center group cursor-pointer">
                    <div class="w-16 h-16 rounded-full bg-[#EBB843] flex items-center justify-center transition-transform group-hover:scale-110">
                        <i class="fa-solid fa-play text-[#1a1918] text-xl ml-1"></i>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<div id="zoomModal" class="fixed inset-0 z-[100] bg-black/95 hidden flex-col items-center justify-center p-6 backdrop-blur-sm" onclick="closeZoom()">
    <img id="zoomImg" src="" class="max-h-[75vh] w-auto border-2 border-white/10">
    <div class="mt-8 text-center">
        <p id="zoomCaption" class="text-white text-sm font-light tracking-[0.2em] uppercase italic"></p>
        <div class="h-[1px] w-12 bg-[#EBB843] mx-auto mt-4"></div>
    </div>
    <button class="absolute top-8 right-8 text-white/50 hover:text-white text-4xl">&times;</button>
</div>

<script>
    function switchTab(type) {
        document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
        document.querySelectorAll('.tab-btn').forEach(b => {
            b.classList.remove('bg-[#1a1918]', 'text-white');
            b.classList.add('bg-transparent', 'text-[#1a1918]/60');
        });

        document.getElementById('content-' + type).classList.remove('hidden');
        const activeBtn = document.getElementById('btn-' + type);
        activeBtn.classList.add('bg-[#1a1918]', 'text-white');
        activeBtn.classList.remove('text-[#1a1918]/60', 'bg-transparent');
    }

    function openZoom(src, cap) {
        document.getElementById('zoomImg').src = src;
        document.getElementById('zoomCaption').innerText = cap;
        document.getElementById('zoomModal').classList.remove('hidden');
        document.getElementById('zoomModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeZoom() {
        document.getElementById('zoomModal').classList.add('hidden');
        document.getElementById('zoomModal').classList.remove('flex');
        document.body.style.overflow = 'auto';
    }
</script>

    <footer class="bg-[#1a1918] pt-20 pb-10 font-roboto text-white relative">
    <div class="absolute top-0 left-0 w-full h-[3px] bg-[#EBB843]"></div>

    <div class="container mx-auto px-6 md:px-20">
        <div class="mb-16">
            <div class="flex items-center gap-6 mb-8">
                <img src="https://upload.wikimedia.org/wikipedia/commons/b/b3/Logo_Kementerian_Hukum_dan_HAM_RI.sep2021.png" class="h-12 w-auto object-contain" alt="Logo Kemenkumham">
                <div class="w-[1px] h-8 bg-white/20"></div>
                <img src="https://upload.wikimedia.org/wikipedia/id/thumb/a/a2/Pas_logo.png/200px-Pas_logo.png" class="h-12 w-auto object-contain" alt="Logo PAS">
            </div>
            
            <h2 class="text-xl md:text-2xl font-bold text-white leading-tight mb-4 uppercase tracking-[0.05em]">
                Rumah Tahanan Negara<br>
                Kelas 1 Semarang
            </h2>
            
            <p class="text-gray-500 font-light text-sm tracking-wide">
                Jl. Dr. Cipto No. 62, Kota Semarang, Jawa Tengah 50125
            </p>
        </div>

        <div class="flex flex-col md:flex-row justify-between items-end gap-10 mb-12">
            <div class="flex flex-col md:flex-row gap-8">
                <div class="flex items-center gap-4">
                    <span class="text-gray-600 text-[10px] font-bold uppercase tracking-[0.2em]">Telp:</span>
                    <span class="text-base font-light tracking-widest text-white">021-5255733</span>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-gray-600 text-[10px] font-bold uppercase tracking-[0.2em]">Email:</span>
                    <span class="text-base font-light tracking-widest text-white">rusarang@gmail.com</span>
                </div>
            </div>

            <div class="flex flex-col items-end gap-5">
                <div class="flex gap-2">
                    @php
                        $socials = [
                            ['icon' => 'fa-facebook-f', 'link' => '#'],
                            ['icon' => 'fa-x-twitter', 'link' => '#'],
                            ['icon' => 'fa-instagram', 'link' => '#'],
                            ['icon' => 'fa-tiktok', 'link' => '#'],
                            ['icon' => 'fa-youtube', 'link' => '#']
                        ];
                    @endphp
                    @foreach($socials as $social)
                    <a href="{{ $social['link'] }}" class="w-10 h-10 flex items-center justify-center bg-[#252423] border border-white/5 text-white/50 hover:bg-[#EBB843] hover:text-[#1a1918] transition-all duration-300">
                        <i class="fa-brands {{ $social['icon'] }} text-base"></i>
                    </a>
                    @endforeach
                </div>
                <div class="flex gap-6 text-[10px] font-bold uppercase tracking-[0.2em] text-gray-500">
                    <a href="#" class="hover:text-[#EBB843] transition-colors">Kontak</a>
                    <a href="#" class="hover:text-[#EBB843] transition-colors">Prasyarat</a>
                    <a href="#" class="hover:text-[#EBB843] transition-colors">Privasi</a>
                </div>
            </div>
        </div>

        <div class="pt-8 border-t border-white/10">
            <div class="text-center">
                <p class="text-[10px] text-gray-600 font-medium tracking-[0.2em] uppercase">
                    &copy; 2026 <span class="text-gray-400">Rutan Kelas I Semarang</span> - Hak Cipta Dilindungi
                </p>
            </div>
        </div>
    </div>
</footer>

</body>
</html>