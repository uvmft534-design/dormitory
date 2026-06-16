<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login || UBD Dormitory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        
        /* Efek Zoom halus saat gambar aktif (opsional, hapus jika tidak suka) */
        .ken-burns {
            animation: zoomIn 20s infinite alternate;
        }
        @keyframes zoomIn {
            0% { transform: scale(1); }
            100% { transform: scale(1.1); }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center overflow-hidden relative"
      x-data="{
          activeSlide: 0,
          // --- AREA UNTUK MENGGANTI GAMBAR BACKGROUND ---
          // Masukkan URL atau path gambar Anda di dalam array 'slides' di bawah ini.
          // Jika menggunakan Laravel, simpan gambar di folder 'public' (misal: public/img/bg1.jpg)
          // dan panggil menggunakan asset(): '{{ asset('img/bg1.jpg') }}'
          slides: [
              '{{ asset('UBD.jpg') }}',
              '{{ asset('UBD2.jpg') }}'
              

              /* CONTOH PENGISIAN:
              '{{ asset('img/gedung-depan.jpg') }}',
              '{{ asset('img/lobi-asrama.jpg') }}',
              'https://via.placeholder.com/1920x1080'
              */
          ],
          // --- BATAS AREA GANTI GAMBAR ---

          init() {
              // Ganti gambar setiap 5000ms (5 detik). Ubah angkanya jika ingin lebih cepat/lambat.
              setInterval(() => {
                  if (this.slides.length > 1) {
                     this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                  }
              }, 5000); 
          }
      }">

    <div class="absolute inset-0 z-0 bg-gray-900"> <template x-for="(slide, index) in slides" :key="index">
            <div x-show="activeSlide === index"
                 x-cloak
                 x-transition:enter="transition ease-in-out duration-1000"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in-out duration-1000"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="absolute inset-0">
                <img :src="slide" class="w-full h-full object-cover ken-burns" alt="Background Slide">
            </div>
        </template>
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-[2px]"></div>
    </div>

    <div class="relative z-10 w-full max-w-md px-6">
        
        <div class="bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl overflow-hidden p-8 border border-white/20 transform transition hover:scale-[1.01] duration-300">
            
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Admin Portal</h2>
                <p class="text-gray-500 text-sm mt-2 font-medium">Masuk untuk mengelola data asrama UBD.</p>
            </div>

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 text-sm rounded-r flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                
                <div class="mb-5">
                    <label for="email" class="block text-gray-700 text-xs font-bold mb-2 uppercase tracking-wider">Email Admin</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" /></svg>
                        </div>
                        <input type="email" name="email" id="email" required placeholder=""
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:bg-white focus:outline-none transition duration-200">
                    </div>
                </div>

                <div class="mb-8">
                    <label for="password" class="block text-gray-700 text-xs font-bold mb-2 uppercase tracking-wider">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        </div>
                        <input type="password" name="password" id="password" required placeholder=""
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:bg-white focus:outline-none transition duration-200">
                    </div>
                </div>

                <button type="submit" 
                        class="w-full bg-slate-900 hover:bg-red-700 text-white font-bold py-3.5 px-4 rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex justify-center items-center gap-2">
                    MASUK DASHBOARD
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </form>

            <div class="mt-8 text-center border-t border-gray-100 pt-6">
                <a href="{{ url('/homepage') }}" class="text-sm font-semibold text-gray-500 hover:text-red-600 transition flex items-center justify-center gap-2 group">
                    <span class="group-hover:-translate-x-1 transition-transform duration-200">&larr;</span> Kembali ke Website Utama
                </a>
            </div>

        </div>
        
        <p class="text-center text-white/40 text-xs mt-6">
            &copy; {{ date('Y') }} Universitas Buddhi Dharma. All rights reserved.
        </p>
    </div>

</body>
</html>