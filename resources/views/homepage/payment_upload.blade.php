<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Bukti Bayar | UBD Dormitory</title>
    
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

        /* Chat Widget Styles */
        .chat-toggle-button { position: fixed; bottom: 30px; right: 30px; width: 56px; height: 56px; background-color: #991b1b; color: white; border-radius: 50%; display: flex; justify-content: center; align-items: center; box-shadow: 0 4px 14px rgba(153, 27, 27, 0.4); z-index: 50; transition: transform 0.2s ease; }
        .chat-popup-container { display: none; position: fixed; bottom: 100px; right: 30px; width: 350px; max-height: 500px; background: white; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); z-index: 51; flex-direction: column; overflow: hidden; opacity: 0; transform: translateY(20px); transition: all 0.3s ease; }
        .chat-popup-container.open { display: flex; opacity: 1; transform: translateY(0); }
    </style>
</head>
<body class="text-gray-800 antialiased" x-data="{ sidebarOpen: false }">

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

                <div class="px-4 py-3 mt-2 bg-yellow-50 rounded-xl border border-yellow-100">
                    <p class="text-xs font-bold text-yellow-700 uppercase mb-1">Status</p>
                    <p class="text-sm font-bold text-gray-800">Menunggu Bukti</p>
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
                        <h1 class="text-xl font-bold text-gray-800 hidden sm:block">Konfirmasi Pembayaran</h1>
                        <p class="text-xs text-gray-500 sm:block hidden">Langkah terakhir untuk reservasi kamar.</p>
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

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 lg:p-10 flex items-center justify-center">
                
                <div class="w-full max-w-2xl">
                    
                    <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden relative">
                        <div class="bg-yellow-50 border-b border-yellow-100 px-8 py-6 flex items-center gap-4">
                            <div class="bg-yellow-100 p-3 rounded-full text-yellow-600 shadow-sm border border-yellow-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-gray-900">Menunggu Bukti Transfer</h2>
                                <p class="text-sm text-gray-500">Mohon selesaikan pembayaran agar booking terverifikasi.</p>
                            </div>
                        </div>

                        <div class="p-8">
                            
                            <div class="bg-gradient-to-r from-gray-50 to-gray-100 border border-gray-200 rounded-xl p-6 text-center mb-8 relative overflow-hidden group">
                                <div class="absolute top-0 right-0 w-24 h-24 bg-blue-100 rounded-full opacity-20 -mr-10 -mt-10 transition group-hover:scale-150"></div>
                                
                                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-2">Transfer melalui Virtual Account</p>
                                <div class="flex items-center justify-center gap-3 mb-2">
                                    <span class="text-3xl font-mono font-bold text-gray-800 tracking-wider">880123456789</span>
                                    <button onclick="navigator.clipboard.writeText('880123456789'); alert('Nomor VA disalin!')" class="text-gray-400 hover:text-ubd-red transition" title="Salin">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                    </button>
                                </div>
                                <p class="text-xs text-gray-400 mb-6">a.n Universitas Buddhi Dharma</p>
                                
                                <div class="border-t border-gray-200 pt-4">
                                    <p class="text-gray-500 text-xs font-bold uppercase mb-1">Total Nominal Deposit (2 Bulan)</p>
                                    @php
                                        $deposit = ($booking->total_price / $booking->duration_months) * 2;
                                    @endphp
                                    <p class="text-4xl font-extrabold text-ubd-red">Rp {{ number_format($deposit, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            <form action="{{ route('payment.store_proof', $booking->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="space-y-6">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">Upload Foto Bukti</label>
                                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:bg-gray-50 hover:border-ubd-red transition cursor-pointer relative group">
                                            <div class="space-y-2 text-center relative z-10">
                                                <div class="mx-auto h-12 w-12 text-gray-400 group-hover:text-ubd-red transition">
                                                    <svg stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </div>
                                                <div class="flex text-sm text-gray-600 justify-center">
                                                    <label for="file-upload" class="relative cursor-pointer rounded-md font-bold text-ubd-red hover:text-red-900 focus-within:outline-none">
                                                        <span>Pilih File</span>
                                                        <input id="file-upload" name="payment_proof" type="file" class="sr-only" accept="image/*" onchange="previewImage(event)" required>
                                                    </label>
                                                    <p class="pl-1">atau drag and drop</p>
                                                </div>
                                                <p class="text-xs text-gray-500">PNG, JPG, JPEG (Maks. 2MB)</p>
                                            </div>
                                        </div>
                                        @error('payment_proof')
                                            <p class="text-red-500 text-xs mt-2 font-bold flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <div id="image-preview" class="hidden text-center bg-gray-50 p-4 rounded-xl border border-gray-200">
                                        <p class="text-xs font-bold text-gray-500 mb-2 uppercase tracking-wide">Preview File Anda</p>
                                        <img id="preview-src" src="" alt="Preview" class="mx-auto max-h-48 rounded-lg shadow-sm border border-gray-300">
                                    </div>

                                    <div class="pt-4">
                                        <button type="submit" class="w-full flex justify-center items-center gap-2 py-4 px-4 border border-transparent rounded-xl shadow-lg shadow-red-100 text-sm font-bold text-white bg-ubd-red hover:bg-red-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition transform hover:-translate-y-0.5">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            Kirim Bukti Pembayaran
                                        </button>
                                        <a href="{{ url('/dashboard') }}" class="block text-center mt-4 text-xs font-bold text-gray-400 hover:text-gray-600 transition">Batal & Kembali ke Dashboard</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                </div>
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
                <div class="flex justify-start"><div class="bg-white border border-gray-200 p-3 rounded-tr-xl rounded-br-xl rounded-bl-xl text-xs text-gray-700 shadow-sm max-w-[85%]">Halo! Kesulitan upload bukti?</div></div>
            </div>
            <div class="p-3 bg-white border-t border-gray-100 flex gap-2">
                <input type="text" id="chat-input" placeholder="Ketik pesan..." class="w-full bg-gray-100 border-none rounded-full px-4 py-2 text-xs focus:ring-1 focus:ring-ubd-red">
                <button id="chat-send-btn" class="bg-ubd-red text-white w-8 h-8 rounded-full flex items-center justify-center hover:bg-red-900 transition flex-shrink-0 text-xs">➤</button>
            </div>
        </div> 
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('preview-src');
                output.src = reader.result;
                document.getElementById('image-preview').classList.remove('hidden');
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        // Chat Script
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
                setTimeout(() => addMsg('Kami akan segera memverifikasi data Anda.', 'ai'), 1000); 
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