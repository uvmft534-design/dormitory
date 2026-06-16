<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kamar Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-100 p-8 flex items-center justify-center min-h-screen">
    
    <div class="w-full max-w-lg bg-white p-8 rounded-xl shadow-lg border border-gray-200">
        <div class="mb-6 border-b pb-4">
            <h2 class="text-2xl font-bold text-gray-800">Tambah Kamar Baru</h2>
            <p class="text-sm text-gray-500">Masukkan detail dan foto kamar asrama baru.</p>
        </div>
        
        <form action="{{ route('rooms.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2 text-sm">Nomor Kamar</label>
                <input type="text" name="number" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: A-101" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2 text-sm">Foto Kamar (Opsional)</label>
                <input type="file" name="img" class="w-full px-3 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500" accept="image/*">
                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, JPEG. Maks 2MB. Jika dikosongkan akan menggunakan gambar default.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Gedung</label>
                    <select name="building" class="w-full px-3 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="Pria">Pria</option>
                        <option value="Wanita">Wanita</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Lantai</label>
                    <select name="floor" class="w-full px-3 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="1">Lantai 1</option>
                        <option value="2">Lantai 2</option>
                        <option value="3">Lantai 3</option>
                        <option value="4">Lantai 4</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Kapasitas</label>
                    <select name="capacity" class="w-full px-3 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="1">1 Orang (Private)</option>
                        <option value="2">2 Orang (Sharing)</option>
                        <option value="3">3 Orang</option>
                        <option value="4">4 Orang</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Tipe</label>
                    <select name="type" class="w-full px-3 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="NON-AC">NON-AC</option>
                        <option value="AC">AC</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2 text-sm">Harga per Bulan (Rp)</label>
                <input type="number" name="price" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="1000000" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2 text-sm">Status Awal</label>
                <select name="status" class="w-full px-4 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Penuh">Penuh</option>
                </select>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 bg-blue-600 text-white py-2.5 rounded-lg font-bold hover:bg-blue-700 transition shadow-md">
                    Simpan Kamar
                </button>
                <a href="{{ route('admin.dashboard') }}" class="flex-1 bg-gray-200 text-gray-700 py-2.5 rounded-lg font-bold hover:bg-gray-300 transition text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>

</body>
</html>