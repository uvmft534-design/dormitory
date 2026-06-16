<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Akun || UBD Dormitory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .ubd-red { color: #b22a0b; }
        .bg-ubd-red { background-color: #b22a0b; }
    </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen py-12 px-4 sm:px-6 lg:px-8">

    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-xl shadow-lg border border-gray-200">
        <div class="text-center">
            <img class="mx-auto h-16 w-auto" src="{{ asset('logo.png') }}" alt="UBD Logo">
            <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                Pendaftaran Penghuni
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Daftar untuk mengakses pemesanan kamar asrama.
            </p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="mt-8 space-y-6" action="{{ route('register.post') }}" method="POST">
            @csrf
            
            <div class="rounded-md shadow-sm space-y-4">
                
                <!-- NIM -->
                <div>
                    <label for="nim" class="block text-sm font-medium text-gray-700">NIM (Nomor Induk Mahasiswa)</label>
                    <input id="nim" name="nim" type="text" required class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-ubd-red focus:border-ubd-red focus:z-10 sm:text-sm" placeholder="Contoh: 202310001" value="{{ old('nim') }}">
                </div>

                <!-- NAMA LENGKAP -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input id="name" name="name" type="text" required class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-ubd-red focus:border-ubd-red focus:z-10 sm:text-sm" placeholder="Nama Sesuai KTM" value="{{ old('name') }}">
                </div>

                <!-- PROGRAM STUDI -->
                <div>
                    <label for="program_studi" class="block text-sm font-medium text-gray-700">Program Studi</label>
                    <select id="program_studi" name="program_studi" required class="block w-full px-3 py-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-ubd-red focus:border-ubd-red sm:text-sm">
                        <option value="" disabled selected>Pilih Program Studi</option>
                        <option value="Informatika">Informatika</option>
                        <option value="Sistem Informasi">Sistem Informasi</option>
                        <option value="Manajemen">Manajemen</option>
                        <option value="Akuntansi">Akuntansi</option>
                        <option value="Ilmu Komunikasi">Ilmu Komunikasi</option>
                        <option value="Sastra Inggris">Sastra Inggris</option>
                        <!-- Tambahkan prodi lain -->
                    </select>
                </div>

                <!-- EMAIL -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Alamat Gmail</label>
                    <input id="email" name="email" type="email" required class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-ubd-red focus:border-ubd-red focus:z-10 sm:text-sm" placeholder="nama@gmail.com" value="{{ old('email') }}">
                    <p class="text-xs text-gray-500 mt-1">*Satu email hanya untuk satu akun.</p>
                </div>

                <!-- NO TELEPON -->
                <div>
                    <label for="no_telp" class="block text-sm font-medium text-gray-700">Nomor WhatsApp/Telepon</label>
                    <input id="no_telp" name="no_telp" type="number" required class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-ubd-red focus:border-ubd-red focus:z-10 sm:text-sm" placeholder="0812xxxx" value="{{ old('no_telp') }}">
                </div>

                <!-- PASSWORD -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <input id="password" name="password" type="password" required class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-ubd-red focus:border-ubd-red focus:z-10 sm:text-sm" placeholder="******">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Ulangi Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-ubd-red focus:border-ubd-red focus:z-10 sm:text-sm" placeholder="******">
                    </div>
                </div>

            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-gray-900 hover:bg-ubd-red focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-300 shadow-md">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-gray-400 group-hover:text-white transition" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    DAFTAR SEKARANG
                </button>
            </div>

            <div class="text-center mt-4">
                <p class="text-sm text-gray-600">Sudah punya akun?</p>
                <a href="{{ route('login') }}" class="font-medium text-ubd-red hover:text-red-800 underline">
                    Login di sini
                </a>
            </div>
        </form>
    </div>

</body>
</html>
```

---

### 6. Update Halaman Home (`welcome.blade.php`)

Terakhir, tambahkan link **"Sign Up / Daftar"** di halaman Login Portal yang ada di `welcome.blade.php` agar user bisa menemukannya.

Cari bagian form login di `welcome.blade.php`, dan tambahkan link ini di bawah tombol MASUK:

```html
<!-- ... tombol MASUK ... -->
<button type="submit" class="...">MASUK SEKARANG</button>

<!-- TAMBAHKAN INI DI BAWAHNYA -->
<div class="mt-6 text-center border-t border-gray-200 pt-4">
    <p class="text-sm text-gray-600">Belum punya akun?</p>
    <a href="{{ route('register') }}" class="font-bold text-ubd-red hover:underline">
        Daftar Akun Baru
    </a>
</div>