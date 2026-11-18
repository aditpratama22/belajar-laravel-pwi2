<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMI - Himpunan Mahasiswa Islam</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        hmiGreen: '#008751',
                        hmiBlack: '#111111',
                    }
                }
            }
        }
    </script>
    <!-- Font Inter & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <!-- NAVBAR -->
    <nav class="bg-hmiBlack text-white sticky top-0 z-50 shadow-md border-b-2 border-hmiGreen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-hmiGreen rounded-full flex items-center justify-center font-bold text-xl border-2 border-white">
                        HMI
                    </div>
                    <div>
                        <span class="font-extrabold text-lg tracking-wider block leading-none">HMI</span>
                        <span class="text-xs text-gray-400 font-light">Yakin Usaha Sampai</span>
                    </div>
                </div>
                <div class="hidden md:flex space-x-8 font-medium text-sm">
                    <a href="#beranda" class="hover:text-hmiGreen transition-colors">Beranda</a>
                    <a href="#tentang" class="hover:text-hmiGreen transition-colors">Tentang Kami</a>
                    <a href="#independensi" class="hover:text-hmiGreen transition-colors">Independensi</a>
                    <a href="#kegiatan" class="hover:text-hmiGreen transition-colors">Kegiatan</a>
                </div>
                <div>
                    <a href="#kontak" class="bg-hmiGreen hover:bg-green-700 text-white px-5 py-2.5 rounded-lg font-semibold text-sm transition-all shadow-lg hover:shadow-green-900/50">
                        Gabung LK-1
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section id="beranda" class="relative bg-gradient-to-br from-hmiBlack via-gray-900 to-green-950 text-white py-24 md:py-32 overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#008751_1px,transparent_1px)] [background-size:16px_16px]"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <span class="bg-hmiGreen/20 text-green-400 text-xs font-semibold px-4 py-1.5 rounded-full border border-hmiGreen/30 uppercase tracking-widest inline-block mb-4">
                Terbinanya Insan Akademis, Pencipta, Pengabdi
            </span>
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight leading-tight mb-6">
                YAKIN USAHA SAMPAI <br>
                <span class="text-hmiGreen">Tunjukkan Bakti untuk Agama & Bangsa</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 max-w-3xl mx-auto mb-10 font-light leading-relaxed">
                Wadah Perkaderan Perjuangan Mahasiswa Islam Indonesia untuk Mengembangkan Potensi Intelektual, Kepemimpinan, dan Pengabdian Masyarakat.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#tentang" class="bg-hmiGreen hover:bg-green-700 text-white font-bold px-8 py-3.5 rounded-lg transition-all shadow-lg">
                    Pelajari Selengkapnya
                </a>
                <a href="#kegiatan" class="bg-transparent hover:bg-white/10 text-white border border-gray-600 font-semibold px-8 py-3.5 rounded-lg transition-all">
                    Agenda Terbaru
                </a>
            </div>
        </div>
    </section>

    <!-- TRIDHARMA / PILAR HMI -->
    <section id="tentang" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-3">Lima Kualitas Insan Cita</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Tujuan HMI adalah terbinanya insan akademis, pencipta, pengabdi yang bernafaskan Islam dan bertanggung jawab atas terwujudnya masyarakat adil makmur yang diridhoi Allah SWT.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="p-8 rounded-2xl bg-gray-50 border border-gray-100 hover:border-hmiGreen transition-all hover:shadow-xl group">
                    <div class="w-14 h-14 bg-green-100 text-hmiGreen rounded-xl flex items-center justify-center text-2xl mb-6 group-hover:bg-hmiGreen group-hover:text-white transition-colors">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Insan Akademis</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Memiliki kemampuan intelektual yang kritis, objektif, rasional, dan berpengetahuan luas dalam menangani berbagai permasalahan.</p>
                </div>
                <!-- Card 2 -->
                <div class="p-8 rounded-2xl bg-gray-50 border border-gray-100 hover:border-hmiGreen transition-all hover:shadow-xl group">
                    <div class="w-14 h-14 bg-green-100 text-hmiGreen rounded-xl flex items-center justify-center text-2xl mb-6 group-hover:bg-hmiGreen group-hover:text-white transition-colors">
                        <i class="fa-solid fa-lightbulb"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Insan Pencipta</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Sanggup menemukan gagasan-gagasan baru yang konstruktif demi kemajuan umat, bangsa, dan perkembangan ilmu pengetahuan.</p>
                </div>
                <!-- Card 3 -->
                <div class="p-8 rounded-2xl bg-gray-50 border border-gray-100 hover:border-hmiGreen transition-all hover:shadow-xl group">
                    <div class="w-14 h-14 bg-green-100 text-hmiGreen rounded-xl flex items-center justify-center text-2xl mb-6 group-hover:bg-hmiGreen group-hover:text-white transition-colors">
                        <i class="fa-solid fa-hand-holding-heart"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Insan Pengabdi</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Ikhlas mendarmabaktikan diri bagi kepentingan masyarakat demi terwujudnya tatanan sosial yang adil dan makmur.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- STATISTIK SECTION -->
    <section class="bg-hmiBlack text-white py-16 border-y border-hmiGreen/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-extrabold text-hmiGreen mb-2">1947</div>
                    <div class="text-gray-400 text-sm font-medium">Tahun Berdiri</div>
                </div>
                <div>
                    <div class="text-4xl font-extrabold text-hmiGreen mb-2">200+</div>
                    <div class="text-gray-400 text-sm font-medium">Cabang se-Indonesia</div>
                </div>
                <div>
                    <div class="text-4xl font-extrabold text-hmiGreen mb-2">10K+</div>
                    <div class="text-gray-400 text-sm font-medium">Kader Aktif</div>
                </div>
                <div>
                    <div class="text-4xl font-extrabold text-hmiGreen mb-2">100%</div>
                    <div class="text-gray-400 text-sm font-medium">Independen</div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer id="kontak" class="bg-gray-900 text-gray-400 py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-hmiGreen rounded-full flex items-center justify-center font-bold text-white text-sm">HMI</div>
                    <span class="font-bold text-white text-lg">Himpunan Mahasiswa Islam</span>
                </div>
                <div class="text-sm">
                    &copy; {{ date('Y') }} HMI Komisariat / Cabang. All rights reserved.
                </div>
                <div class="flex space-x-4">
                    <a href="#" class="w-9 h-9 bg-gray-800 hover:bg-hmiGreen text-white rounded-full flex items-center justify-center transition-colors"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="w-9 h-9 bg-gray-800 hover:bg-hmiGreen text-white rounded-full flex items-center justify-center transition-colors"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" class="w-9 h-9 bg-gray-800 hover:bg-hmiGreen text-white rounded-full flex items-center justify-center transition-colors"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>