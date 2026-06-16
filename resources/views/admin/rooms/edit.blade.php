<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kamar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-100 p-8 flex items-center justify-center min-h-screen">
    
    <div class="w-full max-w-lg bg-white p-8 rounded-xl shadow-lg border border-gray-200">
        <div class="mb-6 border-b pb-4">
            <h2 class="text-2xl font-bold text-gray-800">Edit Kamar: <span class="text-blue-600">{{ $room->number }}</span></h2>
            <p class="text-sm text-gray-500">Perbarui informasi atau status kamar ini.</p>
        </div>
        
        <form action="{{ route('rooms.update', $room->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2 text-sm">Nomor Kamar</label>
                <input type="text" name="number" value="{{ $room->number }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Gedung</label>
                    <select name="building" class="w-full px-3 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-yellow-500">
                        <option value="Pria" {{ $room->building == 'Pria' ? 'selected' : '' }}>Pria</option>
                        <option value="Wanita" {{ $room->building == 'Wanita' ? 'selected' : '' }}>Wanita</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Lantai</label>
                    <select name="floor" class="w-full px-3 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-yellow-500">
                        <option value="1" {{ $room->floor == '1' ? 'selected' : '' }}>Lantai 1</option>
                        <option value="2" {{ $room->floor == '2' ? 'selected' : '' }}>Lantai 2</option>
                        <option value="3" {{ $room->floor == '3' ? 'selected' : '' }}>Lantai 3</option>
                        <option value="4" {{ $room->floor == '4' ? 'selected' : '' }}>Lantai 4</option>
                    </select>
                </div>
                <div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2 text-sm">Kapasitas (Orang)</label>
    <select name="capacity" class="w-full px-3 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
        <option value="1">1 Orang (Private)</option>
        <option value="2">2 Orang (Sharing)</option>
        <option value="3">3 Orang</option>
        <option value="4">4 Orang</option>
    </select>
</div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Tipe</label>
                    <select name="type" class="w-full px-3 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-yellow-500">
                        <option value="NON-AC" {{ $room->type == 'NON-AC' ? 'selected' : '' }}>NON-AC</option>
                        <option value="AC" {{ $room->type == 'AC' ? 'selected' : '' }}>AC</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2 text-sm">Harga per Bulan (Rp)</label>
                <input type="number" name="price" value="{{ $room->price }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2 text-sm">Status</label>
                <select name="status" class="w-full px-4 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-yellow-500">
                    <option value="Tersedia" {{ $room->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Penuh" {{ $room->status == 'Penuh' ? 'selected' : '' }}>Penuh</option>
                </select>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 bg-yellow-500 text-white py-2.5 rounded-lg font-bold hover:bg-yellow-600 transition shadow-md">
                    Update Kamar
                </button>
                <a href="{{ route('admin.dashboard') }}" class="flex-1 bg-gray-200 text-gray-700 py-2.5 rounded-lg font-bold hover:bg-gray-300 transition text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>

</body>
</html>