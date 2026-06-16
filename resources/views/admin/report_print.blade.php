<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penghuni Asrama</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid black; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { margin-top: 30px; text-align: right; font-size: 11px; }
    </style>
</head>
<body onload="window.print()"> <div class="header">
        <h1>LAPORAN DATA PENGHUNI ASRAMA</h1>
        <h1>UNIVERSITAS BUDDHI DHARMA</h1>
        <p>Jl. Imam Bonjol No.41, Karawaci, Tangerang</p>
    </div>

    <p>Tanggal Cetak: {{ date('d F Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Mahasiswa</th>
                <th>NIM</th>
                <th>Gedung</th>
                <th>Kamar</th>
                <th>Lantai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $d)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $d->user->name }}</td>
                <td>{{ $d->user->nim }}</td>
                <td>{{ $d->building }}</td>
                <td>{{ $d->room_number }}</td>
                <td>{{ $d->floor }}</td>
                <td>Aktif</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak oleh: Admin Asrama</p>
    </div>

</body>
</html>