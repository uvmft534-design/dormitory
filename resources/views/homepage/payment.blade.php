<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Deposit | UBD Dormitory</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="//unpkg.com/alpinejs" defer></script>
    
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f3f4f6; }
        .bg-ubd-red { background-color: #991b1b; }
        .text-ubd-red { color: #991b1b; }
        .hover-ubd-red:hover { background-color: #7f1d1d; }
        .border-ubd-red { border-color: #991b1b; }
        .ring-ubd-red:focus { --tw-ring-color: #991b1b; }
        [x-cloak] { display: none !important; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #991b1b; }

        /* Chat Widget Styles (Consistent with Dashboard) */
        .chat-toggle-button { position: fixed; bottom: 30px; right: 30px; width: 56px; height: 56px; background-color: #991b1b; color: white; border-radius: 50%; display: flex; justify-content: center; align-items: center; box-shadow: 0 4px 14px rgba(153, 27, 27, 0.4); z-index: 50; transition: transform 0.2s ease; }
        .chat-popup-container { display: none; position: fixed; bottom: 100px; right: 30px; width: 350px; max-height: 500px; background: white; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); z-index: 51; flex-direction: column; overflow: hidden; opacity: 0; transform: translateY(20px); transition: all 0.3s ease; }
        .chat-popup-container.open { display: flex; opacity: 1; transform: translateY(0); }
    </style>
</head>
<body class="text-gray-800 antialiased" x-data="{ sidebarOpen: false }">

    {{-- LOGIKA HITUNG DEPOSIT (2 BULAN) --}}
    @php
        $monthlyPrice = $booking->total_price / $booking->duration_months;
        $depositAmount = $monthlyPrice * 2;
    @endphp

    <div class="flex h-screen overflow-hidden bg-gray-50">
        
        <aside class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-200 transform transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-0 shadow-lg lg:shadow-none"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            
            <div class="flex items-center justify-center h-20 border-b border-gray-100 px-6">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ asset('logo.png') }}" alt="UBD" class="h-10 w-auto">
                    <div>
                        <span class="block text-sm font-extrabold text-gray-900 leading-none">UBD</span>
                        <span class="block text-xs font-bold text-ubd-red tracking-wide">DORMITORY</span>
                    </div>
                </a>
            </div>

            <nav class="p-4 space-y-1 overflow-y-auto h-[calc(100vh-5rem)]">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 mt-2">Menu Utama</p>
                
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-gray-600 rounded-xl hover:bg-gray-50 hover:text-ubd-red transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    Halaman Depan
                </a>

                <a href="{{ url('/dashboard') }}" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl text-gray-600 hover:bg-gray-50 hover:text-ubd-red transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                    Dashboard
                </a>

                <div class="px-4 py-3 mt-2 bg-red-50 rounded-xl border border-red-100">
                    <p class="text-xs font-bold text-ubd-red uppercase mb-1">Status</p>
                    <p class="text-sm font-bold text-gray-800">Sedang Membayar</p>
                </div>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden relative">
            
            <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-6 lg:px-10 z-20">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700 lg:hidden focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800 hidden sm:block">Pembayaran Deposit</h1>
                        <p class="text-xs text-gray-500 sm:block hidden">Selesaikan pembayaran untuk mengaktifkan kamar.</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false" class="flex items-center gap-3 focus:outline-none">
                            <div class="text-right hidden md:block">
                                <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500">{{ Auth::user()->nim }}</p>
                            </div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-ubd-red to-red-800 text-white flex items-center justify-center font-bold shadow-md border-2 border-white">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        </button>
                        <div x-show="open" x-cloak class="absolute right-0 mt-3 w-48 bg-white rounded-xl shadow-xl py-2 border border-gray-100 z-50">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 font-bold">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 lg:p-10 scroll-smooth">
                
                <div class="max-w-6xl mx-auto">
                    <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 text-sm font-bold text-gray-500 hover:text-ubd-red transition mb-6">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Batal & Kembali ke Dashboard
                    </a>

                    <form method="POST" action="{{ route('payment.initiate') }}">
                        @csrf
                        <input type="hidden" name="booking_id" value="{{ $booking->id }}">

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                            
                            <div class="lg:col-span-1 space-y-6">
                                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-100">
                                        <h3 class="font-bold text-gray-800">Detail Pesanan</h3>
                                    </div>
                                    <div class="p-6 space-y-4">
                                        <div class="flex flex-col gap-1 pb-4 border-b border-gray-50">
                                            <span class="text-xs text-gray-500 font-semibold uppercase">Kode Booking</span>
                                            <span class="font-mono text-lg font-bold text-ubd-red">#ORD-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
                                        </div>

                                        <div class="space-y-3">
                                            <div>
                                                <span class="text-xs text-gray-400 block mb-1">Nama Penghuni</span>
                                                <span class="text-sm font-bold text-gray-800">{{ auth()->user()->name }}</span>
                                            </div>
                                            <div>
                                                <span class="text-xs text-gray-400 block mb-1">Lokasi Kamar</span>
                                                <span class="text-sm font-bold text-gray-800">Gedung {{ $booking->building }} - Lantai {{ $booking->floor }}</span>
                                            </div>
                                            <div>
                                                <span class="text-xs text-gray-400 block mb-1">Tipe & Nomor</span>
                                                <span class="text-sm font-bold text-gray-800">{{ $booking->room_type }} - No. {{ $booking->room_number }}</span>
                                            </div>
                                            <div>
                                                <span class="text-xs text-gray-400 block mb-1">Durasi Sewa</span>
                                                <span class="inline-block bg-blue-50 text-blue-700 px-2 py-1 rounded text-xs font-bold">{{ $booking->duration_months }} Bulan</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="lg:col-span-2 space-y-6">
                                
                                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden relative">
                                    <div class="absolute top-0 right-0 p-4 opacity-5">
                                        <svg class="w-32 h-32 text-ubd-red" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1.41 16.09V20h-2.67v-1.93c-1.71-.36-3.16-1.46-3.27-3.4h1.96c.1 1.05.82 1.87 2.65 1.87 1.96 0 2.4-.98 2.4-1.59 0-.83-.44-1.61-2.67-2.14-2.48-.6-4.18-1.62-4.18-3.67 0-1.72 1.39-2.84 3.11-3.21V4h2.67v1.95c1.86.45 2.79 1.86 2.85 3.39H14.3c-.05-1.11-.64-1.87-2.22-1.87-1.5 0-2.4.68-2.4 1.35 0 .81.91 1.51 2.67 1.94 2.56.62 4.12 1.81 4.12 3.89 0 1.94-1.5 2.89-3.06 3.19z"/></svg>
                                    </div>

                                    <div class="px-8 py-6 border-b border-gray-100">
                                        <h2 class="text-2xl font-extrabold text-gray-900">Konfirmasi Pembayaran</h2>
                                        <p class="text-sm text-gray-500 mt-1">Mohon selesaikan pembayaran deposit untuk mengamankan kamar Anda.</p>
                                    </div>

                                    <div class="p-8">
                                        <div class="mb-8 bg-yellow-50 border border-yellow-200 rounded-xl p-4 flex items-start gap-3">
                                            <svg class="w-5 h-5 text-yellow-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            <div>
                                                <p class="text-sm font-bold text-yellow-800">Informasi Deposit</p>
                                                <p class="text-xs text-yellow-700 mt-1">Sesuai kebijakan UBD, mahasiswa baru diwajibkan membayar <strong>deposit 2 bulan pertama</strong> diawal. Sisa tagihan akan dibayarkan per bulan berikutnya.</p>
                                            </div>
                                        </div>

                                        <div class="space-y-4 mb-8">
                                            <div class="flex justify-between items-center text-sm text-gray-600">
                                                <span>Harga Sewa Bulanan</span>
                                                <span class="font-bold">Rp {{ number_format($monthlyPrice, 0, ',', '.') }}</span>
                                            </div>
                                            <div class="flex justify-between items-center text-sm text-gray-600">
                                                <span>Total Nilai Kontrak ({{ $booking->duration_months }} Bulan)</span>
                                                <span class="font-bold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                                            </div>
                                            <div class="border-t border-dashed border-gray-300 my-4"></div>
                                            <div class="flex justify-between items-center">
                                                <div>
                                                    <span class="block text-gray-900 font-bold text-lg">Total Deposit Awal</span>
                                                    <span class="text-xs text-ubd-red font-semibold bg-red-50 px-2 py-0.5 rounded">(2 Bulan Sewa)</span>
                                                </div>
                                                <span class="text-3xl font-extrabold text-ubd-red">Rp {{ number_format($depositAmount, 0, ',', '.') }}</span>
                                            </div>
                                        </div>

                                        <div>
                                            <h4 class="text-sm font-bold text-gray-700 uppercase mb-3">Metode Pembayaran</h4>
                                            <label class="relative flex items-center gap-4 p-4 border-2 border-ubd-red bg-red-50/30 rounded-xl cursor-pointer transition hover:bg-red-50 group">
                                                <input type="radio" name="payment_method" value="bca_va" class="w-5 h-5 text-ubd-red focus:ring-ubd-red border-gray-300" checked>
                                                <div class="bg-white p-2 rounded-lg border border-gray-200 shadow-sm">
                                                    <img src="{{ asset('') }}" alt="virtual account" class="h-6 w-auto">
                                                </div>
                                                <div class="flex-1">
                                                    <span class="block font-bold text-gray-900">Virtual Account</span>
                                                    <span class="text-xs text-gray-500">Verifikasi Otomatis</span>
                                                </div>
                                                <div class="absolute top-4 right-4 text-ubd-red">
                                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                </div>
                                            </label>
                                        </div>

                                        <button type="submit" class="mt-8 w-full bg-ubd-red hover:bg-red-800 text-white font-bold text-lg py-4 rounded-xl shadow-lg shadow-red-200 transition transform hover:-translate-y-1 flex justify-center items-center gap-2">
                                            <span>Bayar Sekarang</span>
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                        </button>
                                        <p class="text-center text-xs text-gray-400 mt-4">Transaksi Anda aman dan terenkripsi.</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
                
                <div class="h-20"></div>
            </main>
        </div>
    </div>

    <div class="fixed bottom-0 right-0 z-[100]">
        <button class="chat-toggle-button" id="chat-toggle-button" onclick="toggleChat()">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z"/></svg>
        </button>
        <div class="chat-popup-container" id="chat-popup-container">
            <div class="bg-ubd-red p-4 text-white flex justify-between items-center shadow-md">
                <div class="flex items-center gap-2"><span class="text-xl">🤖</span><h3 class="font-bold text-sm">UBD Assistant</h3></div>
                <button onclick="toggleChat()" class="text-white/80 hover:text-white">&times;</button>
            </div>
            <div class="p-4 h-64 overflow-y-auto bg-gray-50 space-y-3" id="chat-body">
                <div class="flex justify-start"><div class="bg-white border border-gray-200 p-3 rounded-tr-xl rounded-br-xl rounded-bl-xl text-xs text-gray-700 shadow-sm max-w-[85%]">Halo! Ada kendala saat pembayaran?</div></div>
            </div>
            <div class="p-3 bg-white border-t border-gray-100 flex gap-2">
                <input type="text" id="chat-input" placeholder="Ketik pesan..." class="w-full bg-gray-100 border-none rounded-full px-4 py-2 text-xs focus:ring-1 focus:ring-ubd-red">
                <button id="chat-send-btn" class="bg-ubd-red text-white w-8 h-8 rounded-full flex items-center justify-center hover:bg-red-900 transition flex-shrink-0 text-xs">➤</button>
            </div>
        </div> 
    </div>

    <script>
        const chatPopup = document.getElementById('chat-popup-container'); 
        const chatButton = document.getElementById('chat-toggle-button'); 
        const chatBody = document.getElementById('chat-body'); 
        const chatInput = document.getElementById('chat-input'); 
        const chatSendBtn = document.getElementById('chat-send-btn');
        
        function toggleChat() { chatPopup.classList.toggle('open'); chatButton.style.display = chatPopup.classList.contains('open') ? 'none' : 'flex'; }
        chatSendBtn.addEventListener('click', () => { 
            if(chatInput.value.trim()) { 
                addMsg(chatInput.value, 'user'); 
                chatInput.value = ''; 
                setTimeout(() => addMsg('Mohon tunggu, kami sedang mengecek status pembayaran.', 'ai'), 1000); 
            } 
        });
        function addMsg(text, type) { 
            const div = document.createElement('div'); 
            div.className = type === 'user' ? 'flex justify-end' : 'flex justify-start'; 
            const bubbleClass = type === 'user' ? 'bg-ubd-red text-white p-3 rounded-tl-xl rounded-br-xl rounded-bl-xl text-xs shadow-md max-w-[85%]' : 'bg-white border border-gray-200 p-3 rounded-tr-xl rounded-br-xl rounded-bl-xl text-xs shadow-sm max-w-[85%] text-gray-700'; 
            div.innerHTML = `<div class="${bubbleClass}">${text}</div>`; 
            chatBody.appendChild(div); 
            chatBody.scrollTop = chatBody.scrollHeight; 
        }
    </script>
</body>
</html>