<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dormitory || Universitas Buddhi Dharma</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="//unpkg.com/alpinejs" defer></script>
    
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; }
        
        /* --- UBD COLORS --- */
        .bg-ubd-red { background-color: #991b1b; }
        .text-ubd-red { color: #991b1b; }
        .hover-ubd-red:hover { background-color: #7f1d1d; }
        .border-ubd-red { border-color: #991b1b; }
        
        [x-cloak] { display: none !important; }
        
        /* Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #991b1b; border-radius: 4px; }

        /* --- HERO SLIDESHOW ANIMATION --- */
        .bg-slide {
            transition: opacity 1.5s ease-in-out, transform 6s ease-in-out;
            background-size: cover;
            background-position: center;
        }
        .active-slide { opacity: 1; transform: scale(1.05); z-index: 1; }
        .inactive-slide { opacity: 0; transform: scale(1); z-index: 0; }

        /* --- FACILITIES ARROW SHAPE --- */
        .arrow-shape-right {
            clip-path: polygon(0% 0%, 85% 0%, 100% 50%, 85% 100%, 0% 100%);
            -webkit-clip-path: polygon(0% 0%, 85% 0%, 100% 50%, 85% 100%, 0% 100%);
        }
        .arrow-shape-left {
            clip-path: polygon(15% 0%, 100% 0%, 100% 100%, 15% 100%, 0% 50%);
            -webkit-clip-path: polygon(15% 0%, 100% 0%, 100% 100%, 15% 100%, 0% 50%);
        }
        
        @media (max-width: 640px) {
            .arrow-shape-right, .arrow-shape-left {
                clip-path: none;
                -webkit-clip-path: none;
                border-radius: 10px;
            }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800" 
      x-data="{ 
          showLoginWarning: false, 
          showRegisterModal: false,
          showSuccessModal: {{ session('success') ? 'true' : 'false' }},
          showErrorModal: {{ $errors->any() ? 'true' : 'false' }}
      }">

    <nav class="w-full bg-white shadow-md sticky top-0 z-40 transition-all duration-300">
        <div class="container mx-auto px-4 lg:px-12 py-3 flex justify-between items-center">
            <a href="#" class="flex items-center gap-3 group">
                <img src="logo.png" alt="Logo UBD" class="h-10 md:h-12 w-auto object-contain transition-transform group-hover:scale-105">
                <div class="flex flex-col justify-center">
                    <span class="text-base md:text-lg font-extrabold text-gray-900 leading-tight tracking-tight">
                        UNIVERSITAS <span class="text-ubd-red">BUDDHI DHARMA</span>
                    </span>
                    <span class="text-[10px] md:text-xs font-semibold text-gray-500 tracking-widest uppercase">
                        Dormitory Services
                    </span>
                </div>
            </a>

            <div class="hidden xl:flex items-center gap-8 text-sm font-bold text-gray-700 uppercase tracking-wide">
                <a href="#homepage" class="text-ubd-red border-b-2 border-ubd-red transition">Home</a>
                <a href="#fasilitas" class="hover:text-ubd-red transition">Fasilitas</a>
                <a href="#tipe-kamar" class="hover:text-ubd-red transition">Tipe Kamar</a>
                <a href="#syarat" class="hover:text-ubd-red transition">Alur Pendaftaran</a>
            </div>

            <div class="hidden md:flex items-center gap-3">
                <button @click="showRegisterModal = true" class="text-ubd-red border border-ubd-red hover:bg-red-50 px-5 py-2.5 rounded-md font-bold text-sm uppercase tracking-wide transition">
                    Daftar Akun
                </button>
                <a href="#login-portal" class="bg-ubd-red hover-ubd-red text-white px-6 py-2.5 rounded-md font-bold text-sm uppercase tracking-wide shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">
                    Login Portal
                </a>
            </div>
        </div>
    </nav>

    <header id="homepage" 
            class="relative w-full h-[600px] flex items-center justify-center text-center px-4 overflow-hidden"
            x-data="{ 
                currentSlide: 0, 
                images: [ 'UBD2.jpg', 'UBD.jpg', 'Kamar.jpg' ],
                init() { setInterval(() => { this.currentSlide = (this.currentSlide + 1) % this.images.length; }, 5000); }
            }">

        <div class="absolute inset-0 w-full h-full z-0 bg-gray-900">
            <template x-for="(img, index) in images" :key="index">
                <div class="absolute inset-0 w-full h-full bg-slide"
                     :style="`background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('${img}')`"
                     :class="currentSlide === index ? 'active-slide' : 'inactive-slide'">
                </div>
            </template>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto text-white" data-aos="fade-up">
            <span class="block text-yellow-400 font-bold tracking-widest uppercase mb-4 text-sm md:text-base">Kenyamanan & Keamanan Prioritas Kami</span>
            <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight drop-shadow-lg">
                Dormitory Universitas <br> Buddhi Dharma
            </h1>
            <p class="text-lg md:text-xl text-gray-200 mb-8 max-w-2xl mx-auto leading-relaxed font-light">
                Fasilitas hunian eksklusif yang terintegrasi dengan lingkungan kampus, mendukung kesuksesan akademik Mahasiswa dan Dosen.
            </p>
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <button @click="showRegisterModal = true" class="bg-yellow-500 hover:bg-yellow-400 text-gray-900 px-8 py-3 rounded-full font-bold transition shadow-lg transform hover:scale-105">
                    Daftar Sekarang
                </button>
                <a href="#login-portal" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-ubd-red px-8 py-3 rounded-full font-bold transition transform hover:scale-105">
                    Login Portal
                </a>
            </div>
        </div>
        
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none rotate-180 z-20">
            <svg class="relative block w-[calc(100%+1.3px)] h-[60px]" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="fill-gray-50"></path>
            </svg>
        </div>
    </header>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6 lg:px-12 text-center max-w-4xl" data-aos="fade-up">
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Tentang Asrama</h2>
            <div class="h-1 w-20 bg-ubd-red mx-auto mb-8"></div>
            <p class="text-gray-600 leading-relaxed text-lg">
                Dormitory Universitas Buddhi Dharma dikelola langsung oleh pihak universitas untuk memberikan tempat tinggal yang <span class="font-bold text-ubd-red">aman, nyaman, dan terjangkau</span>. Asrama ini dikhususkan bagi mahasiswa dan dosen dari luar kota agar lebih mudah beraktivitas di lingkungan kampus.
            </p>
        </div>
    </section>

    <section id="fasilitas" class="py-16 lg:py-24 bg-white overflow-hidden relative">
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10 opacity-30">
            <div class="absolute top-0 right-0 w-96 h-96 bg-gray-100 rounded-full blur-3xl translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-red-50 rounded-full blur-3xl -translate-x-1/2 translate-y-1/2"></div>
        </div>

        <div class="container mx-auto px-6 lg:px-12">
            <div class="text-left mb-16" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800">Keunggulan Dormitory</h2>
                <div class="h-1 w-20 bg-ubd-red mt-2"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-20">
                <div class="text-right lg:order-1 order-2" data-aos="fade-right">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Fasilitas Lengkap & Modern</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mb-6">
                        Dilengkapi fasilitas penunjang kegiatan perkuliahan seperti akses internet cepat, dapur bersama bersih, dan ruang belajar nyaman.
                    </p>
                    <a href="#tipe-kamar" class="inline-block bg-ubd-red hover:bg-red-900 text-white text-xs font-bold py-3 px-6 rounded-sm shadow transition duration-300">
                        Lihat Lebih Lanjut
                    </a>
                </div>
                
                <div class="relative lg:order-2 order-1" data-aos="fade-left">
                    <div class="arrow-shape-right w-full h-64 lg:h-80 relative overflow-hidden shadow-xl group">
                        <img src="UBD2.jpg" alt="Fasilitas" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent to-black/10 group-hover:to-black/0 transition"></div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="relative" data-aos="fade-right">
                    <div class="arrow-shape-left w-full h-64 lg:h-80 relative overflow-hidden shadow-xl group">
                        <img src="pantry.jpg" alt="Lingkungan" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                         <div class="absolute inset-0 bg-gradient-to-l from-transparent to-black/10 group-hover:to-black/0 transition"></div>
                    </div>
                </div>

                <div class="text-left" data-aos="fade-left">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Lingkungan Aman & Nyaman</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mb-6">
                        Prioritas keamanan dengan CCTV 24 jam dan penjagaan. Dikelola profesional untuk memastikan kenyamanan istirahat penghuni.
                    </p>
                    <a href="#syarat" class="inline-block bg-ubd-red hover:bg-red-900 text-white text-xs font-bold py-3 px-6 rounded-sm shadow transition duration-300">
                        Baca Ketentuan
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="tipe-kamar" class="py-20 bg-gray-50">
        <div class="container mx-auto px-6 lg:px-12">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800">Pilihan Kamar</h2>
                <p class="text-gray-500 mt-2 text-sm">Tersedia dua tipe kamar standar mahasiswa.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 flex flex-col" data-aos="fade-up">
                    <div class="relative h-64 overflow-hidden">
                        <img src="NON-AC.jpg" alt="Kamar Non-AC" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                        <div class="absolute top-4 left-4 bg-gray-800 text-white text-xs font-bold px-3 py-1 rounded-full">TIPE A</div>
                    </div>
                    <div class="p-8 flex-grow flex flex-col">
                        <div class="mb-4">
                            <h3 class="text-xl font-bold text-gray-900">Kamar NON-AC</h3>
                            <p class="text-sm text-gray-500 mt-1">Pilihan ekonomis dengan sirkulasi udara alami.</p>
                        </div>
                        <div class="w-full h-px bg-gray-100 mb-6"></div>
                        <ul class="space-y-3 mb-8 flex-grow">
                            <li class="flex items-center text-sm text-gray-600 gap-3"><span class="w-2 h-2 bg-gray-300 rounded-full"></span>Kasur & Bantal</li>
                            <li class="flex items-center text-sm text-gray-600 gap-3"><span class="w-2 h-2 bg-gray-300 rounded-full"></span>Lemari Pakaian 2 Pintu</li>
                            <li class="flex items-center text-sm text-gray-600 gap-3"><span class="w-2 h-2 bg-gray-300 rounded-full"></span>Meja Belajar & Kursi</li>
                            <li class="flex items-center text-sm text-gray-600 gap-3"><span class="w-2 h-2 bg-green-500 rounded-full"></span><b>Kipas Angin Ceiling</b></li>
                        </ul>
                        <div class="mt-auto">
                            <p class="text-xs text-gray-400 mb-1">Harga per bulan</p>
                            <div class="flex items-center justify-between">
                                <h4 class="text-2xl font-bold text-ubd-red">Rp 1.000.000</h4>
                                <a href="#login-portal" @click="showLoginWarning = true" class="px-6 py-2 border border-gray-300 text-gray-700 text-sm font-bold rounded-lg hover:bg-gray-900 hover:text-white transition">Pilih</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 flex flex-col relative" data-aos="fade-up" data-aos-delay="100">
                    <div class="absolute top-0 left-0 w-full h-1 bg-ubd-red"></div>
                    <div class="relative h-64 overflow-hidden">
                        <img src="AC.webp" alt="Kamar AC" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                        <div class="absolute top-4 left-4 bg-ubd-red text-white text-xs font-bold px-3 py-1 rounded-full">TIPE B (RECOMMENDED)</div>
                    </div>
                    <div class="p-8 flex-grow flex flex-col">
                        <div class="mb-4">
                            <h3 class="text-xl font-bold text-gray-900">Kamar Dengan AC</h3>
                            <p class="text-sm text-gray-500 mt-1">Kenyamanan maksimal dengan pendingin ruangan.</p>
                        </div>
                        <div class="w-full h-px bg-gray-100 mb-6"></div>
                        <ul class="space-y-3 mb-8 flex-grow">
                            <li class="flex items-center text-sm text-gray-600 gap-3"><span class="w-2 h-2 bg-gray-300 rounded-full"></span>Kasur Springbed Premium</li>
                            <li class="flex items-center text-sm text-gray-600 gap-3"><span class="w-2 h-2 bg-gray-300 rounded-full"></span>Lemari Pakaian Besar</li>
                            <li class="flex items-center text-sm text-gray-600 gap-3"><span class="w-2 h-2 bg-gray-300 rounded-full"></span>Meja Belajar Luas</li>
                            <li class="flex items-center text-sm text-gray-600 gap-3"><span class="w-2 h-2 bg-blue-500 rounded-full"></span><b>Air Conditioner (AC)</b></li>
                        </ul>
                        <div class="mt-auto">
                            <p class="text-xs text-gray-400 mb-1">Harga per bulan</p>
                            <div class="flex items-center justify-between">
                                <h4 class="text-2xl font-bold text-ubd-red">Rp 1.500.000</h4>
                                <a href="#login-portal" @click="showLoginWarning = true" class="px-6 py-2 bg-ubd-red text-white text-sm font-bold rounded-lg hover:bg-red-900 transition shadow-md shadow-red-200">Pilih</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section id="syarat" class="py-16 lg:py-24 bg-white">
        <div class="container mx-auto px-6 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <div data-aos="fade-right">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                        <span class="bg-gray-900 text-white w-8 h-8 flex items-center justify-center rounded text-sm">i</span>
                        Prosedur Pendaftaran
                    </h3>
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-5 mb-8 rounded-r-md">
                        <p class="text-sm text-gray-700"><strong>Perhatian:</strong> Pendaftaran asrama hanya terbuka untuk Mahasiswa Aktif dan Dosen Universitas Buddhi Dharma. Silakan Daftar Akun jika belum memiliki akun.</p>
                    </div>
                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center font-bold text-ubd-red border border-gray-200">1</div>
                            <div><h4 class="font-bold text-gray-900">Daftar Akun</h4><p class="text-sm text-gray-600">Isi biodata lengkap (NIM, Fakultas, Prodi).</p></div>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center font-bold text-ubd-red border border-gray-200">2</div>
                            <div><h4 class="font-bold text-gray-900">Validasi Admin</h4><p class="text-sm text-gray-600">Tunggu status akun menjadi 'Aktif' oleh Admin.</p></div>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center font-bold text-ubd-red border border-gray-200">3</div>
                            <div><h4 class="font-bold text-gray-900">Login & Booking</h4><p class="text-sm text-gray-600">Pilih kamar dan lakukan pembayaran.</p></div>
                        </div>
                    </div>
                </div>

                <div id="login-portal" data-aos="fade-left">
                    <div class="bg-white border-t-4 border-ubd-red p-8 shadow-2xl rounded-lg relative">
                        <div x-show="showLoginWarning" x-cloak x-transition
                             class="mb-6 bg-red-50 text-red-700 px-4 py-3 rounded relative border border-red-200 text-sm" role="alert">
                            <strong class="font-bold">Akses Ditolak!</strong> Silakan login terlebih dahulu.
                        </div>

                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold text-gray-900">Dormitory Portal</h3>
                            <p class="text-gray-500 text-xs uppercase tracking-widest mt-1">Sistem Informasi Asrama</p>
                        </div>
                        
                        <form method="POST" action="{{ route('login') }}" class="space-y-5">
                            @csrf 
                            <div>
                                <label for="nim" class="block text-xs font-bold text-gray-700 uppercase mb-2">NIM</label>
                                <input type="text" id="nim" name="nim" placeholder="Masukkan NIM" required
                                       class="w-full border border-gray-300 p-3 rounded text-sm focus:outline-none focus:border-ubd-red focus:ring-1 focus:ring-ubd-red transition bg-gray-50">
                            </div>
                            <div>
                                <label for="password" class="block text-xs font-bold text-gray-700 uppercase mb-2">Password</label>
                                <input type="password" id="password" name="password" placeholder="••••••••" required
                                       class="w-full border border-gray-300 p-3 rounded text-sm focus:outline-none focus:border-ubd-red focus:ring-1 focus:ring-ubd-red transition bg-gray-50">
                            </div>
                            <button type="submit" class="w-full bg-ubd-red hover-ubd-red text-white py-3 rounded font-bold text-sm uppercase tracking-wider transition shadow-lg mt-4">
                                Masuk Dashboard
                            </button>
                            <div class="text-center pt-2 flex flex-col gap-2">
                                <span class="text-xs text-gray-500">Belum punya akun?</span>
                                <button type="button" @click="showRegisterModal = true" class="text-sm font-bold text-ubd-red hover:underline">
                                    Daftar Mahasiswa Baru
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-gray-300 border-t-4 border-ubd-red">
        <div class="container mx-auto px-6 lg:px-12 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-3 mb-6">
                        <img src="logo.png" alt="Logo UBD" class="h-12 w-auto object-contain brightness-0 invert">
                        <div class="flex flex-col">
                            <span class="text-lg font-bold text-white leading-tight">UNIVERSITAS BUDDHI DHARMA</span>
                            <span class="text-xs text-gray-400">Kreativitas Membangun Inovasi</span>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed max-w-md text-gray-400 mb-6">
                        Jl. Imam Bonjol No.41, RT.001/RW.004, Karawaci, Kota Tangerang, Banten 15115
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-8 h-8 rounded bg-gray-800 flex items-center justify-center hover:bg-ubd-red transition text-white">IG</a>
                        <a href="#" class="w-8 h-8 rounded bg-gray-800 flex items-center justify-center hover:bg-ubd-red transition text-white">FB</a>
                    </div>
                </div>
                <div>
                    <h5 class="font-bold text-white uppercase text-sm tracking-widest mb-6 border-b border-gray-700 pb-2 inline-block">Tautan Cepat</h5>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-white transition">Website Utama</a></li>
                        <li><a href="#" class="hover:text-white transition">PMB Online</a></li>
                        <li><a href="#" class="hover:text-white transition">Portal Mahasiswa</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-bold text-white uppercase text-sm tracking-widest mb-6 border-b border-gray-700 pb-2 inline-block">Bantuan</h5>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-white transition">Panduan Booking</a></li>
                        <li><a href="#" class="hover:text-white transition">FAQ</a></li>
                        <li><a href="#" class="hover:text-white transition">Hubungi Admin</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="bg-black py-4">
            <div class="container mx-auto px-6 lg:px-12 text-center text-xs text-gray-500">
                <p>&copy; 2025 Universitas Buddhi Dharma. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <div class="fixed bottom-8 right-8 z-50">
        <button id="chat-toggle-button" onclick="toggleChat()" class="bg-ubd-red hover:bg-red-900 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg transition transform hover:scale-110">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z"/>
            </svg>
        </button>
        <div class="chat-popup-container bg-white rounded-xl shadow-2xl w-80 fixed bottom-24 right-8 overflow-hidden hidden flex-col border border-gray-200" id="chat-popup-container" style="max-height: 500px;">
            <div class="bg-ubd-red p-4 text-white flex justify-between items-center">
                <div class="flex items-center gap-2"><span class="text-xl">🤖</span><h3 class="font-bold">UBD Assistant</h3></div>
                <button onclick="toggleChat()" class="text-white font-bold hover:text-gray-200">×</button>
            </div>
            <div class="p-4 h-64 overflow-y-auto bg-gray-50" id="chat-body">
                <div class="flex justify-start mb-3">
                    <div class="bg-white border border-gray-200 p-3 rounded-tr-lg rounded-br-lg rounded-bl-lg text-sm shadow-sm max-w-[85%]">
                        Halo! Ada yang bisa saya bantu terkait asrama UBD?
                    </div>
                </div>
            </div>
            <div class="p-3 bg-white border-t border-gray-100">
                <div class="flex overflow-x-auto gap-2 mb-3 pb-1">
                    <button class="quick-reply-btn whitespace-nowrap bg-gray-100 border border-gray-300 px-3 py-1 rounded-full text-xs hover:bg-ubd-red hover:text-white transition">Tipe Kamar</button>
                    <button class="quick-reply-btn whitespace-nowrap bg-gray-100 border border-gray-300 px-3 py-1 rounded-full text-xs hover:bg-ubd-red hover:text-white transition">Cara Pesan</button>
                </div>
                <div class="flex gap-2">
                    <input type="text" id="chat-input" placeholder="Ketik pesan..." class="w-full border border-gray-300 rounded-full px-4 py-2 text-sm focus:outline-none focus:border-ubd-red">
                    <button id="chat-send-btn" class="bg-ubd-red text-white w-9 h-9 rounded-full flex items-center justify-center hover:bg-red-900 transition flex-shrink-0">➤</button>
                </div>
            </div>
        </div>
    </div>

    <div x-show="showRegisterModal" 
         class="fixed inset-0 z-[60] overflow-y-auto" 
         style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm" @click="showRegisterModal = false"></div>

        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="relative bg-white w-full max-w-2xl mx-auto rounded-xl shadow-2xl overflow-hidden z-[70] transform transition-all">
                
                <div class="bg-ubd-red px-6 py-4 flex justify-between items-center text-white">
                    <div class="flex flex-col">
                        <h3 class="text-xl font-bold">Pendaftaran Mahasiswa</h3>
                        <span class="text-xs text-red-100">Buat akun untuk booking asrama</span>
                    </div>
                    <button @click="showRegisterModal = false" class="text-white hover:text-gray-200 focus:outline-none text-2xl font-bold">&times;</button>
                </div>

                <div class="p-6 md:p-8 max-h-[80vh] overflow-y-auto bg-gray-50">
                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Nama Lengkap</label>
                                    <input type="text" name="name" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-ubd-red" placeholder="Sesuai KTM">
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">NIM</label>
                                    <input type="text" name="nim" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-ubd-red" placeholder="Nomor Induk Mahasiswa">
                                </div>
                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Kelamin</label>
                                    <select name="gender" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-800">
                                        <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                        <option value="Pria">Laki-laki (Pria)</option>
                                        <option value="Wanita">Perempuan (Wanita)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Fakultas</label>
                                    <select name="fakultas" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-ubd-red bg-white">
                                        <option value="" disabled selected>Pilih Fakultas</option>
                                        <option value="Fakultas Sains & Teknologi">Fakultas Sains & Teknologi</option>
                                        <option value="Fakultas Bisnis">Fakultas Bisnis</option>
                                        <option value="Fakultas Sosial Humaniora">Fakultas Sosial Humaniora</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Program Studi</label>
                                    <input type="text" name="program_studi" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-ubd-red" placeholder="Contoh: Teknik Informatika">
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">No. WhatsApp</label>
                                    <input type="text" name="no_telp" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-ubd-red" placeholder="08xxxxxxxxxx">
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Email</label>
                                    <input type="email" name="email" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-ubd-red" placeholder="email@student.buddhidharma.ac.id">
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Password</label>
                                    <input type="password" name="password" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-ubd-red" placeholder="Minimal 8 karakter">
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Ulangi Password</label>
                                    <input type="password" name="password_confirmation" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-ubd-red" placeholder="Konfirmasi password">
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 pt-4 border-t border-gray-200">
                            <button type="submit" class="w-full bg-ubd-red hover:bg-red-900 text-white font-bold py-3 rounded-lg shadow-lg hover:shadow-xl transition duration-300 transform hover:-translate-y-0.5">
                                Daftar Sekarang
                            </button>
                            <p class="mt-4 text-xs text-center text-gray-500">
                                <span class="text-ubd-red font-bold">INFO PENTING:</span> Akun Anda akan berstatus <b>PENDING</b> hingga data divalidasi oleh Admin. Anda belum bisa login sebelum akun diaktifkan.
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div x-show="showSuccessModal" 
         class="fixed inset-0 z-[100] overflow-y-auto" 
         style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-90"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-90">
        
        <div class="fixed inset-0 bg-gray-900 bg-opacity-70 backdrop-blur-sm transition-opacity"></div>

        <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl shadow-2xl transform transition-all sm:my-8 sm:max-w-md w-full overflow-hidden border-t-8 border-ubd-red">
                
                <div class="px-6 py-8">
                    <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 mb-6 animate-bounce">
                        <svg class="h-10 w-10 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <h3 class="text-2xl font-extrabold text-gray-900 mb-2">Pendaftaran Berhasil!</h3>
                    <p class="text-gray-500 text-sm mb-6">
                        Data Anda telah tersimpan di sistem kami.
                    </p>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6 text-left shadow-inner">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-bold text-yellow-800">Status Akun: MENUNGGU VALIDASI</h3>
                                <div class="mt-2 text-xs text-yellow-700">
                                    <p class="mb-1">Akun sedang diproses oleh Admin. Proses verifikasi data membutuhkan waktu maksimal 1x24 jam.</p>
                                    <p class="font-bold mt-1">Mohon tunggu hingga akun diaktifkan sebelum mencoba Login.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-6 py-4 flex flex-col gap-3 sm:flex-row-reverse">
                    <button type="button" @click="showSuccessModal = false" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-ubd-red text-base font-bold text-white hover:bg-red-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:w-auto sm:text-sm transition">
                        Saya Mengerti
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div x-show="showErrorModal" 
         class="fixed inset-0 z-[100] overflow-y-auto" 
         style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-90"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-90">
        
        <div class="fixed inset-0 bg-gray-900 bg-opacity-70 backdrop-blur-sm transition-opacity"></div>

        <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl shadow-2xl transform transition-all sm:my-8 sm:max-w-md w-full overflow-hidden border-t-8 border-red-500">
                
                <div class="px-6 py-8">
                    <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-red-100 mb-6 animate-pulse">
                        <svg class="h-10 w-10 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>

                    <h3 class="text-2xl font-extrabold text-gray-900 mb-2">Terjadi Kesalahan!</h3>
                    
                    <div class="bg-red-50 border border-red-100 rounded-lg p-4 mb-4 text-left shadow-inner">
                         <ul class="text-sm text-red-700 list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li class="font-semibold">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <p class="text-gray-500 text-xs">
                        Silakan periksa kembali data Anda atau hubungi Admin jika masalah berlanjut.
                    </p>
                </div>

                <div class="bg-gray-50 px-6 py-4 flex flex-col sm:flex-row-reverse">
                    <button type="button" @click="showErrorModal = false" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-bold text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:w-auto sm:text-sm transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Chat Logic
        const chatPopup = document.getElementById('chat-popup-container');
        const chatButton = document.getElementById('chat-toggle-button');
        const chatBody = document.getElementById('chat-body');
        const chatInput = document.getElementById('chat-input');
        const chatSendBtn = document.getElementById('chat-send-btn');

        function toggleChat() {
            if (chatPopup.classList.contains('hidden')) {
                chatPopup.classList.remove('hidden'); chatPopup.classList.add('flex'); chatButton.style.display = 'none';
            } else {
                chatPopup.classList.add('hidden'); chatPopup.classList.remove('flex'); chatButton.style.display = 'flex';
            }
        }
        document.querySelectorAll('.quick-reply-btn').forEach(btn => btn.addEventListener('click', function() { handleUserMessage(this.innerText); }));
        chatSendBtn.addEventListener('click', () => { if(chatInput.value.trim() !== "") { handleUserMessage(chatInput.value.trim()); chatInput.value = ""; }});
        chatInput.addEventListener('keypress', (e) => { if (e.key === 'Enter') chatSendBtn.click(); });

        function handleUserMessage(text) {
            addMessage(text, 'user');
            const typingDiv = document.createElement('div'); typingDiv.id = 'typing'; typingDiv.className = 'flex justify-start mb-3';
            typingDiv.innerHTML = `<div class="bg-white border border-gray-200 p-3 rounded-tr-lg rounded-br-lg rounded-bl-lg text-sm text-gray-500 shadow-sm">Sedang mengetik...</div>`;
            chatBody.appendChild(typingDiv); scrollToBottom();
            setTimeout(() => {
                if(document.getElementById('typing')) document.getElementById('typing').remove();
                sendAiResponse(text);
            }, 1000);
        }

        function addMessage(text, sender) {
            const div = document.createElement('div'); div.className = sender === 'user' ? 'flex justify-end mb-3' : 'flex justify-start mb-3';
            const bubbleClass = sender === 'user' ? 'bg-ubd-red text-white p-3 rounded-tl-lg rounded-br-lg rounded-bl-lg text-sm shadow-md max-w-[85%]' : 'bg-white border border-gray-200 p-3 rounded-tr-lg rounded-br-lg rounded-bl-lg text-sm shadow-sm max-w-[85%] text-gray-800';
            div.innerHTML = `<div class="${bubbleClass}">${text}</div>`; chatBody.appendChild(div); scrollToBottom();
        }

        function sendAiResponse(text) {
            const lower = text.toLowerCase();
            let response = "Maaf, saya kurang paham. Coba tanya 'Tipe Kamar', 'Harga', atau 'Cara Pesan'.";
            if (lower.includes("kamar")) response = "Tersedia Tipe A (Non-AC) Rp 1 Juta dan Tipe B (AC) Rp 1.5 Juta.";
            else if (lower.includes("pesan") || lower.includes("booking")) response = "Daftar akun terlebih dahulu, tunggu validasi admin, lalu login untuk booking.";
            else if (lower.includes("bayar") || lower.includes("harga")) response = "Harga mulai Rp 1.000.000/bulan. Deposit 2 bulan dibayar di muka.";
            else if (lower.includes("halo") || lower.includes("hai")) response = "Halo! Ada yang bisa saya bantu tentang asrama?";
            else if (lower.includes("daftar")) resposen = "Klik tombol 'Daftar Akun' di menu atas untuk registrasi.";
            addMessage(response, 'ai');
        }
        function scrollToBottom() { chatBody.scrollTop = chatBody.scrollHeight; }
    </script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script> AOS.init({ duration: 800, offset: 50 }); </script>
</body>
</html>