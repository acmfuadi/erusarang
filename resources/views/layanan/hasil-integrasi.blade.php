@extends('layouts.app')

@section('content')
<section class="py-20 bg-slate-50 min-h-screen">
    <div class="container mx-auto px-6 max-w-2xl">
        <div class="bg-white p-8 rounded-[30px] shadow-lg border border-slate-100">
            <h2 class="text-2xl font-black text-[#2D2B29] mb-6 text-center">Status Integrasi</h2>
            
            <div class="space-y-4">
                <div class="flex justify-between border-b pb-2">
                    <span class="text-slate-500">Nama Tahanan</span>
                    <span class="font-bold">{{ $data->nama }}</span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="text-slate-500">No. Registrasi</span>
                    <span class="font-bold">{{ $data->no_registrasi }}</span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="text-slate-500">Jenis Perkara</span>
                    <span class="font-bold">{{ $data->jenis_perkara }}</span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="text-slate-500">Sidang TPP</span>
                    <span class="font-bold">{{ $data->tgl_sidang_tpp ? date('d M Y', strtotime($data->tgl_sidang_tpp)) : '-' }}</span>
                </div>
                <div class="mt-6 p-4 bg-green-50 rounded-xl text-center">
                    <p class="text-sm text-green-700">Pelaksanaan CB/PB:</p>
                    <p class="text-xl font-black text-green-800">
                        {{ $data->tgl_pelaksanaan_cb_pb ? date('d M Y', strtotime($data->tgl_pelaksanaan_cb_pb)) : 'Belum dijadwalkan' }}
                    </p>
                </div>
            </div>

            <a href="{{ route('layanan.integrasi') }}" class="block text-center mt-8 text-slate-400 hover:text-[#2D2B29]">
                &larr; Kembali ke Pencarian
            </a>
        </div>
    </div>
</section>
@endsection