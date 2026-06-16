<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kamar - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-100 p-8">
    
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-xl shadow-lg border border-gray-200">
        
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Manajemen Kamar</h1>
                <p class="text-sm text-gray-500">Kelola daftar kamar, harga, dan ketersediaan.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.dashboard') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-300 px-4 py-2 rounded-lg transition font-medium text-sm flex items-center gap-2">
                    &larr; Kembali Dashboard
                </a>
                <a href="{{ route('rooms.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition font-bold text-sm shadow-md flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Tambah Kamar
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r" role="alert">
                <p class="font-bold">Berhasil!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <div class="overflow-x-auto rounded-lg border border-gray-200">
           <table class="w-full text-left border-collapse bg-white">
    <thead class="bg-gray-50 text-gray-600 text-xs uppercase font-bold tracking-wider">
        <tr>
            <th class="p-4 border-b">No. Kamar</th>
            <th class="p-4 border-b">Gedung</th>
            <th class="p-4 border-b">Lantai</th> 
            <th class="p-4 border-b">Tipe</th>
            <th class="p-4 border-b">Kapasitas</th> <th class="p-4 border-b">Harga / Bulan</th>
            <th class="p-4 border-b text-center">Status</th>
            <th class="p-4 border-b text-center">Aksi</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-100 text-sm">
        @forelse($rooms as $room)
        <tr class="hover:bg-gray-50 transition">
            <td class="p-4 font-bold text-gray-900">{{ $room->number }}</td>
            <td class="p-4">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $room->building == 'Pria' ? 'bg-indigo-100 text-indigo-800' : 'bg-pink-100 text-pink-800' }}">
                    {{ $room->building }}
                </span>
            </td>
            <td class="p-4">
                <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs font-mono">
                    Lt. {{ $room->floor ?? '-' }}
                </span>
            </td>
            <td class="p-4">
                <span class="text-gray-700">{{ $room->type }}</span>
            </td>

            <td class="p-4">
                @php
                    $filled = \App\Models\Booking::where('room_number', $room->number)->where('status', 'approved')->count();
                @endphp
                <div class="flex items-center gap-2">
                    <span class="font-bold {{ $filled >= $room->capacity ? 'text-red-600' : 'text-green-600' }}">
                        {{ $filled }} / {{ $room->capacity }}
                    </span>
                    <span class="text-xs text-gray-400">Org</span>
                </div>
            </td>
            <td class="p-4 font-medium text-gray-900">Rp {{ number_format($room->price, 0, ',', '.') }}</td>
            <td class="p-4 text-center">
                @if($filled >= $room->capacity)
                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-bold border border-red-200">
                        Penuh
                    </span>
                @else
                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-bold border border-green-200">
                        Tersedia
                    </span>
                @endif
            </td>
            <td class="p-4 flex justify-center gap-2">
                <a href="{{ route('rooms.edit', $room->id) }}" class="text-yellow-600 hover:text-yellow-800 border border-yellow-200 bg-yellow-50 px-3 py-1.5 rounded-md text-xs font-bold transition">
                    Edit
                </a>
                <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kamar {{ $room->number }}? Data tidak bisa dikembalikan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800 border border-red-200 bg-red-50 px-3 py-1.5 rounded-md text-xs font-bold transition">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="p-8 text-center text-gray-500 italic">
                Belum ada data kamar. Silakan tambah kamar baru.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
        </div>
    </div>

</body>
</html>