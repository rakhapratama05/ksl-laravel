<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ketupat Sayur Lintau - Sarapan Nikmat</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body { font-family: 'Poppins', sans-serif; }
.bg-butter { background-color: #FEF9C3; }
.text-sage { color: #577C66; }
.bg-sage { background-color: #577C66; }
.text-terra { color: #E07A5F; }

/* 🔖 FLOAT MIRING KE KIRI */
@keyframes float-left {
  0%, 100% { transform: translateY(0) rotate(-6deg); }
  50% { transform: translateY(-14px) rotate(-6deg); }
}
.float-left {
  animation: float-left 7s ease-in-out infinite;
}
.float-left:hover {
  animation-play-state: paused;
  transform: rotate(0deg);
}

/* 🔖 FLOAT MIRING KE KANAN */
@keyframes float-right {
  0%, 100% { transform: translateY(0) rotate(6deg); }
  50% { transform: translateY(-14px) rotate(6deg); }
}
.float-right {
  animation: float-right 7s ease-in-out infinite;
}
.float-right:hover {
  animation-play-state: paused;
  transform: rotate(0deg);
}
</style>

<style>
@keyframes book-flip {
  0% {
    transform: perspective(800px) rotateY(0deg) scale(1.5);
  }
  40% {
    transform: perspective(800px) rotateY(180deg) scale(1.5);
  }
  60% {
    transform: perspective(800px) rotateY(180deg) scale(1.5);
  }
  100% {
    transform: perspective(800px) rotateY(360deg) scale(1.5);
  }
}
.book-flip {
  animation: book-flip 5s ease-in-out infinite;
  transform-style: preserve-3d;
}

/* 🔖 MOTIF MAKANAN GLOBAL */
section, header, footer, body {
    background-image: url('https://www.transparenttextures.com/patterns/food.png');
    background-blend-mode: overlay; /* Agar menyatu halus dengan warna */
}
/* Kelas khusus agar motif terlihat di background putih */
.bg-bermotif {
    background-image: url('https://www.transparenttextures.com/patterns/food.png');
    background-blend-mode: multiply; /* Ini kuncinya: mode multiply */
}

</style>

</head>
<body class="bg-slate-50 text-gray-700">

<!-- ================= NAVBAR ================= -->
<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex justify-between items-center py-4">

            <!-- 🔖 LOGO + NAMA BRAND -->
            <div class="flex items-center space-0">
                <!-- LOGO -->
                <img src="/images/logoKSL.png"
                     alt="Logo Ketupat Sayur Lintau"
                     class="w-17 h-10 object-contain scale-150 origin">

                <!-- TEKS BRAND -->
                <span class="text-2xl font-bold text-yellow-500">
                    KetupatSayur<span class="text-sage">Lintau</span>
                </span>
            </div>

            <!-- MENU -->
            <div class="hidden md:flex items-center space-x-8 font-medium text-gray-600">
                <b><a href="#home" class="hover:text-yellow-500 transition">Beranda</a></b>
                <b><a href="#about" class="hover:text-yellow-500 transition">Tentang Kami</a></b>
                <b><a href="#locations" class="hover:text-yellow-500 transition">Lokasi Cabang</a></b>
            </div>

            <!-- BUTTON -->
            <a href="#locations"
               class="bg-sage text-white px-5 py-2 rounded-full shadow-md text-sm font-semibold hover:bg-green-700 transition">
                Cari Terdekat
            </a>

        </div>
    </div>
</nav>


<!-- ================= HEADER ================= -->
<header id="home" class="bg-butter bg-bermotif">
    <div class="max-w-6xl mx-auto px-4 py-16 md:py-24 flex flex-col-reverse md:flex-row items-center ">

        <div class="md:w-1/2 text-center md:text-left">
            <span class="text-terra font-bold uppercase text-100 text-4xl">Cita Rasa Asli Minang</span>
            <h1 class="text-4xl md:text-6xl font-bold text-gray-800 mt-4 mb-6">
                Sarapan Hangat <br>
                <span class="text-yellow-500">Penuh Nikmat</span>
            </h1>
            <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                "Di Kedai Ketupat Sayur Lintau, kami percaya kebahagiaan bermula dari sarapan yang memuaskan. Demi melestarikan cita rasa asli, kami menyajikan Ketupat Sayur dengan kuah gulai kental resep warisan sebagai menu andalan, dilengkapi pilihan Soto yang segar dan Bubur Ayam yang lembut. Kami berkomitmen menggunakan bahan-bahan terbaik agar setiap suapan menghadirkan semangat baru bagi pagi Anda dan keluarga."
            </p>
            <a href="#locations"
               class="inline-block bg-yellow-500 text-white px-8 py-3 rounded-full font-semibold shadow-lg hover:bg-yellow-600">
                Kunjungi Kami
            </a>
        </div>

        <div class="md:w-1/2 mb-10 md:mb-0 flex justify-center">
            <img src="/images/framework1.JPG"
                 class="rounded-3xl shadow-2xl rotate-2 hover:rotate-0 transition duration-500 border-4 border-white h-80 w-full md:w-96 object-cover">
        </div>

    </div>
</header>

<!-- ================= TENTANG KSL ================= -->
<section id="about" class="relative py-20 bg-white overflow-hidden">
    <div class="absolute inset-0 opacity-10 z-0"
         style="background-image: url('https://www.transparenttextures.com/patterns/food.png');">
    </div>

    <!-- 🔖 GAMBAR KIRI -->
    <img src="/images/framework2.jpeg"
         class="hidden lg:block absolute left-[50px] top-32
            w-[350px] h-[280px]
            rounded-3xl shadow-2xl border-4 border-white
            object-cover
            float-left">


    <!-- 🔖 GAMBAR KANAN -->
    <img src="/images/framework4.JPG"
         class="hidden lg:block absolute right-[50px] top-32
            w-[350px] h-[280px]
            rounded-3xl shadow-2xl border-4 border-white
            object-cover
            float-right">

    <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">
            Tentang <span class="text-sage">KSL</span>
        </h2>

        <p class="text-gray-600 leading-loose text-lg"><b>
            Ketupat Sayur Lintau berdiri sejak tahun 2010 dan membawa cita rasa khas Lintau, Sumatera Barat. Pada awalnya, Ketupat Sayur Lintau ini bukanlah sebuah warung tetapi pedagang kaki lima yang mendorong gerobak setiap hari. Pelan tapi pasti, usaha ini semakin sukses dan berjaya. Puncaknya, warung ini telah berkembang menjadi 5 cabang dan semuanya sukses dan ramai.
        </p></b>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
            <div class="p-6 bg-yellow-50 rounded-xl">
                <div class="text-4xl mb-4">🥥</div>
                <h3 class="font-bold mb-2">Santan Murni</h3>
                <p class="text-sm text-gray-500">Diperas segar setiap pagi.</p>
            </div>
            <div class="p-6 bg-green-50 rounded-xl">
                <div class="text-4xl mb-4">🌶️</div>
                <h3 class="font-bold mb-2">Rempah Pilihan</h3>
                <p class="text-sm text-gray-500">Asli Minang.</p>
            </div>
            <div class="p-6 bg-red-50 rounded-xl">
                <div class="text-4xl mb-4">🕰️</div>
                <h3 class="font-bold mb-2">Selalu Hangat</h3>
                <p class="text-sm text-gray-500">Disajikan panas.</p>
            </div>
        </div>
    </div>
</section>

<!-- ================= LOKASI ================= -->
<section id="locations" class="relative py-20 bg-gray-50 overflow-hidden">

<!-- 🔖 GAMBAR KIRI -->
    <img src="/images/framework5.jpeg"
         class="hidden lg:block absolute left-[60px] top-[500px]
            w-[300px] h-[210px]
            rounded-3xl shadow-2xl border-4 border-white
            object-cover
            float-left">


<!-- 🔖 GAMBAR KANAN -->
<img src="/images/framework6.jpeg"
         class="hidden lg:block absolute right-[60px] top-[500px]
            w-[300px] h-[210px]
            rounded-3xl shadow-2xl border-4 border-white
            object-cover
            float-right">


    <div class="max-w-6xl mx-auto px-4 relative z-10">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800">
                Lokasi <span class="text-yellow-500">Cabang Kami</span>
            </h2>
            <p class="text-gray-500 mt-2">
                Temukan kedai terdekat dari lokasi Anda.
            </p>
        </div>

        <!-- 🔖 KARTU CABANG (TIDAK DIUBAH) -->
        <div class="flex flex-wrap justify-center gap-6">
            @forelse($branches as $branch)
            <div class="w-full md:w-[45%] lg:w-[31%] bg-white rounded-2xl shadow-lg overflow-hidden border flex flex-col">
                <div class="h-32 bg-sage relative overflow-hidden">
    <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/food.png')]"></div>

    <div class="absolute bottom-4 left-4 text-white font-bold text-xl pr-4 z-10">
        {{ $branch->nama_cabang }}
    </div>
</div>
                <div class="p-6">
                    <p class="text-sm text-gray-600 mb-2">{{ $branch->alamat }}</p>
                    <p class="text-sm text-gray-500 mb-6">Buka: {{ $branch->jam_buka }}</p>
                    <a href="{{ $branch->link_maps }}" target="_blank"
                       class="block text-center bg-yellow-100 text-yellow-700 py-3 rounded-xl font-semibold hover:bg-yellow-500 hover:text-white">
                        Lihat di Google Maps
                    </a>
                </div>
            </div>
            @empty
            <p class="text-gray-400">Belum ada data cabang.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="bg-gray-800 text-white py-10">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h3 class="text-2xl font-bold text-yellow-400 mb-4">
            Ketupat Sayur Lintau
        </h3>
        <p class="text-gray-400 mb-6">
            AWALI PAGIMU DENGAN YANG HANGAT DAN PASTI ENAK.
        </p>
        <div class="border-t border-gray-700 pt-6 text-sm text-gray-500">
            &copy; {{ date('Y') }} OLEH KELOMPOK 3 – Laravel
        </div>
    </div>
</footer>

</body>
</html>
