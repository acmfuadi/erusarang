@extends('layouts.app')

@section('content')
<section class="py-10 bg-slate-100 min-h-screen font-roboto" x-data="{ step: 1 }">
    <div class="container mx-auto px-6 lg:px-20">
        <div class="max-w-4xl mx-auto">
            
            {{-- HEADER --}}
            <div class="text-center mb-8">
                <h1 class="text-2xl font-black text-[#2D2B29] uppercase">Formulir Permohonan Bantuan Hukum</h1>
                <p class="text-slate-400 text-xs mt-1 uppercase tracking-widest">Lengkapi data & unggah berkas (file hanya di langkah akhir)</p>
            </div>

            {{-- STEPPER --}}
            <div class="flex items-center justify-center gap-4 mb-10">
                <template x-for="i in [1, 2, 3]">
                    <div :class="step == i ? 'bg-blue-600 text-white shadow-blue-200' : 'bg-white text-blue-600 border-slate-200'" 
                         class="w-10 h-10 rounded-full flex items-center justify-center font-bold shadow-lg border transition-all duration-300" x-text="i">
                    </div>
                </template>
            </div>

            {{-- FORM CARD --}}
            <div class="bg-white/80 backdrop-blur-md p-8 md:p-12 rounded-[40px] shadow-2xl shadow-slate-200 border border-white">
                
                {{-- PERUBAHAN DISINI: Memanggil route('layanan.pendampingan.store') --}}
                <form action="{{ route('layanan.pendampingan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- STEP 1: IDENTITAS --}}
                    <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase">Nama *</label>
                                <input type="text" name="nama" value="{{ old('nama') }}" class="w-full bg-slate-50 border-none rounded-2xl p-4 shadow-inner focus:ring-2 focus:ring-blue-500" required>
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase">Umur *</label>
                                <input type="number" name="umur" value="{{ old('umur') }}" class="w-full bg-slate-50 border-none rounded-2xl p-4 shadow-inner focus:ring-2 focus:ring-blue-500" required>
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase">Jenis Kelamin *</label>
                                <select name="jenis_kelamin" class="w-full bg-slate-50 border-none rounded-2xl p-4 shadow-inner focus:ring-2 focus:ring-blue-500">
                                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-Laki</option>
                                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase">Telepon Keluarga *</label>
                                <input type="text" name="telepon_keluarga" value="{{ old('telepon_keluarga') }}" class="w-full bg-slate-50 border-none rounded-2xl p-4 shadow-inner focus:ring-2 focus:ring-blue-500" required>
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase">Agama</label>
                                <input type="text" name="agama" value="{{ old('agama') }}" class="w-full bg-slate-50 border-none rounded-2xl p-4 shadow-inner">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase">Pekerjaan</label>
                                <input type="text" name="pekerjaan" value="{{ old('pekerjaan') }}" class="w-full bg-slate-50 border-none rounded-2xl p-4 shadow-inner">
                            </div>
                            <div class="md:col-span-2 space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase">Alamat *</label>
                                <textarea name="alamat" rows="3" class="w-full bg-slate-50 border-none rounded-2xl p-4 shadow-inner focus:ring-2 focus:ring-blue-500" required>{{ old('alamat') }}</textarea>
                            </div>
                        </div>
                        <div class="mt-8">
                            <button type="button" @click="step = 2" class="bg-blue-600 text-white px-10 py-3 rounded-full font-bold shadow-lg hover:scale-105 transition-transform">Next &rarr;</button>
                        </div>
                    </div>

                    {{-- STEP 2: JENIS PENDAMPINGAN --}}
                    <div x-show="step === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95">
                        <div class="space-y-6">
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase">Jenis Pendampingan Hukum *</label>
                                <select name="jenis_pendampingan" class="w-full bg-slate-50 border-none rounded-2xl p-4 shadow-inner focus:ring-2 focus:ring-blue-500">
                                    <option {{ old('jenis_pendampingan') == 'Litigasi' ? 'selected' : '' }}>Litigasi</option>
                                    <option {{ old('jenis_pendampingan') == 'Non-Litigasi' ? 'selected' : '' }}>Non-Litigasi</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase">Perkara *</label>
                                <input type="text" name="perkara" value="{{ old('perkara') }}" class="w-full bg-slate-50 border-none rounded-2xl p-4 shadow-inner focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Pidana Pencurian" required>
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase">Uraian Singkat Perkara *</label>
                                <textarea name="uraian_singkat" rows="5" class="w-full bg-slate-50 border-none rounded-2xl p-4 shadow-inner focus:ring-2 focus:ring-blue-500" required>{{ old('uraian_singkat') }}</textarea>
                            </div>
                        </div>
                        <div class="mt-8 flex gap-4">
                            <button type="button" @click="step = 1" class="bg-slate-200 text-slate-600 px-10 py-3 rounded-full font-bold">&larr; Prev</button>
                            <button type="button" @click="step = 3" class="bg-blue-600 text-white px-10 py-3 rounded-full font-bold shadow-lg shadow-blue-200">Next &rarr;</button>
                        </div>
                    </div>

                    {{-- STEP 3: UPLOAD BERKAS --}}
                    <div x-show="step === 3" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95">
                        <div class="grid grid-cols-1 gap-6">
                            @foreach(['ttd' => 'TTD', 'ktp' => 'FC KTP', 'kk' => 'FC KK', 'sktm' => 'Surat Keterangan Tidak Mampu'] as $key => $label)
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase">{{ $label }} *</label>
                                <p class="text-[10px] text-slate-400 -mt-1 uppercase">Format Gambar (JPG/PNG)</p>
                                <input type="file" name="file_{{ $key }}" class="w-full bg-slate-50 border-none rounded-2xl p-4 shadow-inner focus:ring-2 focus:ring-blue-500" required>
                            </div>
                            @endforeach
                        </div>
                        <div class="mt-8 flex gap-4">
                            <button type="button" @click="step = 2" class="bg-slate-200 text-slate-600 px-10 py-3 rounded-full font-bold">&larr; Prev</button>
                            <button type="submit" class="bg-emerald-500 text-white px-10 py-3 rounded-full font-bold shadow-lg shadow-emerald-200 hover:bg-emerald-600 transition-colors">Kirim Permohonan</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>
@endsection