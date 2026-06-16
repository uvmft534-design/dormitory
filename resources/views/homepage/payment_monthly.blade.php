<!DOCTYPE html>
<html lang="id">
<head>
    <title>Bayar Tagihan Bulanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-xl shadow-lg max-w-md w-full">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Pembayaran Tagihan</h2>
            <p class="text-gray-500 text-sm">Bulan: {{ $invoice->month }} {{ $invoice->year }}</p>
        </div>

        <div class="bg-red-50 border border-red-100 p-4 rounded-lg mb-6 text-center">
            <p class="text-xs text-gray-500 uppercase tracking-widest">Total Tagihan</p>
            <p class="text-3xl font-extrabold text-red-600">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</p>
        </div>

        <form action="{{ route('invoice.process', $invoice->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-bold text-gray-700 mb-2">Metode Pembayaran</label>
                <div class="bg-gray-100 p-3 rounded text-sm text-gray-600">
                    <p class="font-bold">Transfer Bank BCA</p>
                    <p>No. Rek: <span class="font-mono font-bold text-black">123-456-7890</span></p>
                    <p>A/n: Yayasan Buddhi Dharma</p>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 mb-2">Upload Bukti Transfer</label>
                <input type="file" name="payment_proof" required class="w-full border border-gray-300 rounded p-2 text-sm focus:outline-none focus:border-red-500">
            </div>

            <div class="flex gap-3">
                <a href="{{ route('dashboard') }}" class="w-1/2 py-3 text-center border border-gray-300 rounded-lg text-gray-600 font-bold hover:bg-gray-100">Batal</a>
                <button type="submit" class="w-1/2 py-3 bg-red-600 text-white rounded-lg font-bold hover:bg-red-700 shadow-lg">Kirim Bukti</button>
            </div>
        </form>
    </div>
</body>
</html>