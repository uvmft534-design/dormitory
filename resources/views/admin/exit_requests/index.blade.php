<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Keluar Asrama | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f3f4f6; }</style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex min-h-screen">
        <x-admin-sidebar /> 

        <div class="flex-1 p-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Validasi Keluar Asrama</h1>
                    <p class="text-sm text-gray-500">Daftar mahasiswa yang mengajukan berhenti kontrak.</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-bold hover:bg-gray-300 transition">Kembali</a>
            </div>

            @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                <p class="font-bold">Sukses!</p>
                <p>{{ session('success') }}</p>
            </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100 text-xs uppercase text-gray-500 font-bold tracking-wider">
                            <th class="p-4">Tanggal Request</th>
                            <th class="p-4">Mahasiswa</th>
                            <th class="p-4">Kamar</th>
                            <th class="p-4">Tgl Keluar</th>
                            <th class="p-4">Alasan</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach($requests as $req)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-4 text-gray-500">{{ $req->created_at->format('d M Y') }}</td>
                            <td class="p-4 font-bold text-gray-800">{{ $req->user->name ?? '-' }}<br><span class="text-xs font-normal text-gray-400">{{ $req->user->nim ?? '' }}</span></td>
                            <td class="p-4"><span class="bg-gray-100 px-2 py-1 rounded font-bold text-gray-700">{{ $req->booking->room_number ?? '-' }}</span></td>
                            <td class="p-4 font-bold text-red-600">{{ \Carbon\Carbon::parse($req->planned_exit_date)->format('d M Y') }}</td>
                            <td class="p-4 text-gray-600 italic">"{{ $req->reason }}"</td>
                            <td class="p-4 text-center">
                                @if($req->status == 'pending')
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-bold">Pending</span>
                                @elseif($req->status == 'approved')
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-bold">Disetujui</span>
                                @else
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-bold">Ditolak</span>
                                @endif
                            </td>
                            <td class="p-4 flex justify-center gap-2">
                                @if($req->status == 'pending')
                                    <form action="{{ route('admin.exit_approve', $req->id) }}" method="POST" onsubmit="return confirm('Yakin setujui? Kamar akan otomatis menjadi TERSEDIA kembali.')">
                                        @csrf
                                        <button class="bg-green-600 hover:bg-green-700 text-white p-2 rounded-lg shadow-sm" title="Setujui">✅ ACC</button>
                                    </form>
                                    <form action="{{ route('admin.exit_reject', $req->id) }}" method="POST" onsubmit="return confirm('Yakin tolak pengajuan ini?')">
                                        @csrf
                                        <button class="bg-red-600 hover:bg-red-700 text-white p-2 rounded-lg shadow-sm" title="Tolak">❌ Tolak</button>
                                    </form>
                                @else
                                    <span class="text-gray-400 text-xs">Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        @if($requests->isEmpty())
                        <tr><td colspan="7" class="p-8 text-center text-gray-400">Belum ada pengajuan keluar.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>