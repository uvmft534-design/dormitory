<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan || UBD Dormitory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f9fafb; }
        .ubd-red { color: #b22a0b; }
        .bg-ubd-red { background-color: #b22a0b; }
    </style>
</head>
<body class="text-gray-800">

    <nav class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center gap-2">
                <img src="{{ asset('logo.png') }}" alt="Logo" class="h-8 w-auto">
                <span class="font-bold text-gray-900 text-lg">Riwayat Booking</span>
            </div>
            <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-gray-500 hover:text-ubd-red transition">
                &larr; Kembali ke Home
            </a>
        </div>
    </nav>

    <div class="container mx-auto px-4 lg:px-8 py-10">
        
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Daftar Transaksi Saya</h1>

            @if($bookings->isEmpty())
                <div class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-200">
                    <div class="bg-gray-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Belum Ada Riwayat</h3>
                    <p class="text-gray-500 mt-1 mb-6">Anda belum pernah melakukan pemesanan kamar.</p>
                    <a href="{{ url('/') }}" class="inline-block bg-ubd-red text-white px-6 py-2 rounded-lg font-semibold hover:bg-red-800 transition shadow-md">
                        Pesan Sekarang
                    </a>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($bookings as $booking)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition duration-300">
                        
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between sm:items-center gap-2">
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-bold text-gray-500 uppercase tracking-wide">
                                    #ORD-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="text-gray-300">|</span>
                                <span class="text-xs text-gray-500">
                                    {{ $booking->created_at->format('d M Y, H:i') }} WIB
                                </span>
                            </div>

                            <div>
                                @if($booking->status == 'pending')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 border border-yellow-200">
                                        <span class="w-2 h-2 bg-yellow-500 rounded-full mr-2 animate-pulse"></span>
                                        Menunggu Pembayaran
                                    </span>
                                @elseif($booking->status == 'pending_verification')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Sedang Diverifikasi Admin
                                    </span>
                                @elseif($booking->status == 'approved' || $booking->status == 'active')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Status Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200">
                                        Dibatalkan
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="p-6 flex flex-col md:flex-row gap-6 items-start md:items-center">
                            
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900 mb-1">
                                    Kamar {{ $booking->room_number }} 
                                    <span class="text-sm font-normal text-gray-500 ml-1">({{ $booking->room_type }})</span>
                                </h3>
                                <p class="text-sm text-gray-600">
                                    Gedung {{ $booking->building }} 
                                    
                                    <!-- INFORMASI LANTAI -->
                                    @if($booking->floor)
                                        &bull; <span class="font-semibold text-blue-600">Lantai {{ $booking->floor }}</span>
                                    @endif

                                    &bull; Durasi {{ $booking->duration_months }} Bulan
                                </p>
                            </div>

                            <div class="text-left md:text-right w-full md:w-auto pt-4 md:pt-0 border-t md:border-t-0 border-gray-100">
                                <p class="text-xs text-gray-500 mb-1">Deposit (2 Bulan)</p>
                                @php 
                                    $deposit = ($booking->total_price / $booking->duration_months) * 2; 
                                @endphp
                                <p class="text-xl font-bold text-ubd-red mb-4">
                                    Rp {{ number_format($deposit, 0, ',', '.') }}
                                </p>

                                @if($booking->status == 'pending')
                                    <a href="{{ route('payment.view', $booking->id) }}" class="block w-full md:inline-block text-center bg-gray-900 hover:bg-ubd-red text-white text-sm font-bold px-6 py-2.5 rounded-lg transition shadow-md">
                                        Bayar Sekarang
                                    </a>
                                @elseif($booking->status == 'pending_verification')
                                    <a href="{{ route('payment.verification', $booking->id) }}" class="block w-full md:inline-block text-center bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm font-bold px-6 py-2.5 rounded-lg transition">
                                        Lihat Status
                                    </a>
                                @elseif($booking->status == 'approved' || $booking->status == 'active')
                                    <button disabled class="block w-full md:inline-block text-center bg-green-50 text-green-700 border border-green-200 text-sm font-bold px-6 py-2.5 rounded-lg cursor-default">
                                        <span class="flex items-center justify-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            Sudah Aktif
                                        </span>
                                    </button>
                                @endif
                            </div>

                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

</body>
</html>