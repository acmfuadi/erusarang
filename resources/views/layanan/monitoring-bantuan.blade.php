@extends('layouts.app')

@section('content')
    <section class="relative h-[35vh] flex items-center bg-[#F8F9FA] overflow-hidden border-b border-slate-200">
        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            <h1 class="text-4xl md:text-5xl text-[#2D2B29] font-black uppercase tracking-tighter leading-none">
                Monitoring <br><span class="text-[#EBB843] italic font-light">Status Perkara</span>
            </h1>
        </div>
        <i class="fa-solid fa-chart-line absolute right-10 bottom-[-20px] text-slate-100 text-[200px] pointer-events-none"></i>
    </section>

    <section class="py-20 bg-white">
        <div class="container mx-auto px-6 lg:max-w-3xl">
            <div class="bg-[#2D2B29] p-12 shadow-2xl">
                <h3 class="text-white font-black uppercase tracking-widest text-xs mb-8 text-center">Masukkan Kode Registrasi / NIK</h3>
                <div class="flex flex-col md:flex-row gap-4">
                    <input type="text" class="flex-1 bg-white/5 border border-white/10 p-5 text-white font-bold outline-none focus:border-[#EBB843] transition-all text-center tracking-widest" placeholder="NIK TAHANAN">
                    <button class="bg-[#EBB843] text-[#2D2B29] px-10 py-5 font-black uppercase text-[11px] tracking-widest hover:bg-white transition-all shadow-lg">Cek Status</button>
                </div>
                <p class="mt-8 text-center text-[9px] text-white/40 uppercase tracking-[0.2em] italic">*Data diperbarui secara berkala oleh Subseksi Bantuan Hukum</p>
            </div>

            {{-- RESULT PLACEHOLDER (Opsional) --}}
            <div class="mt-12 border border-dashed border-slate-200 p-12 text-center">
                <i class="fa-solid fa-folder-open text-slate-200 text-4xl mb-4"></i>
                <p class="text-slate-400 text-[10px] uppercase font-bold tracking-widest">Belum ada data yang dicari</p>
            </div>
        </div>
    </section>
@endsection