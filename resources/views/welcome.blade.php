<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Kinerja BRMP-PKH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<!-- Mengubah background utama menjadi krem kehijauan muda -->
<body class="bg-[#F4F7F2] text-gray-900 antialiased font-sans relative overflow-x-hidden">

    {{-- Tambahan CSS Khusus untuk Animasi Floating Blobs --}}
    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 10s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>

    {{-- Elemen Background Animasi yang disesuaikan dengan tone Hijau --}}
<div class="fixed inset-0 z-[-1] overflow-hidden pointer-events-none">

    {{-- Blob 1 (Hijau Aksen) --}}
    <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-[#4F8A28] rounded-full mix-blend-multiply filter blur-[128px] opacity-20 animate-blob"></div>

    {{-- Blob 2 (Hijau Tua) --}}
    <div class="absolute top-[10%] right-[-5%] w-[500px] h-[500px] bg-[#375024] rounded-full mix-blend-multiply filter blur-[128px] opacity-20 animate-blob animation-delay-2000"></div>

    {{-- Blob 3 (Hijau Muda/Olive) --}}
    <div class="absolute bottom-[-20%] left-[30%] w-[500px] h-[500px] bg-[#88A867] rounded-full mix-blend-multiply filter blur-[128px] opacity-20 animate-blob animation-delay-4000"></div>
</div>


  {{-- Elemen Background Animasi yang disesuaikan dengan tone Hijau --}}
    <div class="fixed inset-0 z-[-1] overflow-hidden pointer-events-none">
        <!-- ... (Kode Blob Biarkan Sama) ... -->
    </div>

   {{-- Tambahkan CSS ini di dalam tag <head> atau persis di atas tag <header> --}}
   {{-- Tambahkan atau Ganti CSS ini di dalam tag <head> atau di atas tag <header> --}}
    <style>
        /* Animasi Kambing: Berjalan dari kiri ke tengah, berhenti, lalu menghilang */
        @keyframes goatMeet {
            0% { left: -50px; opacity: 0; transform: scaleX(-1); }
            10% { opacity: 1; transform: scaleX(-1); }
            40% { left: calc(50% - 110px); opacity: 1; transform: scaleX(-1); } /* Berhenti di kiri tengah */
            70% { left: calc(50% - 110px); opacity: 1; transform: scaleX(-1); } /* Diam saat teks muncul */
            80% { opacity: 0; transform: scaleX(-1); }
            100% { left: -50px; opacity: 0; transform: scaleX(-1); }
        }

        /* Animasi Sapi: Berjalan dari kanan ke tengah, berhenti, lalu menghilang */
        @keyframes cowMeet {
            0% { right: -50px; opacity: 0; transform: scaleX(1); }
            10% { opacity: 1; transform: scaleX(1); }
            40% { right: calc(50% - 110px); opacity: 1; transform: scaleX(1); } /* Berhenti di kanan tengah */
            70% { right: calc(50% - 110px); opacity: 1; transform: scaleX(1); } /* Diam saat teks muncul */
            80% { opacity: 0; transform: scaleX(1); }
            100% { right: -50px; opacity: 0; transform: scaleX(1); }
        }

        /* Animasi Teks: Muncul perlahan setelah kedua hewan bertemu di tengah */
        @keyframes textAppear {
            0%, 38% { opacity: 0; transform: translateX(-50%) scale(0.8); }
            45%, 65% { opacity: 1; transform: translateX(-50%) scale(1); } /* Muncul penuh */
            72%, 100% { opacity: 0; transform: translateX(-50%) scale(0.8); }
        }

        .goat-animation {
            animation: goatMeet 12s infinite ease-out;
        }

        .cow-animation {
            animation: cowMeet 12s infinite ease-out;
        }

        .text-animation {
            animation: textAppear 12s infinite ease-in-out;
        }
    </style>

    {{-- HEADER DENGAN OPTIMASI MOBILE (ANTI-BENTROK) --}}
    <header x-data="{ scrolled: false }"
            @scroll.window="scrolled = (window.pageYOffset > 20)"
            :class="{ 'shadow-sm border-b border-[#DCE5D6]/50': scrolled, 'border-b border-transparent': !scrolled }"
            class="sticky top-0 z-50 w-full bg-[#F4F7F2]/85 backdrop-blur-md transition-all duration-300 relative">

        {{-- PERUBAHAN 1: Menambahkan 'hidden md:block' agar animasi HANYA muncul di layar desktop/tablet --}}
        <div class="hidden md:block absolute inset-0 overflow-hidden pointer-events-none z-0">

            <!-- Teks yang muncul di tengah atas hewan -->
            <div class="absolute left-1/2 bottom-8 text-center text-[11px] md:text-xs font-bold text-[#375024] tracking-wider whitespace-nowrap bg-[#F4F7F2]/90 px-3 py-1 rounded-full border border-[#DCE5D6]/60 shadow-sm text-animation">
                Pusat Perakitan dan Modernisasi Peternakan dan Kesehatan Hewan
            </div>

            <!-- Kambing -->
            <div class="absolute bottom-1 text-xl goat-animation">🐐</div>

            <!-- Sapi -->
            <div class="absolute bottom-1 text-2xl cow-animation">🐄</div>

        </div>

        {{-- Konten Utama Navigasi --}}
        {{-- PERUBAHAN 2: Mengatur ulang padding (px-4 py-3) di mobile agar lebih hemat ruang --}}
        <nav class="relative z-10 max-w-6xl mx-auto px-4 py-3 md:px-6 md:py-4 flex justify-between items-center gap-2">

            <div class="flex items-center gap-2 sm:gap-3 font-bold text-base sm:text-xl shrink-0">
                @if(file_exists(public_path('storage/images/logo_welcome/logo.png')))
                    <img src="{{ asset('storage/images/logo_welcome/logo.png') }}" alt="Logo" class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg object-cover bg-white shadow-sm">
                @else
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg bg-[#4F8A28] flex items-center justify-center text-white text-sm sm:text-base shadow-sm">T</div>
                @endif

                <span class="text-[#375024] hidden sm:inline">Portal Kinerja</span>
            </div>

            {{-- PERUBAHAN 3: Menyesuaikan ukuran teks dan tombol di HP agar pas dan tidak memakan tempat --}}
            <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                <a href="{{ route('login') }}" class="text-xs sm:text-sm font-semibold text-gray-600 hover:text-[#4F8A28] transition py-1">
                    Login
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="text-xs sm:text-sm font-semibold bg-[#375024] text-white px-3 py-2 sm:px-5 sm:py-2.5 rounded-xl hover:bg-[#4F8A28] hover:shadow-lg transition-all shadow-md transform hover:-translate-y-0.5 duration-200 whitespace-nowrap">
                        Daftar Akun Pegawai
                    </a>
                @endif
            </div>
        </nav>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-10">
        <!-- ... (Lanjutan kode main / hero section) ... -->
    <main class="max-w-6xl mx-auto px-6 py-10">

        {{-- Hero Section --}}
        <div class="mb-12">
            <h1 class="text-4xl font-bold mb-4 text-[#375024]">Portal Penilaian Kinerja</h1>
            <p class="text-1xl font-bold mb-2 text-[#737964]">Core Value ASN, Transparansi penilaian dan apresiasi untuk Pegawai berprestasi di lingkungan kerja kita.</p>
        </div>

        {{-- Section: Pegawai Terbaik --}}
        <section class="mb-16">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-[#375024]">Pegawai Terbaik Bulan Ini</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Kartu Pegawai Terbaik --}}
                <div class="bg-white p-6 rounded-2xl border border-[#DCE5D6] shadow-sm flex items-center gap-4 col-span-2">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-tr from-[#88A867] to-[#4F8A28] flex items-center justify-center text-white text-2xl font-bold shadow-inner">
                        SBR
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">SOBARI</h3>
                        <p class="text-sm text-gray-500">Operator Layanan Operasional</p>
                        <span class="inline-block mt-2 px-3 py-1 bg-[#E8F0E4] text-[#375024] text-xs font-bold rounded-full">Nilai SKP : Sangat Baik</span>
                    </div>
                </div>

                {{-- Info Ringkas --}}
                <div class="bg-[#375024] p-6 rounded-2xl text-white shadow-lg">
                    <p class="text-[#DCE5D6] text-sm mb-1">Total Karyawan Dinilai</p>
                    <h4 class="text-3xl font-bold mb-4">16</h4>
                    <p class="text-xs text-[#B9D0A8]">Periode Penilaian: Juni 2026</p>
                </div>
            </div>
        </section>

{{-- Slideshow Pengumuman --}}
<div x-data="{
    activeSlide: 1,
    slides: [
        {
            id: 1,
            title: 'Jadwal Penilaian Kinerja',
            desc: 'Evaluasi periode Juni 2026 akan ditutup pada tanggal 03 awal bulan. Segera lengkapi data Anda!',
            image: '{{ asset('storage/images/pengemuman_welcome/pengumuman1.png') }}'
        },
        {
            id: 2,
            title: 'Selamat untuk Pegawai Terbaik!',
            desc: 'Kami ucapkan selamat kepada Achmad Darma Supriatno yang meraih predikat terbaik bulan ini.',
            image: '{{ asset('storage/pegawai-terbaik.png') }}'
        },
        {
            id: 3,
            title: 'Peningkatan Sistem',
            desc: 'Aplikasi akan menjalani pemeliharaan rutin pada hari Sabtu pukul 22.00 WIB untuk performa lebih baik.',
            image: '' // <-- Biarkan kosong jika pengumuman ini tidak butuh gambar
        }
    ]
}"
x-init="setInterval(() => { activeSlide = activeSlide === slides.length ? 1 : activeSlide + 1 }, 5000)"
class="w-full max-w-6xl mx-auto px-6 mb-12">

    <div class="relative bg-white border border-[#DCE5D6] rounded-3xl p-8 shadow-sm overflow-hidden">
        <h3 class="text-xs font-bold text-[#4F8A28] uppercase tracking-widest mb-4 flex items-center gap-2">
            <span class="animate-pulse">●</span> Pengumuman Penting
        </h3>
{{-- Slide Content --}}
        {{-- PERUBAHAN 1: Atur tinggi dinamis, h-[320px] untuk layar kecil/HP, dan md:h-48 untuk laptop --}}
        <div class="relative h-[320px] md:h-48 w-full mt-4">
            <template x-for="slide in slides" :key="slide.id">
                <div x-show="activeSlide === slide.id"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0 absolute"
                     {{-- PERUBAHAN 2: Tambahkan 'top-0 left-0' agar konten selalu menempel di bawah judul --}}
                     class="absolute top-0 left-0 w-full flex flex-col md:flex-row items-center gap-5 md:gap-6">

                    <template x-if="slide.image">
                        <img :src="slide.image" :alt="slide.title"
                             class="w-full md:w-72 h-40 md:h-48 rounded-2xl object-cover shrink-0 border border-[#DCE5D6] shadow-sm">
                    </template>

                    {{-- Area Teks --}}
                    <div class="flex-1 w-full text-center md:text-left mt-2 md:mt-0">
                        <h2 class="text-xl md:text-2xl font-bold mb-2 text-[#375024]" x-text="slide.title"></h2>
                        <p class="text-gray-500 text-sm md:text-base leading-relaxed" x-text="slide.desc"></p>
                    </div>

                </div>
            </template>
        </div>
    </div>
</div>
        {{-- Section: Info Lainnya (Grid) --}}
{{-- Tambahkan 'items-stretch' agar tinggi kartu selalu sama --}}
<section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">

    {{-- Fungsi untuk kartu --}}
    @php
        $cards = [
            ['icon' => '📅', 'title' => 'Jadwal Penilaian', 'desc' => 'Evaluasi dilakukan setiap tanggal 03 awal bulan.'],
            ['icon' => '📈', 'title' => 'Indikator Kinerja', 'desc' => 'KPI diukur dari ketepatan waktu, kualitas, dan kolaborasi.'],
            ['icon' => 'logo', 'title' => 'Pegawai BerAkhlak', 'desc' => '"Berakhlak" secara umum berarti memiliki akhlak, moral, atau budi pekerti yang baik. Dalam konteks profesional di Indonesia, istilah ini merujuk pada core values (nilai-nilai dasar) Aparatur Sipil Negara (ASN) yang ditetapkan pemerintah sebagai fondasi budaya kerja.'],
            ['icon' => '🛡️', 'title' => 'Integritas', 'desc' => 'Menjunjung tinggi etika dan kejujuran dalam bekerja.']
        ];
    @endphp

    @foreach($cards as $card)
        {{-- Gunakan flex flex-col agar konten di dalamnya bisa diatur --}}
        <div class="bg-white p-8 rounded-3xl border border-[#DCE5D6] flex flex-col shadow-sm hover:shadow-md transition-shadow">

            {{-- Bagian Ikon / Logo --}}
            <div class="mb-5">
                @if($card['icon'] === 'logo')
                    <img src="{{ asset('storage/images/logo_welcome/logo2.png') }}" alt="Logo" class="w-12 h-12 object-contain">
                @else
                    <div class="text-3xl">{{ $card['icon'] }}</div>
                @endif
            </div>

            {{-- Bagian Teks --}}
            <h3 class="font-bold text-lg mb-2 text-[#375024]">{{ $card['title'] }}</h3>
            {{-- Gunakan flex-grow agar paragraf memenuhi sisa ruang yang ada --}}
            <p class="text-sm text-gray-500 leading-relaxed flex-grow">
                {{ $card['desc'] }}
            </p>
        </div>
    @endforeach

</section>

    </main>

    <footer class="text-center py-10 text-xs text-[#88A867]">
        TaskHub Performance System &copy; 2026
    </footer>

</body>
</html>
