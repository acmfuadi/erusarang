@extends('layouts.app')

@section('content')
<section class="py-20 bg-slate-50 min-h-screen">
    <div class="container mx-auto px-6 lg:px-20">
        <div class="max-w-3xl mx-auto text-center mb-16">
            <h2 class="text-3xl font-black text-[#2D2B29] uppercase">Hak Integrasi</h2>
            <div class="w-20 h-1 bg-[#EBB843] mx-auto mt-4"></div>
            <p class="text-slate-500 mt-6">
                Layanan informasi pengajuan hak integrasi bagi Warga Binaan Pemasyarakatan (WBP) 
                seperti Pembebasan Bersyarat (PB), Cuti Bersyarat (CB), dan Cuti Menjelang Bebas (CMB).
            </p>
        </div>

        <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Card Verifikasi Status --}}
            <div class="bg-white p-8 rounded-[30px] shadow-lg border border-slate-100">
                <h3 class="font-bold text-lg mb-4 text-[#2D2B29]">Cek Status Integrasi</h3>
                <form action="{{ route('layanan.verify-family') }}" method="POST">
                    @csrf
                    <input 
                        type="text" 
                        name="no_registrasi" 
                        placeholder="Contoh: BI.D/298/2025" 
                        class="w-full bg-slate-100 border-none rounded-xl p-4 mb-4" 
                        required
                    >
                    <button type="submit" class="w-full bg-[#2D2B29] text-white py-3 rounded-xl font-bold hover:bg-[#EBB843] transition-colors">
                        Cari Status
                    </button>
                </form>
            </div>

            {{-- Informasi Hak --}}
            <div class="bg-[#2D2B29] p-8 rounded-[30px] text-white">
                <h3 class="font-bold text-lg mb-4 text-[#EBB843]">Syarat Umum</h3>
                <ul class="text-sm space-y-2 text-slate-300">
                    <li><i class="fa-solid fa-check text-[#EBB843] mr-2"></i> Berkelakuan baik</li>
                    <li><i class="fa-solid fa-check text-[#EBB843] mr-2"></i> Aktif mengikuti program pembinaan</li>
                    <li><i class="fa-solid fa-check text-[#EBB843] mr-2"></i> Telah menjalani masa pidana sesuai ketentuan</li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection