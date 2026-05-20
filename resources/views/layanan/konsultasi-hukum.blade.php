@extends('layouts.app')

@section('content')
    {{-- HERO SECTION --}}
    <section class="relative h-[30vh] flex items-center bg-[#2D2B29] overflow-hidden font-roboto">
        <div class="container mx-auto px-6 lg:px-20 relative z-10 text-left">
            <span class="text-[#EBB843] text-xs font-black uppercase tracking-[0.5em] mb-4 block">Information System</span>
            <h1 class="text-4xl md:text-5xl text-white font-black uppercase tracking-tighter leading-none">
                Konsultasi <span class="text-[#EBB843] italic font-light">Hukum Online</span>
            </h1>
        </div>
        <i class="fa-solid fa-scale-balanced absolute right-10 bottom-[-30px] text-white/[0.03] text-[180px] pointer-events-none"></i>
    </section>

    {{-- BREADCRUMBS --}}
    <div class="bg-slate-50 border-b border-slate-100 py-4 text-left font-roboto">
        <div class="container mx-auto px-6 lg:px-20 text-[10px] font-bold uppercase tracking-widest text-slate-400">
            <a href="/" class="hover:text-[#2D2B29]">Beranda</a> 
            <span class="mx-3">/</span> <span class="text-[#2D2B29]">Layanan</span> 
            <span class="mx-3">/</span> <span class="text-[#EBB843]">Konsultasi Hukum</span>
        </div>
    </div>

    <section class="py-16 bg-white font-roboto text-left">
        <div class="container mx-auto px-6 lg:px-20">
            {{-- ALERT SUCCESS --}}
            @if(session('success'))
                <div class="mb-10 bg-green-50 border border-green-100 p-6 text-green-700 text-[11px] font-bold uppercase tracking-widest flex items-center gap-4">
                    <i class="fa-solid fa-circle-check text-lg"></i>
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                {{-- MAKLUMAT PELAYANAN --}}
                <div class="lg:col-span-12 mb-10">
                    <div class="bg-slate-50 border border-slate-100 p-8 relative">
                         <span class="absolute -top-3 left-6 bg-white px-3 text-[9px] font-black uppercase tracking-widest text-slate-400 border border-slate-100">Maklumat Layanan</span>
                        <div class="flex items-center gap-4 text-[#2D2B29] font-medium text-[13px] leading-relaxed">
                            <i class="fa-solid fa-file-contract text-[#EBB843]"></i>
                            <p>Setiap tanggapan dari tim hukum kami bersifat konsultatif dan edukatif. Layanan ini sepenuhnya <span class="text-[#EBB843] font-black uppercase">Gratis</span>.</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-12 space-y-12">
                    
                    {{-- SEARCH & ADVANCED FILTER --}}
                    <form action="" method="GET" class="border border-slate-100">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-0">
                            <div class="md:col-span-6 relative border-r border-slate-100 group">
                                <div class="absolute left-6 top-1/2 -translate-y-1/2 text-[#EBB843]">
                                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                                </div>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="CARI PERTANYAAN/INISIAL NAMA..." 
                                       class="w-full bg-white border-y-0 border-l border-slate-200 p-6 pl-14 text-[10px] font-bold uppercase tracking-widest text-[#2D2B29] outline-none focus:border-[#EBB843] transition-colors placeholder:text-slate-300">
                            </div>
                            
                            <select name="category" class="md:col-span-3 bg-white border border-slate-200 p-6 text-[10px] font-bold uppercase tracking-widest outline-none focus:border-[#EBB843] cursor-pointer appearance-none text-[#2D2B29]">
                                <option value="">Semua Kategori</option>
                                <option value="Umum">Umum</option>
                                <option value="Pidana">Pidana</option>
                                <option value="Perdata">Perdata</option>
                                <option value="Tata Usaha Negara">Tata Usaha Negara</option>
                            </select>
                            
                            <select name="status" class="md:col-span-3 bg-slate-50 border-y border-r border-slate-200 p-6 text-[10px] font-bold uppercase tracking-widest outline-none focus:border-[#EBB843] cursor-pointer appearance-none text-[#2D2B29]">
                                <option value="">Semua Status</option>
                                <option value="Dijawab">Dijawab</option>
                                <option value="Pending">Pending</option>
                                <option value="Ditolak">Ditolak</option>
                            </select>
                        </div>
                    </form>

                    {{-- ACTION BUTTONS --}}
                    <div class="mb-10 flex items-center justify-end gap-4">
                        <a href="{{ route('layanan.konsultasi-hukum') }}" 
                                class="inline-flex items-center group bg-slate-100 text-[#2D2B29] px-6 py-4 rounded-none font-black uppercase text-[11px] tracking-[0.3em] hover:bg-slate-200 transition-all duration-300">
                            <i class="fa-solid fa-rotate mr-3 group-hover:rotate-180 transition-transform duration-500"></i>
                            Refresh
                        </a>

                        <button onclick="document.getElementById('modalQuest').classList.remove('hidden')" 
                                class="inline-flex items-center group bg-[#2D2B29] text-white px-8 py-4 rounded-none font-black uppercase text-[11px] tracking-[0.3em] hover:bg-[#EBB843] hover:text-[#2D2B29] transition-all duration-300">
                            <span class="mr-3 text-lg leading-none">+</span>
                            Ajukan Pertanyaan
                        </button>
                    </div>

                    {{-- LIST DATA FROM DATABASE --}}
                    <div class="space-y-16">
                        @forelse($consultations as $item)
                        <article class="group text-left">
                            <div class="flex flex-col md:flex-row justify-between items-baseline border-b border-slate-100 pb-4 mb-6">
                                <div class="flex items-center gap-4">
                                    <span class="bg-slate-100 text-slate-700 px-3 py-1 text-[10px] font-bold uppercase tracking-widest border border-slate-200">
                                        {{ $item->category }}
                                    </span>
                                    <span class="w-1.5 h-[1px] bg-slate-200"></span>
                                    <h2 class="text-lg md:text-xl font-bold uppercase text-[#2D2B29] group-hover:text-[#EBB843] transition-colors leading-tight">
                                        Perihal: {{ Str::limit($item->problem_description, 50) }}
                                    </h2>
                                </div>
                                <time class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-2 md:mt-0">{{ $item->created_at->format('d F Y') }}</time>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 relative">
                                <div class="md:col-span-3 border border-slate-100 bg-slate-50 p-6">
                                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 block mb-1">Identitas Pemohon</span>
                                    <span class="text-[10px] font-bold text-[#2D2B29] uppercase tracking-widest block mb-4">{{ $item->name_initials }}</span>
                                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 block mb-1">Status Perkara</span>
                                    
                                    @if($item->status == 'Dijawab')
                                        <span class="bg-[#2D2B29] text-[#EBB843] px-3 py-1 text-[10px] font-bold uppercase tracking-widest inline-block border border-[#2D2B29]">Dijawab</span>
                                    @elseif($item->status == 'Pending')
                                        <span class="bg-white text-[#EBB843] px-3 py-1 text-[10px] font-bold uppercase tracking-widest inline-block border border-[#EBB843]">Pending</span>
                                    @else
                                        <span class="bg-red-50 text-red-400 px-3 py-1 text-[10px] font-bold uppercase tracking-widest inline-block border border-red-100">Ditolak</span>
                                    @endif
                                </div>
                                
                                <div class="md:col-span-9">
                                    <p class="text-slate-500 text-[14px] leading-relaxed mb-8 text-justify font-medium">
                                        {{ $item->problem_description }}
                                    </p>
                                    
                                    @if($item->legal_response)
                                    <div class="bg-slate-50 border border-slate-100 p-8 relative group-hover:border-[#EBB843] transition-colors">
                                        <div class="flex items-center gap-2 mb-4">
                                            <i class="fa-solid fa-gavel text-[#EBB843] text-[10px]"></i>
                                            <span class="text-[9px] font-medium uppercase tracking-widest text-[#2D2B29]">Tanggapan Subseksi Bantuan Hukum</span>
                                        </div>
                                        <p class="text-[#2D2B29] font-medium italic text-[14px] leading-relaxed">
                                            "{{ $item->legal_response }}"
                                        </p>
                                    </div>
                                    @else
                                    <div class="border border-dashed border-slate-200 p-8 text-center">
                                        <span class="text-[10px] font-bold text-slate-300 uppercase tracking-widest italic">Sedang menunggu verifikasi tim hukum...</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </article>
                        @empty
                        <div class="text-center py-20 border border-dashed border-slate-200">
                            <span class="text-[10px] font-bold uppercase tracking-[0.5em] text-slate-300">Belum ada data konsultasi</span>
                        </div>
                        @endforelse

                        {{-- PAGINATION --}}
                        <div class="mt-12">
                            {{ $consultations->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MODAL --}}
    <div id="modalQuest" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#2D2B29]/95 p-4 backdrop-blur-sm font-roboto">
        <div class="bg-white w-full max-w-xl p-12 text-left relative">
            <div class="flex justify-between items-start mb-12">
                <h2 class="text-2xl text-[#2D2B29] leading-none uppercase tracking-wider">
                    <span class="font-black">Form</span> <span class="font-medium ml-1">Konsultasi</span>
                </h2>
                <button onclick="document.getElementById('modalQuest').classList.add('hidden')" class="text-slate-300 hover:text-[#2D2B29] text-2xl font-light">&times;</button>
            </div>
            
            <form action="{{ route('layanan.konsultasi.store') }}" method="POST" class="space-y-8">
                @csrf
                <div class="border-b border-slate-100 pb-2 focus-within:border-[#EBB843] transition-colors">
                    <label class="text-[9px] font-black uppercase text-slate-400 tracking-[0.2em] mb-1 block">Identitas Pemohon (Inisial)</label>
                    <input type="text" name="name_initials" required class="w-full bg-transparent p-0 text-sm font-normal outline-none focus:ring-0 placeholder-slate-200 text-[#2D2B29]" placeholder="Masukkan nama atau anonim">
                </div>
                
                <div class="border-b border-slate-100 pb-2 relative focus-within:border-[#EBB843] transition-colors">
                    <label class="text-[9px] font-black uppercase text-slate-400 tracking-[0.2em] mb-1 block">Kategori Perkara</label>
                    <select name="category" required class="w-full bg-transparent p-0 text-xs font-black uppercase outline-none appearance-none cursor-pointer text-[#2D2B29]">
                        <option value="Umum">UMUM</option>
                        <option value="Pidana">PIDANA</option>
                        <option value="Perdata">PERDATA</option>
                        <option value="Tata Usaha Negara">TATA USAHA NEGARA</option>
                    </select>
                </div>
                
                <div class="border-b border-slate-100 pb-2 focus-within:border-[#EBB843] transition-colors">
                    <label class="text-[9px] font-black uppercase text-slate-400 tracking-[0.2em] mb-1 block">Uraian Masalah Hukum</label>
                    <textarea name="problem_description" required rows="3" class="w-full bg-transparent p-0 text-[14px] font-normal outline-none focus:ring-0 placeholder-slate-200 leading-relaxed text-[#2D2B29]" placeholder="Uraikan permasalahan Anda..."></textarea>
                </div>
                
                <button type="submit" class="w-full bg-[#2D2B29] text-[#EBB843] py-5 text-[10px] font-black uppercase tracking-[0.4em] hover:bg-[#EBB843] hover:text-[#2D2B29] transition-all mt-4">
                    KIRIM DATA
                </button>
            </form>
        </div>
    </div>
@endsection