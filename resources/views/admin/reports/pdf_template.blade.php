<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; }
        .header p { margin: 2px 0; color: #555; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; vertical-align: top; }
        th { background-color: #f0f0f0; font-weight: bold; }
        .badge-green { color: green; font-weight: bold; }
        .badge-red { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $title }}</h2>
        <p>Universitas Buddhi Dharma Dormitory System</p>
        <p>Dicetak pada: {{ date('d F Y, H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                
                {{-- LOGIKA HEADER --}}
                @if($type == 'users')
                    <th>Nama Lengkap</th>
                    <th>NIM</th>
                    <th>Fakultas</th>
                    <th>Prodi</th>
                    <th>Tanggal Daftar</th>
                
                @elseif($type == 'complaints')
                    <th>Pelapor</th>
                    <th>Subjek</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Tanggal</th>

                @elseif($type == 'payments')
                    <th>Nama Mahasiswa</th>
                    <th>Kamar</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th>Tanggal</th>

                @elseif($type == 'rooms')
                    <th>No. Kamar</th>
                    <th>Gedung</th>
                    <th>Tipe</th>
                    <th>Harga</th>
                    <th>Kapasitas</th>
                    <th>Status</th>
                    <th>Penghuni Saat Ini</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                
                {{-- LOGIKA DATA BODY --}}
                @if($type == 'users')
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->nim }}</td>
                    <td>{{ $item->fakultas }}</td>
                    <td>{{ $item->program_studi }}</td>
                    <td>{{ $item->created_at->format('d M Y') }}</td>
                
                @elseif($type == 'complaints')
                    <td>{{ $item->user->name ?? 'User Terhapus' }}</td>
                    <td>{{ $item->subject }}</td>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->status }}</td>
                    <td>{{ $item->created_at->format('d/m/Y') }}</td>

                @elseif($type == 'payments')
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>{{ $item->room_number }}</td>
                    <td>Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                    <td>{{ $item->created_at->format('d/m/Y') }}</td>

                @elseif($type == 'rooms')
                    <td><strong>{{ $item->number }}</strong></td>
                    <td>{{ $item->building }}</td>
                    <td>{{ $item->type }}</td>
                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td style="text-align: center;">{{ $item->capacity }} Org</td>
                    <td>
                        @if($item->status == 'Tersedia') 
                            <span class="badge-green">Kosong</span> 
                        @else 
                            <span class="badge-red">Terisi</span> 
                        @endif
                    </td>
                    <td>
                        @if($item->activeBooking && $item->activeBooking->user)
                            <strong>{{ $item->activeBooking->user->name }}</strong><br>
                            <span style="font-size: 9px; color: #666;">NIM: {{ $item->activeBooking->user->nim }}</span>
                        @else
                            -
                        @endif
                    </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>