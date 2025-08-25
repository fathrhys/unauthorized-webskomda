@extends('layouts.app')

@section('content')

{{-- ====================================================================== --}}
{{-- Bagian Header & Hero                                                   --}}
{{-- ====================================================================== --}}
<div class="bg-white">
    {{-- Navbar dan Top Bar TETAP di dalam container agar rapi di tengah --}}
    <div class="container mx-auto px-6">
        {{-- Top Bar Contact --}}
        <div class="flex justify-end items-center text-sm text-gray-600 py-2 border-b">
            <div class="flex items-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-brand-red" viewBox="0 0 20 20" fill="currentColor"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" /></svg>
                <span>(+62) 31-99711858</span>
            </div>
            <div class="flex items-center space-x-2 ml-6">
                 <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-brand-red" viewBox="0 0 20 20" fill="currentColor"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" /><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" /></svg>
                <span>informasi@smktelkom-sda.sch.id</span>
            </div>
        </div>

        {{-- Navbar --}}
        <nav class="flex items-center justify-between py-4">
            <img src="{{ asset('images/logo.png') }}" alt="Logo SMK Telkom Sidoarjo" class="h-12">
            <div class="hidden md:flex items-center space-x-8 font-semibold text-gray-700">
                <a href="#" class="text-brand-red border-b-2 border-brand-red pb-1">Beranda</a>
                <a href="#" class="hover:text-brand-red transition-colors">Tentang Kami</a>
                <a href="#" class="hover:text-brand-red transition-colors">Program</a>
                <a href="#" class="hover:text-brand-red transition-colors">Alumni</a>
                <a href="#" class="hover:text-brand-red transition-colors">Informasi</a>
                <a href="#" class="hover:text-brand-red transition-colors">PPDB</a>
            </div>
            <a href="#" class="hidden md:block border border-gray-300 rounded-full px-6 py-2 font-semibold hover:bg-gray-50 transition-colors">Unduh Data</a>
        </nav>
    </div>

    {{-- Hero Section (GAMBAR FULL-WIDTH) --}}
    <div class="py-8">
        <img src="{{ asset('images/hero-beranda.png') }}" class="w-full h-auto object-cover" alt="Gedung Sekolah SMK Telkom Sidoarjo">
    </div>
</div>


{{-- ====================================================================== --}}
{{-- Sisa Konten Halaman                                                    --}}
{{-- ====================================================================== --}}
{{-- Banner CTA --}}
<div class="relative -mt-20 z-20">
    <div class="container mx-auto px-20">
        <div class="bg-brand-red rounded-3xl shadow-xl text-white text-center py-5 text-2xl font-bold">
            AYO KENALI SMK TELKOM LEBIH LANJUT!
        </div>
    </div>
</div>

{{-- Sambutan Kepala Sekolah --}}
<section class="py-24">
    <div class="container mx-auto px-6">
        <div class="flex items-center bg-white rounded-3xl shadow-lg p-8">
            <div class="w-2/5 relative">
                <div class="absolute -left-8 -top-8 bottom-8 w-40 bg-brand-red rounded-2xl z-0"></div>
                <img src="{{ asset('images/kepala-sekolah.png') }}" alt="Kepala Sekolah" class="relative z-10 rounded-2xl w-full">
            </div>
            <div class="w-3/5 pl-16">
                <h2 class="text-3xl font-bold text-brand-red mb-4">Sambutan Kepala Sekolah</h2>
                <p class="text-gray-600 leading-relaxed">
                    Kemajuan Teknologi Informasi dan Komunikasi dewasa ini telah membawa implikasi yang sangat luas terhadap berbagai aspek kehidupan termasuk di dunia pendidikan... Pemanfaatan TIK melalui web site ini, diharapkan dapat meningkatkan eksistensi SMK Telkom Sidoarjo (SKOMDA), dalam rangka mengoptimalkan peran dan fungsinya sebagai lembaga pendidikan yang berkualitas...
                    <br><br>
                    Website ini disamping memenuhi kebutuhan informasi, juga untuk memenuhi harapan publik yang membutuhkan informasi pendidikan di SKOMDA...
                    <br><br>
                    <span class="font-bold block">- Abror, M.Pd.</span>
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Profil Sekolah --}}
<section class="py-16">
    <div class="container mx-auto px-6">
        {{-- KARTU MERAH UTAMA --}}
        {{-- Menggunakan flex untuk mensejajarkan Kolom Kiri dan Kolom Kanan --}}
        <div class="bg-brand-red text-white p-8 rounded-3xl flex gap-8">

            {{-- ====================================================== --}}
            {{-- KOLOM KIRI: Video & Stats Box                          --}}
            {{-- ====================================================== --}}
            <div class="w-1/2 flex flex-col gap-6">
                {{-- Video Thumbnail --}}
                <div class="w-full">
                    <img src="{{ asset('images/video-profil.png') }}" alt="Video Profil" class="rounded-2xl w-full">
                </div>
                {{-- Stats Box --}}
                <div class="bg-brand-darkred rounded-2xl p-6 flex justify-around text-center">
                    <div>
                        <p class="text-5xl font-bold">2</p>
                        <p>Jurusan</p>
                    </div>
                    <div class="border-l border-white/30"></div>
                    <div>
                        <p class="text-5xl font-bold">717</p>
                        <p>Siswa</p>
                    </div>
                    <div class="border-l border-white/30"></div>
                    <div>
                        <p class="text-5xl font-bold">639</p>
                        <p>Alumni</p>
                    </div>
                </div>
            </div>

            {{-- ====================================================== --}}
            {{-- KOLOM KANAN: Teks & Tombol                             --}}
            {{-- ====================================================== --}}
            {{-- flex-col untuk menumpuk semua konten di kolom ini secara vertikal --}}
            <div class="w-1/2 flex flex-col">
                {{-- BARIS ATAS DARI KOLOM KANAN --}}
                <div class="flex justify-between items-center">
                    {{-- Teks "School of Digital Era" --}}
                    <div class="flex items-center gap-3">
                        <div class="bg-white/20 p-2 rounded-md">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                        <p class="text-sm font-semibold">School of Digital Era.</p>
                    </div>
                    {{-- Dotted Pattern --}}
                    <div class="grid grid-cols-6 gap-1.5">
                        @for ($i = 0; $i < 18; $i++)
                            <div class="w-2 h-2 bg-white/50 rounded-full"></div>
                        @endfor
                    </div>
                </div>

                {{-- Judul Utama --}}
                <h2 class="text-4xl font-bold mt-6 mb-4">SMK Telkom Sidoarjo</h2>
                
                {{-- Paragraf Deskripsi (flex-grow mendorong tombol ke bawah) --}}
                <p class="mb-6 leading-relaxed flex-grow">
                    SMK Telkom Sidoarjo (SKOMDA) merupakan sekolah unggulan dibidang ICT yang memiliki fasilitas pembelajaran yang modern, tenaga pengajar yang kompeten, kerjasama perusahaan yang memadahi, serta dibangun di kawasan yang kondusif dan menyenangkan untuk belajar.
                </p>
                
                {{-- Tombol Aksi --}}
                <div class="flex items-center gap-4">
                    <a href="#" class="bg-white text-brand-red font-semibold px-5 py-2.5 rounded-full hover:bg-gray-100 transition text-sm flex items-center gap-2">
                        <span>Daftar Sekarang</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                    <a href="#" class="border border-white text-white font-semibold px-5 py-2.5 rounded-full hover:bg-white/10 transition text-sm flex items-center gap-2">
                        <span>Digital Talent Program</span>
                         <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- Kompetensi Keahlian --}}
<section class="pt-48 pb-24 relative overflow-hidden">
    {{-- UKURAN GAMBAR DIUBAH DARI w-1/3 MENJADI w-1/4 --}}
    <img src="{{ asset('images/siswi-smktelkom.png') }}" alt="Siswi SMK Telkom" class="absolute right-0 top-1/2 -translate-y-1/2 w-1/4 z-0">

    <div class="container mx-auto px-6 relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-brand-red">Kompetensi Keahlian</h2>
            <p class="text-lg font-semibold text-gray-800">SMK Telkom Sidoarjo</p>
        </div>
        
        {{-- Wrapper untuk kedua blok kompetensi --}}
        <div class="space-y-12">
            
            {{-- BLOK 1: Sistem Informasi Jaringan dan Aplikasi --}}
            <div class="w-1/2 pr-8">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-16 h-16 bg-brand-red rounded-xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold">Sistem Informasi Jaringan dan Aplikasi</h3>
                        <p class="mt-2 text-gray-600">Kompetensi keahlian yang mempelajari tentang Infrastruktur, Platform, dan Layanan Cloud Computing, Sistem Internet of Things dan Keamanan Jaringan.</p>
                        <a href="#" class="inline-block mt-4 border border-brand-red text-brand-red font-semibold px-6 py-2 rounded-full hover:bg-brand-red hover:text-white transition-colors">Pelajari Lebih Lanjut ></a>
                    </div>
                </div>
            </div>

            {{-- BLOK 2: Teknik Jaringan Akses Telekomunikasi --}}
            <div class="w-1/2 pr-8">
                 <div class="flex items-start gap-4">
                     <div class="flex-shrink-0 w-16 h-16 bg-brand-red rounded-xl flex items-center justify-center">
                        {{-- IKON SVG DIGANTI DENGAN GAMBAR ic-tjat.png --}}
                        <img src="{{ asset('images/ic-tjat.png') }}" alt="Icon TJAT" class="w-8 h-8">
                     </div>
                    <div>
                        <h3 class="text-2xl font-bold">Teknik Jaringan Akses Telekomunikasi</h3>
                        <p class="mt-2 text-gray-600">Kompetensi keahlian yang mempelajari tentang basic Networking, Sistem Telekomunikasi, Jaringan Akses Kabel (Fiber Optik) dan Jaringan Akses Nirkabel (Radio dan Satelit).</p>
                         <a href="#" class="inline-block mt-4 border border-brand-red text-brand-red font-semibold px-6 py-2 rounded-full hover:bg-brand-red hover:text-white transition-colors">Pelajari Lebih Lanjut ></a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
{{-- Mengapa Harus SMK Telkom --}}
<section class="py-24">
    <div class="container mx-auto px-6">
        <div class="flex gap-12">
            
            {{-- ====================================================== --}}
            {{-- KOLOM KIRI: Visi & Misi (Tidak Berubah)                --}}
            {{-- ====================================================== --}}
            <div class="w-1/2 space-y-8">
                {{-- KARTU VISI --}}
                <div class="bg-brand-red text-white p-8 rounded-3xl relative overflow-hidden">
                    <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-white/10 rounded-full"></div>
                    <div class="absolute -bottom-16 -left-4 w-32 h-32 bg-white/5 rounded-full"></div>
                    <div class="relative z-10">
                        <h3 class="text-3xl font-bold mb-1 inline-block">Visi</h3>
                        <div class="w-16 h-0.5 bg-white/50 mb-4"></div>
                        <p class="text-xl">Mewujudkan Lulusan Tangguh, Berakhlak, dan Berwawasan Digital.</p>
                        <div class="absolute bottom-0 right-0 grid grid-cols-6 gap-1.5">
                             @for ($i = 0; $i < 12; $i++)
                                <div class="w-2 h-2 bg-white/50 rounded-full"></div>
                            @endfor
                        </div>
                    </div>
                </div>

                {{-- KARTU MISI --}}
                <div class="bg-brand-red text-white p-8 rounded-3xl relative overflow-hidden">
                    <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-white/10 rounded-full"></div>
                    <div class="absolute -bottom-16 -left-4 w-32 h-32 bg-white/5 rounded-full"></div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-3xl font-bold mb-1 inline-block">Misi</h3>
                                <div class="w-12 h-0.5 bg-white/50 mb-4"></div>
                            </div>
                            <div class="grid grid-cols-6 gap-1.5 mt-2">
                                 @for ($i = 0; $i < 18; $i++)
                                    <div class="w-2 h-2 bg-white/50 rounded-full"></div>
                                @endfor
                            </div>
                        </div>
                        <ol class="list-decimal list-inside space-y-3 text-base">
                            <li>Mengembangkan Sistem Pembinaan Peserta Didik Untuk Membentuk Lulusan Yang Berkarakter Tangguh, Berakhlak, Dan Berwawasan Digital.</li>
                            <li>Menyelenggarakan Pendidikan Dengan Kurikulum Link And Match Di Bidang Teknologi Informasi.</li>
                            <li>Mewujudkan Lulusan Yang Memiliki Pengetahuan Dan Keterampilan Siap Untuk Bekerja, Melanjutkan, Atau Wirausaha (BMW).</li>
                        </ol>
                    </div>
                </div>
            </div>

            {{-- ====================================================== --}}
            {{-- KOLOM KANAN: Keunggulan & Quote Box (STRUKTUR FINAL)   --}}
            {{-- ====================================================== --}}
            <div class="w-1/2 flex flex-col">
                <div>
                    <h2 class="text-3xl font-bold text-brand-red mb-8">Mengapa Harus SMK Telkom Sidoarjo?</h2>
                    {{-- List Keunggulan --}}
                    <div class="space-y-5">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-brand-red rounded-lg flex items-center justify-center flex-shrink-0"><img src="{{ asset('images/solar_cpu-line-duotone.png') }}" alt="Icon Kurikulum" class="w-7 h-7"></div>
                            <p class="text-lg text-gray-700">Kurikulum sesuai kebutuhan industri teknologi digital</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-brand-red rounded-lg flex items-center justify-center flex-shrink-0"><img src="{{ asset('images/lucide_school.png') }}" alt="Icon Fasilitas" class="w-7 h-7"></div>
                            <p class="text-lg text-gray-700">Fasilitas modern dan lingkungan belajar nyaman</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-brand-red rounded-lg flex items-center justify-center flex-shrink-0"><img src="{{ asset('images/stash_graduation-cap-solid.png') }}" alt="Icon Guru" class="w-7 h-7"></div>
                            <p class="text-lg text-gray-700">Guru berkompeten dan berpengalaman di bidangnya</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-brand-red rounded-lg flex items-center justify-center flex-shrink-0"><img src="{{ asset('images/heroicons-outline_trending-up.png') }}" alt="Icon Peluang" class="w-7 h-7"></div>
                            <p class="text-lg text-gray-700">Peluang besar untuk kerja, kuliah, maupun wirausaha</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-brand-red rounded-lg flex items-center justify-center flex-shrink-0"><img src="{{ asset('images/tabler_shield-check-filled.png') }}" alt="Icon Karakter" class="w-7 h-7"></div>
                            <p class="text-lg text-gray-700">Pembinaan karakter agar lulusan tangguh dan berakhlak</p>
                        </div>
                    </div>
                </div>

                {{-- CONTAINER UNTUK QUOTE DAN GAMBAR SISWI --}}
                {{-- mt-auto mendorong blok ini ke bagian bawah kolom --}}
                <div class="mt-auto pt-12">
                    
                    {{-- KOTAK QUOTE (Elemen pertama, dalam alur normal) --}}
                    <div class="border border-brand-red rounded-2xl p-8 text-center relative">
                        {{-- Tanda kutip masih bisa absolute relatif terhadap kotak ini --}}
                        <span class="text-7xl text-brand-red font-serif absolute -top-4 right-6">”</span>
                        <h3 class="text-2xl font-bold mt-8">SMK Telkom Sidoarjo, <br> tempat mimpi menjadi inovasi.</h3>
                    </div>

                    {{-- GAMBAR SISWI (Elemen kedua, di bawah kotak quote) --}}
                    {{-- Dibungkus div agar bisa diratakan ke kanan dengan mudah --}}
                    <div class="flex justify-end">
                        <img src="{{ asset('images/siswi2.png') }}" alt="Siswi SMK Telkom Sidoarjo" class="w-[280px]">
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
{{-- Berita --}}
<section class="py-24">
    <div class="container mx-auto px-6">
        <div class="flex gap-16">

            {{-- ====================================================== --}}
            {{-- KOLOM KIRI: Berita dan Prestasi Terkini                --}}
            {{-- ====================================================== --}}
            <div class="w-2/3">
                <h2 class="text-3xl font-bold mb-1">Berita dan Prestasi Terkini</h2>
                <div class="w-20 h-1 bg-brand-red mb-6"></div>
                
                {{-- Container utama untuk kolom kiri, dengan jarak antar elemen --}}
                <div class="space-y-8">

                    {{-- KARTU BERITA UTAMA (SPMB) - HORIZONTAL --}}
                    <div class="flex gap-6 items-start">
                        <div class="w-1/2 flex-shrink-0">
                            <img src="{{ asset('images/berita-spmb.png') }}" alt="Berita SPMB" class="rounded-xl w-full h-auto object-cover">
                        </div>
                        <div class="w-1/2">
                            <div class="flex items-center text-xs text-gray-500 mb-2">
                                <span class="bg-red-100 text-brand-red font-semibold px-2 py-0.5 rounded-md">Kegiatan</span>
                                <span class="mx-2">|</span>
                                <span>15 Juli 2025</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 leading-snug">Gratis Daftar, Guys! Rebut Kursi Di SPMB Batch Inden 2026/2027 SMK Telkom Sidoarjo, Sekarang! 🔥</h3>
                            <p class="text-sm text-gray-600 mt-2 line-clamp-3">Kabar Baik Buat Kamu Yang Punya Mimpi Besar Di Dunia Digital! Pendaftaran SPMB Batch Inden Tahun Ajaran 2026/2027 Di SMK Telkom Sidoarjo Resmi DIBUKA! 🎉</p>
                            <a href="#" class="inline-block mt-3 border border-gray-300 text-gray-700 font-semibold px-4 py-1.5 rounded-full hover:bg-gray-100 transition text-sm">Selengkapnya ></a>
                        </div>
                    </div>

                    {{-- GRID BERITA LAINNYA (2 KOLOM, 3 BARIS) - VERTIKAL --}}
                    <div class="grid grid-cols-2 gap-6 pt-4">
                        
                        {{-- Kartu Berita 1 --}}
                        <div class="group flex gap-4">
                            <img src="{{ asset('images/berita-2.png') }}" class="w-28 h-20 object-cover rounded-lg flex-shrink-0">
                            <div>
                                <div class="flex items-center text-xs text-gray-500 mb-1">
                                    <span class="bg-red-100 text-brand-red font-semibold px-2 py-0.5 rounded-md">Kegiatan</span>
                                </div>
                                <h4 class="font-bold text-gray-800 text-sm leading-tight group-hover:text-brand-red transition">SKOMDA Hype Start! Bukan Sekadar Kenalan, Ini Awal Perjalanan!</h4>
                            </div>
                        </div>

                        {{-- Kartu Berita 2 --}}
                        <div class="group flex gap-4">
                            <img src="{{ asset('images/berita-3.png') }}" class="w-28 h-20 object-cover rounded-lg flex-shrink-0">
                            <div>
                                <div class="flex items-center text-xs text-gray-500 mb-1">
                                    <span class="bg-red-100 text-brand-red font-semibold px-2 py-0.5 rounded-md">Kegiatan</span>
                                </div>
                                <h4 class="font-bold text-gray-800 text-sm leading-tight group-hover:text-brand-red transition">Buka Rapor, Tutup Semester, Buka Harapan Baru! 📝</h4>
                            </div>
                        </div>

                        {{-- Kartu Berita 3 --}}
                        <div class="group flex gap-4">
                            <img src="{{ asset('images/berita-4.png') }}" class="w-28 h-20 object-cover rounded-lg flex-shrink-0">
                            <div>
                                <div class="flex items-center text-xs text-gray-500 mb-1">
                                    <span class="bg-red-100 text-brand-red font-semibold px-2 py-0.5 rounded-md">Kegiatan</span>
                                </div>
                                <h4 class="font-bold text-gray-800 text-sm leading-tight group-hover:text-brand-red transition">Bukan Sekadar Tahun Baru, Ini Momen Hijrahmu! ✨</h4>
                            </div>
                        </div>

                        {{-- Kartu Berita 4 --}}
                         <div class="group flex gap-4">
                            <img src="{{ asset('images/berita-5.png') }}" class="w-28 h-20 object-cover rounded-lg flex-shrink-0">
                            <div>
                                <div class="flex items-center text-xs text-gray-500 mb-1">
                                    <span class="bg-red-100 text-brand-red font-semibold px-2 py-0.5 rounded-md">Kegiatan</span>
                                </div>
                                <h4 class="font-bold text-gray-800 text-sm leading-tight group-hover:text-brand-red transition">Langit Jadi Saksi, Angkatan V Siap Meraih Mimpi! 🎓</h4>
                            </div>
                        </div>

                        {{-- Kartu Berita 5 --}}
                        <div class="group flex gap-4">
                            <img src="{{ asset('images/berita-6.png') }}" class="w-28 h-20 object-cover rounded-lg flex-shrink-0">
                            <div>
                                <div class="flex items-center text-xs text-gray-500 mb-1">
                                    <span class="bg-red-100 text-brand-red font-semibold px-2 py-0.5 rounded-md">Kegiatan</span>
                                </div>
                                <h4 class="font-bold text-gray-800 text-sm leading-tight group-hover:text-brand-red transition">Jaringan? Aplikasi? UMKM? Semua Tuntas Di Gelar Karya P5! 💡</h4>
                            </div>
                        </div>

                        {{-- Kartu Berita 6 --}}
                        <div class="group flex gap-4">
                            <img src="{{ asset('images/berita-1.png') }}" class="w-28 h-20 object-cover rounded-lg flex-shrink-0">
                            <div>
                                <div class="flex items-center text-xs text-gray-500 mb-1">
                                    <span class="bg-red-100 text-brand-red font-semibold px-2 py-0.5 rounded-md">Kegiatan</span>
                                </div>
                                <h4 class="font-bold text-gray-800 text-sm leading-tight group-hover:text-brand-red transition">Karakter Tangguh, Jiwa Juara! Ini Dia Penilaian Karakter Ala SKOMDA! 🏆</h4>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ====================================================== --}}
            {{-- KOLOM KANAN: Berita Terpopuler                         --}}
            {{-- ====================================================== --}}
            <div class="w-1/3">
                <h2 class="text-3xl font-bold mb-1">Berita Terpopuler</h2>
                <div class="w-20 h-1 bg-brand-red mb-6"></div>
                
                <div class="space-y-1 bg-gray-50 p-4 rounded-xl">
                    <a href="#" class="flex items-start gap-4 p-3 bg-white rounded-lg group">
                        <div class="bg-brand-red text-white font-bold text-xl w-8 h-8 flex items-center justify-center rounded-md flex-shrink-0">1</div>
                        <p class="font-semibold text-gray-800 group-hover:text-brand-red transition flex-1 text-sm leading-tight">Gratis Daftar, Guys! Rebut Kursi Di SPMB Batch Inden 2026/2027 SMK Telkom Sidoarjo, Sekarang! 🔥</p>
                    </a>
                    <a href="#" class="flex items-start gap-4 p-3 bg-white rounded-lg group">
                        <div class="bg-brand-red text-white font-bold text-xl w-8 h-8 flex items-center justify-center rounded-md flex-shrink-0">2</div>
                        <p class="font-semibold text-gray-800 group-hover:text-brand-red transition flex-1 text-sm leading-tight">SKOMDA Hype Start! Bukan Sekadar Kenalan, Ini Awal Perjalanan!</p>
                    </a>
                    <a href="#" class="flex items-start gap-4 p-3 bg-white rounded-lg group">
                        <div class="bg-brand-red text-white font-bold text-xl w-8 h-8 flex items-center justify-center rounded-md flex-shrink-0">3</div>
                        <p class="font-semibold text-gray-800 group-hover:text-brand-red transition flex-1 text-sm leading-tight">Buka Rapor, Tutup Semester, Buka Harapan Baru! 📝</p>
                    </a>
                    <a href="#" class="flex items-start gap-4 p-3 bg-white rounded-lg group">
                        <div class="bg-brand-red text-white font-bold text-xl w-8 h-8 flex items-center justify-center rounded-md flex-shrink-0">4</div>
                        <p class="font-semibold text-gray-800 group-hover:text-brand-red transition flex-1 text-sm leading-tight">Bukan Sekadar Tahun Baru, Ini Momen Hijrahmu! ✨</p>
                    </a>
                    <a href="#" class="flex items-start gap-4 p-3 bg-white rounded-lg group">
                        <div class="bg-brand-red text-white font-bold text-xl w-8 h-8 flex items-center justify-center rounded-md flex-shrink-0">5</div>
                        <p class="font-semibold text-gray-800 group-hover:text-brand-red transition flex-1 text-sm leading-tight">Langit Jadi Saksi, Angkatan V Siap Meraih Mimpi! 🎓</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
{{-- Mitra Perusahaan --}}
<section class="relative bg-brand-red pt-20 pb-24 text-white mt-10 overflow-hidden">
    
    {{-- BACKGROUND BERGELOMBANG (WAVY) --}}
    <div class="absolute bottom-0 left-0 w-full z-0">
        @if(file_exists(public_path('images/mitra-wave.svg')))
            <img src="{{ asset('images/mitra-wave.svg') }}" alt="" class="w-full h-auto">
        @endif
    </div>

    {{-- KONTEN UTAMA --}}
    <div class="container mx-auto px-6 text-center relative z-10">
        <h2 class="text-3xl font-bold">Mitra Perusahaan</h2>
        <div class="w-24 h-0.5 bg-white/50 mx-auto mt-2 mb-10"></div>

        {{-- SCROLLABLE LOGO CONTAINER --}}
        <div class="flex items-center gap-8 overflow-x-auto pb-4 -mx-6 px-6 scrollbar-hide">
            
            {{-- KARTU LOGO SEKARANG TIDAK ADA PADDING (p-0) --}}
            {{-- Ukuran kartu sedikit disesuaikan untuk rasio aspek logo --}}
            
            <div class="flex-shrink-0 bg-white rounded-2xl w-56 h-24 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/telkomsel.png') }}" alt="Telkomsel" class="w-full h-full object-contain p-4">
            </div>

            <div class="flex-shrink-0 bg-white rounded-2xl w-56 h-24 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/infomedia.png') }}" alt="Infomedia" class="w-full h-full object-contain p-4">
            </div>

            <div class="flex-shrink-0 bg-white rounded-2xl w-56 h-24 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/sevima.png') }}" alt="SEVIMA" class="w-full h-full object-contain p-6">
            </div>

            <div class="flex-shrink-0 bg-white rounded-2xl w-56 h-24 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/telkom-univ.png') }}" alt="Telkom University" class="w-full h-full object-contain p-4">
            </div>

            <div class="flex-shrink-0 bg-white rounded-2xl w-56 h-24 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/telkom-Indo.png') }}" alt="Telkom Indonesia" class="w-full h-full object-contain p-4">
            </div>

            <div class="flex-shrink-0 bg-white rounded-2xl w-56 h-24 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/telkom-metra.png') }}" alt="Telkom Metra" class="w-full h-full object-contain p-5">
            </div>
            
            <div class="flex-shrink-0 bg-white rounded-2xl w-56 h-24 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/radnext.png') }}" alt="Radnext" class="w-full h-full object-contain p-5">
            </div>

        </div>
    </div>
{{-- Cerita Sukses Alumni --}}
<section class="py-24 bg-brand-softbg">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold text-brand-red mb-1">Cerita Sukses Alumni</h2>
        <div class="w-24 h-1 bg-brand-red/50 mx-auto mb-12"></div>
        
        <div class="flex justify-center gap-8 text-left">
            
            {{-- KARTU ALUMNI 1: RADEN --}}
            <div class="max-w-xl w-full bg-brand-red text-white rounded-3xl shadow-lg relative flex items-center min-h-[280px]">
                {{-- GAMBAR ALUMNI (Absolute, melayang di kiri) --}}
                <div class="w-2/5 flex-shrink-0 self-stretch">
                    {{-- POSISI DIUBAH: DARI 'top-1/2 -translate-y-1/2' MENJADI 'bottom-0' --}}
                    {{-- UKURAN DIUBAH: DARI h-[110%] MENJADI h-full --}}
                    <img src="{{ asset('images/siswa-raden.png') }}" alt="Foto Raden Tri Cahyo B." 
                         class="absolute bottom-0 -left-4 h-full w-auto object-cover z-10">
                </div>

                {{-- Area Teks --}}
                <div class="w-3/5 pl-4 pr-6 py-6 flex flex-col self-stretch">
                    <h3 class="text-lg font-bold">Raden Tri Cahyo B. | TJAT</h3>
                    <p class="text-xs text-white/80 mt-1">Bekerja Di PT.Sinergi Informasi Pratama Jaya</p>
                    
                    <div class="mt-4 text-sm leading-relaxed flex-grow">
                        <span class="text-3xl text-white/50 absolute -mt-2">“</span>
                        <p class="pl-5">
                            Saya Senang Karena Dengan Status Fresh Graduate Saya Bisa Bekerja Untuk Perusahaan Di Bidang Yang Sesuai Dengan Basic Skill Saya...
                        </p>
                    </div>
                    
                    <div class="grid grid-cols-9 gap-1.5 mt-4 self-end">
                         @for ($i = 0; $i < 18; $i++)
                            <div class="w-2 h-2 bg-white/50 rounded-full"></div>
                        @endfor
                    </div>
                </div>
            </div>

            {{-- KARTU ALUMNI 2: DAFFA --}}
            <div class="max-w-xl w-full bg-brand-red text-white rounded-3xl shadow-lg relative flex items-center min-h-[280px]">
                {{-- GAMBAR ALUMNI (Absolute, melayang di kiri) --}}
                <div class="w-2/5 flex-shrink-0 self-stretch">
                    {{-- POSISI DIUBAH: DARI 'top-1/2 -translate-y-1/2' MENJADI 'bottom-0' --}}
                    {{-- UKURAN DIUBAH: DARI h-[110%] MENJADI h-full --}}
                    <img src="{{ asset('images/siswa-daffa.png') }}" alt="Foto Mohammad Daffa Rizky" 
                         class="absolute bottom-0 -left-4 h-full w-auto object-cover z-10">
                </div>

                {{-- Area Teks --}}
                <div class="w-3/5 pl-4 pr-6 py-6 flex flex-col self-stretch">
                    <h3 class="text-lg font-bold">Mohammad Daffa Rizky | TJAT</h3>
                    <p class="text-xs text-white/80 mt-1">Bekerja Di PT.SEVIMA Surabaya Dan Melanjutkan Di Binus University Malang (Beasiswa)</p>
                    
                    <div class="mt-4 text-sm leading-relaxed flex-grow">
                        <span class="text-3xl text-white/50 absolute -mt-2">“</span>
                        <p class="pl-5">
                           Saya Senang Karena Dengan Status Fresh Graduate Saya Bisa Bekerja Untuk Perusahaan Di Bidang Yang Sesuai Dengan Basic Skill Saya...
                        </p>
                    </div>

                     <div class="grid grid-cols-9 gap-1.5 mt-4 self-end">
                         @for ($i = 0; $i < 18; $i++)
                            <div class="w-2 h-2 bg-white/50 rounded-full"></div>
                        @endfor
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
{{-- Pendaftaran CTA --}}
{{-- SECTION INI SEKARANG MEMILIKI BACKGROUND-NYA SENDIRI --}}
<section class="py-16 bg-brand-softbg">
    <div class="container mx-auto px-6">
        <div class="bg-brand-red text-white py-8 px-10 rounded-3xl flex items-center gap-8 relative overflow-hidden">
            
            {{-- Elemen Dekoratif --}}
            <div class="absolute -bottom-16 -right-16 w-64 h-64 bg-white/10 rounded-full z-0"></div>
            <div class="absolute -bottom-24 -right-8 w-64 h-64 bg-white/5 rounded-full z-0"></div>
            <div class="absolute top-8 left-8 grid grid-cols-6 gap-1.5 z-10">
                @for ($i = 0; $i < 18; $i++)
                    <div class="w-2 h-2 bg-white/50 rounded-full"></div>
                @endfor
            </div>
            
            {{-- KOLOM FOTO --}}
            <div class="w-5/12 relative z-10">
                <img src="{{ asset('images/siswi3.png') }}" alt="Siswi mendaftar di SMK Telkom Sidoarjo" class="rounded-2xl w-full">
            </div>
            
            {{-- KOLOM TEKS --}}
            <div class="w-7/12 relative z-10">
                 <h2 class="text-4xl font-bold leading-tight">Daftarkan diri Anda sekarang juga di PPDB SMK Telkom Sidoarjo.</h2>
                 <p class="mt-4 mb-8 text-lg">Mari bergabung bersama SMK Telkom Sidoarjo dan wujudkan masa depan gemilang dengan pendidikan berkualitas nan membanggakan.</p>
                 <a href="#" class="border-2 border-white text-white font-semibold px-8 py-3 rounded-full text-lg hover:bg-white hover:text-brand-red transition-colors">Daftar Sekarang!</a>
            </div>
        </div>
    </div>
</section>
{{-- Footer --}}
<footer class="relative mt-20">
    <div class="relative z-10">
        <div class="container mx-auto px-6">
            <div class="bg-white p-12 rounded-3xl shadow-lg">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="col-span-1 space-y-4">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Footer" class="h-24">
                        <p class="text-sm text-gray-700"><strong class="text-brand-red">Alamat:</strong><br>Jl. Raya Pecantingan Sekardangan, Kabupaten Sidoarjo, Jawa Timur</p>
                    </div>
                    <div class="md:col-start-2 col-span-1">
                        <h4 class="font-bold text-lg mb-4 text-brand-red inline-block border-b-2 border-brand-red/30 pb-1">Menu Utama</h4>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li><a href="#" class="hover:text-brand-red">Beranda</a></li>
                            <li><a href="#" class="hover:text-brand-red">Tentang Kami</a></li>
                            <li><a href="#" class="hover:text-brand-red">Informasi</a></li>
                            <li><a href="#" class="hover:text-brand-red">PPDB</a></li>
                        </ul>
                        <div class="mt-8">
                            <h4 class="font-bold text-lg mb-3 text-brand-red inline-block border-b-2 border-brand-red/30 pb-1">Sosial Media</h4>
                            <div class="flex items-center gap-3">
                                <a href="#" class="w-10 h-10 bg-brand-red rounded-lg flex items-center justify-center text-white hover:opacity-80 transition">IG</a>
                                <a href="#" class="w-10 h-10 bg-brand-red rounded-lg flex items-center justify-center text-white hover:opacity-80 transition">WA</a>
                                <a href="#" class="w-10 h-10 bg-brand-red rounded-lg flex items-center justify-center text-white hover:opacity-80 transition">EM</a>
                                <a href="#" class="w-10 h-10 bg-brand-red rounded-lg flex items-center justify-center text-white hover:opacity-80 transition">YT</a>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold text-lg mb-4 text-brand-red inline-block border-b-2 border-brand-red/30 pb-1">Aplikasi Siswa</h4>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li><a href="#" class="hover:text-brand-red">Mylms</a></li>
                            <li><a href="#" class="hover:text-brand-red">Siakad</a></li>
                            <li><a href="#" class="hover:text-brand-red">E-Library</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-lg mb-4 text-brand-red inline-block border-b-2 border-brand-red/30 pb-1">Hubungi Kami</h4>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li><a href="#" class="hover:text-brand-red">FAQ</a></li>
                            <li><a href="#" class="hover:text-brand-red">Kontak Pertanyaan</a></li>
                            <li><a href="#" class="hover:text-brand-red">Pusat Bantuan</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="relative -mt-24 z-0">
        @if(file_exists(public_path('images/footer-wave-copyright.svg')))
             <img src="{{ asset('images/footer-wave-copyright.svg') }}" class="w-full h-auto" alt="">
        @else
             <div class="bg-brand-red pt-32 pb-8 text-center text-sm text-white/80">
                © 2025 SMK Telkom Sidoarjo. Developed by Team Unauthorized.
            </div>
        @endif
    </div>
</footer>
@endsection