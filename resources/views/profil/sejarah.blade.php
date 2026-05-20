@extends('layouts.app')

@section('content')
    {{-- 1. HERO SECTION --}}
    <section class="relative h-[65vh] flex items-center overflow-hidden bg-[#2D2B29]">
        <img src="{{ asset('assets/img/gedung-rutan.jpg') }}" class="absolute inset-0 w-full h-full object-cover opacity-40 transform scale-105">
        <div class="absolute inset-0 bg-gradient-to-r from-[#2D2B29] via-[#2D2B29]/40 to-transparent"></div>
        
        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            <span class="text-[#EBB843] text-[10px] font-black uppercase tracking-[0.5em] mb-4 block">Profil Institusi</span>
            <h1 class="text-6xl md:text-8xl text-white font-black uppercase tracking-tighter leading-none">
                Sejarah <br><span class="text-[#EBB843] italic font-light">Profil Umum</span>
            </h1>
        </div>
    </section>

    {{-- 2. KONTEN UTAMA --}}
    <section class="py-24 bg-slate-50 relative overflow-hidden">
        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                
                {{-- SISI KIRI: NARASI SEJARAH --}}
                <div class="lg:col-span-7 lg:pr-10">
                    <h2 class="text-3xl md:text-4xl text-black leading-none tracking-wider mb-12">
                        <span class="font-black">Sejarah</span> 
                        <span class="font-medium ml-1">dan Perkembangan</span>
                    </h2>
                    
                    <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed space-y-6 font-normal">
                        <p class="text-justify">
                            Rumah Tahanan Negara (Rutan) Kelas I Semarang mulai berdiri pada tahun 2023 berdasarkan <strong>Surat Sekretaris Direktorat Jenderal Pemasyarakatan Nomor PAS1.OT.01.04-24</strong> tanggal 25 Mei 2023 tentang Persiapan Operasional Perubahan Nomenklatur dan Pembentukan Unit Pelaksana Teknis (UPT) Pemasyarakatan yang baru. Eksistensi institusi ini diperkuat secara yuridis dan administratif melalui <strong>Surat Nomor PAS.1-KU.01.01-1386</strong> tanggal 11 Oktober 2023 mengenai Petunjuk Pelaksanaan Satker Baru Ditjen Pemasyarakatan TA 2023, serta didukung oleh <strong>Surat Kepala Kantor Wilayah Kemenkumham Jawa Tengah Nomor W13.KU.01.01-1256</strong>. Unit ini resmi beroperasi secara fungsional setelah jajaran pejabat struktural dilantik pada 16 Oktober 2023.
                        </p>

                        <p class="text-justify">
                            Pada tahun 2024, Presiden Prabowo menerbitkan Peraturan Presiden Nomor 139 Tahun 2024 mengenai penataan tugas serta fungsi kementerian negara dalam Kabinet Merah Putih periode 2024–2029. Melalui perpres tersebut, struktur kementerian direorganisasi sehingga Kemenkumham dipisah menjadi tiga kementerian baru: Kementerian Hukum, Kementerian Hak Asasi Manusia, serta Kementerian Imigrasi dan Pemasyarakatan. Regulasi ini juga menetapkan bahwa Direktorat Jenderal Pemasyarakatan dan Direktorat Jenderal Imigrasi menjadi satu kementerian tersendiri, yaitu Kementerian Imigrasi dan Pemasyarakatan. Terbitnya perpres tersebut menjadikan Rumah Tahanan Negara Kelas I Semarang yang sebelumnya berada di bawah Kementerian Hukum dan HAM kini menjadi unit pelaksana teknis di bawah Kementerian Imigrasi dan Pemasyarakatan.
                        </p>

                        <p class="text-justify">
                            Sistem Pemasyarakatan merupakan satu rangkaian kesatuan penegakan hukum pidana. Lembaga Pemasyarakatan (Lapas) dan Rumah Tahanan Negara (Rutan), sebagai ujung tombak pelaksanaan asas pengayoman di bawah Kementerian Imigrasi dan Pemasyarakatan, bertujuan mengembalikan Warga Binaan Pemasyarakatan (WBP) sebagai warga yang baik melalui pendidikan, rehabilitasi, dan reintegrasi, sekaligus melindungi masyarakat terhadap potensi pengulangan tindak pidana.
                        </p>

                        <div class="bg-white p-8 border-l-4 border-[#EBB843]">
                            <p class="text-[#2D2B29] font-bold uppercase tracking-widest text-sm mb-2">Kerangka Operasional</p>
                            <p class="italic text-slate-600 leading-relaxed">
                                Dalam operasionalnya, Rumah Tahanan Negara Kelas I Semarang menjalankan fungsi utama yang berpijak pada tiga instrumen fundamental sebagai pilar keberhasilan institusi:
                            </p>
                        </div>
                    </div>
                </div>

                {{-- SISI KANAN: PILAR --}}
                <div class="lg:col-span-5 relative flex flex-col items-end pt-10">
                    
                    {{-- 1. PILAR PELAYANAN (GANTI LIST TRANSPARAN KE BORDER-B-4) --}}
                    <div class="relative z-30 w-full max-w-[380px] h-[320px] bg-[#2D2B29] flex flex-col justify-end p-10 mb-[-30px] translate-x-[10%] overflow-visible border-b-4 border-b-white/10">
                        <div class="absolute -right-6 -bottom-6 opacity-5 text-white pointer-events-none">
                            <i class="fa-solid fa-users-gear text-[150px]"></i>
                        </div>
                        <div class="relative z-10">
                            <div class="w-12 h-[2px] bg-[#EBB843] mb-4"></div>
                            <p class="text-white/70 text-[11px] leading-snug font-bold italic uppercase tracking-widest">
                                Penyelenggaraan pelayanan tahanan yang optimal melalui pemenuhan hak dasar dan program pembinaan kepribadian.
                            </p>
                        </div>
                        <h4 class="absolute top-20 left-10 text-[#EBB843] text-2xl font-black uppercase tracking-[0.2em]">Pelayanan</h4>
                    </div>

                    {{-- 2. KEAMANAN (GANTI LIST TRANSPARAN KE BORDER-B-4) --}}
                    <div class="relative z-20 w-full max-w-[380px] h-[320px] bg-[#EBB843] flex flex-col justify-end p-10 mb-[-30px] translate-x-[-5%] overflow-visible border-b-4 border-b-white/40">
                        <div class="absolute -right-6 -bottom-6 opacity-10 text-white pointer-events-none">
                            <i class="fa-solid fa-shield-halved text-[150px]"></i>
                        </div>
                        <div class="relative z-10">
                            <div class="w-12 h-[2px] bg-white mb-4"></div>
                            <p class="text-white text-[11px] leading-snug font-bold italic uppercase tracking-widest">
                                Mewujudkan stabilitas keamanan dan ketertiban melalui deteksi dini serta pencegahan gangguan kamtib.
                            </p>
                        </div>
                        <h4 class="absolute top-20 left-10 text-white text-2xl font-black uppercase tracking-[0.2em]">Keamanan</h4>
                    </div>

                    {{-- 3. ADMINISTRASI --}}
                    <div class="relative z-10 w-full max-w-[380px] h-[320px] bg-white flex flex-col justify-end p-10 translate-x-[10%] border border-slate-200 border-t-0 overflow-hidden">
                        <div class="absolute -right-6 -bottom-6 opacity-5 text-[#2D2B29] pointer-events-none">
                            <i class="fa-solid fa-file-signature text-[150px]"></i>
                        </div>
                        <div class="relative z-10">
                            <div class="w-12 h-[2px] bg-[#EBB843] mb-4"></div>
                            <p class="text-slate-700 text-[11px] leading-snug font-bold italic uppercase tracking-widest">
                                Pengelolaan tata usaha dan manajemen kepegawaian yang akuntabel melalui sistem informasi terpadu.
                            </p>
                        </div>
                        <h4 class="absolute top-20 left-10 text-[#2D2B29] text-2xl font-black uppercase tracking-[0.2em]">Administrasi</h4>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection