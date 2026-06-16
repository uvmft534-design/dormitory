<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa | UBD Dormitory</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="//unpkg.com/alpinejs" defer></script>
    
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f3f4f6; }
        .bg-ubd-red { background-color: #991b1b; }
        .text-ubd-red { color: #991b1b; }
        .hover-ubd-red:hover { background-color: #7f1d1d; }
        .border-ubd-red { border-color: #991b1b; }
        [x-cloak] { display: none !important; }
        
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #991b1b; }

        /* Chat Widget */
        .chat-toggle-button { position: fixed; bottom: 30px; right: 30px; width: 56px; height: 56px; background-color: #991b1b; color: white; border-radius: 50%; display: flex; justify-content: center; align-items: center; box-shadow: 0 4px 14px rgba(153, 27, 27, 0.4); z-index: 50; transition: transform 0.2s ease; }
        .chat-popup-container { display: none; position: fixed; bottom: 100px; right: 30px; width: 350px; max-height: 500px; background: white; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); z-index: 51; flex-direction: column; overflow: hidden; opacity: 0; transform: translateY(20px); transition: all 0.3s ease; }
        .chat-popup-container.open { display: flex; opacity: 1; transform: translateY(0); }
    </style>
</head>

{{-- LOGIC PHP --}}
@php
    $currentBooking = $bookings->whereIn('status', ['pending_payment', 'pending_verification', 'approved', 'active'])->first();
    $myStatus = $currentBooking ? $currentBooking->status : null;
    $rejectedInvoices = $invoices->where('status', 'rejected');
    
    // Cek apakah ada active booking untuk tab pengajuan
    $isActiveUser = $bookings->where('status', 'approved')->first(); 
@endphp

<body class="text-gray-800 antialiased"
      x-data="{ 
          sidebarOpen: false,
          showBookingForm: false, 
          showUploadModal: false, 
          selectedInvoiceId: null, 
          selectedMonth: '',
          bookingStatus: '{{ $myStatus }}', 
          urlTemplate: '{{ route('invoice.pay', ['id' => '99999']) }}', 
          
          selectedRoomType: '',
          selectedRoomNumber: '', 
          selectedRoomFloor: '', 
          selectedPrice: 0,
          selectedBuilding: '',
          activeTab: 'kamar', 
          
          rooms: {{ Js::from($rooms) }}, 
          activeCategory: '{{ Auth::user()->gender }}', 

          get filteredRooms() {
              return this.rooms.filter(room => room.building === this.activeCategory);
          },

          selectRoom(type, number, floor, building, price) {
              this.selectedRoomType = type;
              this.selectedRoomNumber = number;
              this.selectedRoomFloor = floor;
              this.selectedBuilding = building;
              this.selectedPrice = price;
              this.showBookingForm = true;
              this.sidebarOpen = false;
              this.$nextTick(() => document.getElementById('booking-form-section').scrollIntoView({ behavior: 'smooth' }));
          },

          openPaymentModal(invoiceId, month) {
              this.selectedInvoiceId = invoiceId;
              this.selectedMonth = month;
              this.showUploadModal = true;
          }
      }">

    <div class="flex h-screen overflow-hidden bg-gray-50">
        
        <aside class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-200 transform transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-0 shadow-lg lg:shadow-none"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <div class="flex items-center justify-center h-20 border-b border-gray-100 px-6">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ asset('logo.png') }}" alt="UBD" class="h-10 w-auto">
                    <div><span class="block text-sm font-extrabold text-gray-900 leading-none">UBD</span><span class="block text-xs font-bold text-ubd-red tracking-wide">DORMITORY</span></div>
                </a>
            </div>
            <nav class="p-4 space-y-1 overflow-y-auto h-[calc(100vh-5rem)]">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 mt-2">Menu Utama</p>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-gray-600 rounded-xl hover:bg-gray-50 hover:text-ubd-red transition"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>Halaman Depan</a>
                
                <button @click="activeTab = 'kamar'; sidebarOpen = false" :class="activeTab === 'kamar' ? 'bg-red-50 text-ubd-red font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-ubd-red'" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>Daftar Kamar</button>
                
                <button @click="activeTab = 'tagihan'; sidebarOpen = false" :class="activeTab === 'tagihan' ? 'bg-red-50 text-ubd-red font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-ubd-red'" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>Tagihan & Sewa</button>
                
                <button @click="activeTab = 'history'; sidebarOpen = false" :class="activeTab === 'history' ? 'bg-red-50 text-ubd-red font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-ubd-red'" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>Riwayat Pemesanan</button>
                
                <button @click="activeTab = 'pengaduan'; sidebarOpen = false" :class="activeTab === 'pengaduan' ? 'bg-red-50 text-ubd-red font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-ubd-red'" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>Pusat Pengaduan</button>
                
                <button @click="activeTab = 'pengajuan_keluar'; sidebarOpen = false" :class="activeTab === 'pengajuan_keluar' ? 'bg-red-50 text-ubd-red font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-ubd-red'" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    Pengajuan Keluar
                </button>

                <div class="pt-4 mt-4 border-t border-gray-100">
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium text-red-600 rounded-xl hover:bg-red-50 transition"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>Keluar (Logout)</button></form>
                </div>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden relative">
            <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-6 lg:px-10 z-20">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700 lg:hidden focus:outline-none"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg></button>
                    <div><h1 class="text-xl font-bold text-gray-800 hidden sm:block">Dashboard Mahasiswa</h1><p class="text-xs text-gray-500 sm:block hidden">Universitas Buddhi Dharma</p></div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false" class="flex items-center gap-3 focus:outline-none">
                            <div class="text-right hidden md:block"><p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p><p class="text-xs text-gray-500">{{ Auth::user()->nim }}</p></div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-ubd-red to-red-800 text-white flex items-center justify-center font-bold shadow-md border-2 border-white">{{ substr(Auth::user()->name, 0, 1) }}</div>
                        </button>
                        <div x-show="open" x-cloak class="absolute right-0 mt-3 w-64 bg-white rounded-xl shadow-xl py-2 border border-gray-100 z-50 transform transition-all duration-200 origin-top-right">
                            <div class="px-5 py-3 border-b border-gray-50 bg-gray-50/50"><p class="text-xs font-bold text-gray-400 uppercase">Status Mahasiswa</p><p class="text-sm font-semibold text-gray-800 mt-1">{{ Auth::user()->program_studi }}</p><span class="inline-block mt-1 px-2 py-0.5 bg-red-100 text-ubd-red text-[10px] font-bold rounded-md uppercase">{{ Auth::user()->gender }}</span></div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 lg:p-10 scroll-smooth">
                
                @if(session('success')) <div class="mb-6 bg-white border-l-4 border-green-500 p-4 rounded-r-xl shadow-sm flex items-start gap-3" data-aos="fade-up"><div class="text-green-500 mt-0.5"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div><div><h4 class="font-bold text-sm text-gray-800">Berhasil</h4><p class="text-sm text-gray-600">{{ session('success') }}</p></div></div> @endif
                @if(session('error')) <div class="mb-6 bg-white border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm flex items-start gap-3" data-aos="fade-up"><div class="text-red-500 mt-0.5"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div><div><h4 class="font-bold text-sm text-gray-800">Terjadi Kesalahan</h4><p class="text-sm text-gray-600">{{ session('error') }}</p></div></div> @endif

                <div x-show="activeTab === 'kamar'" x-transition.opacity>
                    <div class="mb-8" data-aos="fade-down"><h2 class="text-2xl md:text-3xl font-extrabold text-gray-900">Selamat Datang, <span class="text-ubd-red">{{ explode(' ', Auth::user()->name)[0] }}!</span> 👋</h2><p class="text-gray-500 mt-2">Silakan pilih kamar yang tersedia di gedung <span class="font-bold text-gray-800">{{ Auth::user()->gender }}</span>.</p></div>
                    <div class="flex items-center gap-3 mb-6"><span class="bg-white border border-gray-200 px-4 py-1.5 rounded-full text-xs font-bold text-gray-600 shadow-sm flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-blue-500"></span> Gedung {{ Auth::user()->gender }}</span></div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        <template x-for="room in filteredRooms" :key="room.id">
                            <div class="group bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-200 overflow-hidden transition-all duration-300 flex flex-col h-full">
                                <div class="relative h-48 overflow-hidden bg-gray-200">
                                   <img 
                                        :src="room.img && room.img !== 'NON-AC.jpg' && room.img !== 'AC.webp' 
                                            ? '{{ asset('images/rooms') }}/' + room.img 
                                            : '{{ asset('Kamar.jpg') }}'" 
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                        alt="Foto Kamar"
                                    >
                                    
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                                    <div class="absolute top-3 left-3"><span :class="room.type === 'AC' ? 'bg-blue-500' : 'bg-gray-700'" class="text-white text-[10px] font-bold px-2.5 py-1 rounded-md shadow-sm uppercase tracking-wide" x-text="room.type"></span></div>
                                    <div class="absolute top-3 right-3"><span x-show="room.status === 'Tersedia'" class="bg-emerald-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1"><span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span> Available</span><span x-show="room.status !== 'Tersedia'" class="bg-red-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm">Full</span></div>
                                    <div class="absolute bottom-3 left-4 text-white"><p class="text-xs opacity-90 font-light">Lantai <span x-text="room.floor || '-'"></span></p><h4 class="text-xl font-bold" x-text="'Kamar ' + room.number"></h4></div>
                                </div>
                                <div class="p-5 flex-grow flex flex-col">
                                    <div class="space-y-2 mb-4">
                                        <div class="flex items-start gap-2 text-xs text-gray-500"><svg class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg><span>Kasur Springbed, Lemari, Meja Belajar</span></div>
                                        <div class="flex items-start gap-2 text-xs text-gray-500"><svg class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg><span x-text="room.type === 'AC' ? 'Fasilitas AC Pendingin Ruangan' : 'Fasilitas Kipas Angin'"></span></div>
                                    </div>
                                    <div class="mt-auto border-t border-gray-100 pt-4 flex items-center justify-between gap-2">
                                        <div><p class="text-[10px] text-gray-400 uppercase tracking-wider font-bold">Harga / Bulan</p><p class="text-lg font-bold text-ubd-red" x-text="'Rp ' + Number(room.price).toLocaleString('id-ID')"></p></div>
                                        <button x-show="!bookingStatus && room.status === 'Tersedia'" @click="selectRoom(room.type, room.number, room.floor, room.building, room.price)" class="bg-gray-900 hover:bg-ubd-red text-white text-xs font-bold px-6 py-2.5 rounded-xl transition-all duration-300 shadow-md transform hover:scale-105">Pilih</button>
                                        <button x-show="bookingStatus === 'pending_payment' || bookingStatus === 'pending_verification'" disabled class="bg-yellow-50 border border-yellow-200 text-yellow-700 text-[10px] font-bold px-4 py-2.5 rounded-xl cursor-not-allowed flex items-center gap-1 shadow-sm"><svg class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Menunggu Verifikasi</button>
                                        <button x-show="bookingStatus === 'approved' || bookingStatus === 'active'" disabled class="bg-green-50 border border-green-200 text-green-700 text-[10px] font-bold px-4 py-2.5 rounded-xl cursor-not-allowed flex items-center gap-1 shadow-sm"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Kamar Aktif</button>
                                        <button x-show="room.status !== 'Tersedia'" disabled class="bg-gray-100 text-gray-400 text-xs font-bold px-6 py-2.5 rounded-xl cursor-not-allowed">Penuh</button>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <template x-if="filteredRooms.length === 0"><div class="col-span-full bg-white p-12 rounded-2xl border border-gray-200 text-center"><h3 class="text-gray-900 font-bold">Data Tidak Ditemukan</h3><p class="text-gray-500 text-sm mt-1">Maaf, belum ada data kamar untuk gedung <span class="font-bold">{{ Auth::user()->gender }}</span>.</p></div></template>
                    </div>
                </div>

                <div x-show="activeTab === 'tagihan'" x-transition.opacity style="display: none;">
                    @php $activeBooking = $bookings->where('status', 'approved')->first(); @endphp 
                    @if($activeBooking) 
                    <div class="flex flex-col lg:flex-row gap-6">
                        <div class="lg:w-1/3">
                            <div class="bg-gradient-to-br from-[#991b1b] to-[#7f1d1d] rounded-2xl shadow-xl text-white p-6 relative overflow-hidden">
                                <div class="absolute -right-6 -top-6 w-32 h-32 bg-white opacity-10 rounded-full"></div>
                                <div class="relative z-10">
                                    <div class="flex justify-between items-start mb-6">
                                        <div><p class="text-red-100 text-xs font-semibold uppercase tracking-wider">Kamar Saat Ini</p><h2 class="text-3xl font-extrabold mt-1 text-white">{{ $activeBooking->room_number }}</h2></div>
                                        <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-lg text-xs font-bold text-white">{{ $activeBooking->building }}</span>
                                    </div>
                                    <div class="space-y-3 text-sm border-t border-white/20 pt-4">
                                        <div class="flex justify-between items-center text-red-50"><span>Mulai Sewa</span> <span class="font-bold text-white">{{ $activeBooking->created_at->format('d M Y') }}</span></div>
                                        <div class="flex justify-between items-center text-red-50"><span>Berakhir</span> <span class="font-bold text-white">{{ $activeBooking->created_at->addMonths($activeBooking->duration_months)->format('d M Y') }}</span></div>
                                        <div class="flex justify-between items-center text-red-50"><span>Sisa Durasi</span> <span class="font-bold text-yellow-300 bg-yellow-400/20 px-2 py-0.5 rounded">Aktif</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="lg:w-2/3 bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50"><h3 class="font-bold text-gray-800">Daftar Tagihan</h3><span class="text-xs bg-gray-200 text-gray-600 px-2 py-1 rounded">Total: {{ isset($invoices) ? $invoices->count() : 0 }}</span></div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-sm">
                                    <thead class="bg-gray-50 text-gray-500 font-semibold border-b border-gray-100"><tr><th class="px-6 py-3">Periode</th><th class="px-6 py-3">Jatuh Tempo</th><th class="px-6 py-3">Nominal</th><th class="px-6 py-3 text-center">Status</th><th class="px-6 py-3 text-right">Aksi</th></tr></thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @if(isset($invoices) && $invoices->count() > 0) 
                                            @foreach($invoices as $invoice)
                                            <tr class="hover:bg-gray-50/50 transition">
                                                <td class="px-6 py-4 font-bold text-gray-800">{{ $invoice->month }} {{ $invoice->year }}</td>
                                                <td class="px-6 py-4 text-gray-500 text-xs">{{ \Carbon\Carbon::parse($invoice->due_date)->format('d/m/Y') }}</td>
                                                <td class="px-6 py-4 font-medium text-gray-700">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                                                <td class="px-6 py-4 text-center">
                                                    @if($invoice->status == 'paid') <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Lunas</span> 
                                                    @elseif($invoice->status == 'pending') <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Proses</span> 
                                                    @elseif($invoice->status == 'rejected') <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200">Ditolak</span> 
                                                    @else <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Belum Bayar</span> @endif
                                                </td>
                                                <td class="px-6 py-4 text-right">
                                                    @if($invoice->status == 'unpaid' || $invoice->status == 'overdue') <button @click="openPaymentModal({{ $invoice->id }}, '{{ $invoice->month }} {{ $invoice->year }}')" class="text-ubd-red hover:text-red-800 text-xs font-bold underline">Bayar Sekarang</button> 
                                                    @elseif($invoice->status == 'rejected') <button @click="openPaymentModal({{ $invoice->id }}, '{{ $invoice->month }} {{ $invoice->year }}')" class="bg-red-600 text-white hover:bg-red-700 px-3 py-1 rounded text-xs font-bold shadow-sm transition">Upload Ulang</button> 
                                                    @else <span class="text-gray-300 text-xs">-</span> @endif
                                                </td>
                                            </tr>
                                            @endforeach 
                                        @else 
                                            <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Tidak ada tagihan aktif.</td></tr> 
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div> 
                    @else 
                    <div class="flex flex-col items-center justify-center py-16 bg-white rounded-2xl border border-dashed border-gray-300">
                        <div class="w-16 h-16 bg-red-50 text-ubd-red rounded-full flex items-center justify-center text-2xl mb-4">🏠</div>
                        <h3 class="text-lg font-bold text-gray-900">Belum Ada Sewa Aktif</h3>
                        <p class="text-gray-500 text-sm mt-1 mb-6 max-w-sm text-center">Silakan pilih kamar terlebih dahulu.</p>
                        <button @click="activeTab = 'kamar'" class="bg-ubd-red text-white px-6 py-2 rounded-lg text-sm font-bold shadow hover:bg-red-800 transition">Cari Kamar</button>
                    </div> 
                    @endif
                </div>

                <div x-show="activeTab === 'history'" x-transition.opacity style="display: none;">
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50"><h3 class="font-bold text-gray-800">Riwayat Booking</h3></div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-white text-gray-500 font-semibold border-b border-gray-100"><tr><th class="px-6 py-4">ID Transaksi</th><th class="px-6 py-4">Kamar</th><th class="px-6 py-4">Tanggal Booking</th><th class="px-6 py-4">Status</th></tr></thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach($bookings as $booking)
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="px-6 py-4 font-mono text-xs font-bold text-ubd-red">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</td>
                                        <td class="px-6 py-4"><div class="flex flex-col"><span class="font-bold text-gray-800">No. {{ $booking->room_number }}</span><span class="text-xs text-gray-500">{{ $booking->room_type }} - {{ $booking->building }}</span></div></td>
                                        <td class="px-6 py-4 text-gray-600">{{ $booking->created_at->format('d M Y, H:i') }}</td>
                                        <td class="px-6 py-4">
                                            @if($booking->status == 'pending_payment') <span class="bg-yellow-50 text-yellow-700 px-2 py-1 rounded text-xs font-bold border border-yellow-100">Menunggu Pembayaran</span> 
                                            @elseif($booking->status == 'approved') <span class="bg-green-50 text-green-700 px-2 py-1 rounded text-xs font-bold border border-green-100">Disetujui</span> 
                                            @elseif($booking->status == 'rejected') <span class="bg-red-50 text-red-700 px-2 py-1 rounded text-xs font-bold border border-red-100">Ditolak</span> 
                                            @else <span class="bg-gray-50 text-gray-600 px-2 py-1 rounded text-xs font-bold">Diproses</span> @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div x-show="activeTab === 'pengaduan'" x-transition.opacity style="display: none;">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div class="lg:col-span-1">
                            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 sticky top-6">
                                <h3 class="font-bold text-lg text-gray-800 mb-1">Buat Laporan</h3>
                                <p class="text-sm text-gray-500 mb-6">Sampaikan keluhan fasilitas atau keamanan.</p>
                                <form action="{{ route('complaint.store') }}" method="POST">@csrf
                                    <div class="space-y-4">
                                        <div><label class="block text-xs font-bold text-gray-700 uppercase mb-1">Judul</label><input type="text" name="subject" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-ubd-red focus:ring-1 focus:ring-ubd-red transition" placeholder="Contoh: AC Bocor"></div>
                                        <div><label class="block text-xs font-bold text-gray-700 uppercase mb-1">Deskripsi</label><textarea name="description" rows="5" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-ubd-red focus:ring-1 focus:ring-ubd-red transition resize-none" placeholder="Jelaskan detail masalahnya..."></textarea></div>
                                        <button type="submit" class="w-full bg-gray-900 text-white font-bold py-3 rounded-lg hover:bg-ubd-red transition shadow-lg shadow-gray-200">Kirim Laporan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="lg:col-span-2">
                            <h3 class="font-bold text-lg text-gray-800 mb-4">Riwayat Laporan Saya</h3>
                            <div class="space-y-4">
                                @if(isset($complaints) && $complaints->count() > 0) 
                                    @foreach($complaints as $complaint)
                                    <div class="bg-white border border-gray-200 p-5 rounded-2xl shadow-sm hover:shadow-md transition">
                                        <div class="flex justify-between items-start">
                                            <div><h4 class="font-bold text-gray-900 text-base">{{ $complaint->subject }}</h4><p class="text-xs text-gray-400 mt-1">{{ $complaint->created_at->format('d M Y') }}</p></div>
                                            <span class="px-3 py-1 bg-gray-100 text-gray-600 text-xs rounded-full font-bold capitalize">{{ $complaint->status }}</span>
                                        </div>
                                        <p class="text-gray-600 text-sm mt-3 bg-gray-50 p-3 rounded-lg">{{ $complaint->description }}</p>
                                    </div>
                                    @endforeach 
                                @else 
                                    <div class="text-center py-10 bg-white rounded-2xl border border-dashed border-gray-300"><p class="text-gray-400 text-sm">Belum ada riwayat pengaduan.</p></div> 
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'pengajuan_keluar'" x-transition.opacity style="display: none;">
                    <div class="max-w-4xl mx-auto">
                        <div class="mb-8 text-center" data-aos="fade-down">
                            <h2 class="text-2xl font-extrabold text-gray-900">Pengajuan Keluar Asrama</h2>
                            <p class="text-gray-500 mt-2">Ingin mengakhiri kontrak? Ajukan permohonan di sini.</p>
                        </div>

                        @if($isActiveUser)
                            @if(isset($myExitRequest) && $myExitRequest->status == 'pending')
                                <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-8 text-center">
                                    <div class="w-16 h-16 bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">⏳</div>
                                    <h3 class="text-xl font-bold text-gray-900">Pengajuan Sedang Diproses</h3>
                                    <p class="text-gray-600 mt-2">Anda telah mengajukan permohonan keluar pada tanggal <b>{{ \Carbon\Carbon::parse($myExitRequest->created_at)->format('d M Y') }}</b>.</p>
                                    <p class="text-sm text-gray-500 mt-4">Mohon tunggu konfirmasi dari Admin. Jika disetujui, status kamar aktif Anda akan otomatis berakhir.</p>
                                </div>
                            @else
                                <div class="bg-white border border-gray-200 rounded-2xl shadow-xl overflow-hidden">
                                    <div class="bg-ubd-red p-6 text-white">
                                        <h3 class="font-bold text-lg flex items-center gap-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                            Formulir Pengajuan Keluar
                                        </h3>
                                        <p class="text-red-100 text-sm mt-1">Kamar saat ini: <b>{{ $isActiveUser->room_number }}</b></p>
                                    </div>
                                    <form action="{{ route('dormitory.exit_request') }}" method="POST" class="p-8">
                                        @csrf
                                        <div class="space-y-6">
                                            <div>
                                                <label class="block text-sm font-bold text-gray-700 uppercase mb-2">Tanggal Rencana Keluar</label>
                                                <input type="date" name="planned_exit_date" required class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-ubd-red focus:ring-1 focus:ring-ubd-red transition bg-gray-50">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-bold text-gray-700 uppercase mb-2">Alasan Keluar</label>
                                                <textarea name="reason" rows="4" required class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-ubd-red focus:ring-1 focus:ring-ubd-red transition bg-gray-50 resize-none" placeholder="Contoh: Lulus kuliah, pindah kost..."></textarea>
                                            </div>
                                            <div class="pt-4">
                                                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin mengajukan keluar asrama?')" class="w-full bg-gray-900 text-white font-bold py-4 rounded-xl hover:bg-ubd-red transition shadow-lg">Kirim Pengajuan</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        @else
                            <div class="flex flex-col items-center justify-center py-16 bg-white rounded-2xl border border-dashed border-gray-300">
                                <div class="w-16 h-16 bg-gray-100 text-gray-400 rounded-full flex items-center justify-center text-2xl mb-4">🚫</div>
                                <h3 class="text-lg font-bold text-gray-900">Tidak Ada Kontrak Aktif</h3>
                                <p class="text-gray-500 text-sm mt-1 mb-6 text-center max-w-sm">Anda belum menyewa kamar, jadi tidak bisa mengajukan keluar.</p>
                                <button @click="activeTab = 'kamar'" class="bg-ubd-red text-white px-6 py-2 rounded-lg text-sm font-bold shadow hover:bg-red-800 transition">Cari Kamar</button>
                            </div>
                        @endif
                    </div>
                </div>

                <section id="booking-form-section" x-show="showBookingForm" x-cloak class="mt-8 bg-white border border-gray-200 rounded-2xl shadow-2xl overflow-hidden relative" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="bg-ubd-red p-6 text-white flex justify-between items-center"><h3 class="font-bold text-xl flex items-center gap-2">Konfirmasi Booking Kamar</h3><button @click="showBookingForm = false" class="bg-white/20 hover:bg-white/30 rounded-full w-8 h-8 flex items-center justify-center text-white transition">&times;</button></div>
                    <div class="p-8">
                        <form method="POST" action="{{ route('dormitory.checkout') }}">@csrf<input type="hidden" name="room_type" :value="selectedRoomType"><input type="hidden" name="room_number" :value="selectedRoomNumber"><input type="hidden" name="building" :value="selectedBuilding"><input type="hidden" name="floor" :value="selectedRoomFloor"><div class="flex flex-col md:flex-row gap-8"><div class="md:w-1/2 bg-gray-50 p-6 rounded-xl border border-gray-200"><p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Pilihan Anda</p><h2 class="text-4xl font-extrabold text-gray-900 mb-1" x-text="selectedRoomNumber"></h2><span class="inline-block bg-gray-800 text-white text-xs font-bold px-2 py-1 rounded mb-4" x-text="selectedRoomType"></span><div class="grid grid-cols-2 gap-4 mt-4 pt-4 border-t border-gray-200"><div><span class="text-xs text-gray-500 block">Gedung</span><span class="font-bold text-gray-800" x-text="selectedBuilding"></span></div><div><span class="text-xs text-gray-500 block">Lantai</span><span class="font-bold text-gray-800" x-text="selectedRoomFloor || '-'"></span></div></div></div><div class="md:w-1/2 flex flex-col justify-center"><label class="block text-sm font-bold text-gray-700 uppercase mb-3">Durasi Sewa</label><select name="months_dropdown" required class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:outline-none focus:border-ubd-red focus:ring-1 focus:ring-ubd-red bg-white mb-6"><option value="2">2 Bulan (Deposit Awal)</option><option value="3">3 Bulan</option><option value="6">6 Bulan (1 Semester)</option><option value="12">12 Bulan (1 Tahun)</option></select><button type="submit" class="w-full bg-ubd-red hover:bg-red-800 text-white font-bold py-4 rounded-xl shadow-lg transition transform hover:-translate-y-0.5">Lanjut Pembayaran</button></div></div></form>
                    </div>
                </section>
                <div class="h-20"></div>
            </main>
        </div>
    </div>

    <div x-show="showUploadModal" x-cloak class="fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
            <div x-show="showUploadModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" @click="showUploadModal = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showUploadModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="relative inline-block align-middle bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:max-w-md w-full">
                
                <form method="POST" :action="urlTemplate.replace('99999', selectedInvoiceId)" enctype="multipart/form-data" x-data="{ fileName: '' }">
                    @csrf
                    <div class="bg-white px-6 pt-6 pb-4">
                        <div class="text-center">
                            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                                <svg class="h-6 w-6 text-ubd-red" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                            </div>
                            <h3 class="text-lg leading-6 font-bold text-gray-900">Upload Bukti Pembayaran</h3>
                            <p class="text-sm text-gray-500 mt-2">Tagihan Bulan <span class="font-bold text-gray-800" x-text="selectedMonth"></span></p>

                            <div class="mt-6 border-2 border-dashed rounded-xl p-8 text-center transition cursor-pointer relative group"
                                 :class="fileName ? 'border-green-500 bg-green-50' : 'border-gray-300 hover:bg-gray-50'">
                                <input type="file" name="payment_proof" required 
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                       @change="fileName = $event.target.files[0].name">
                                <div class="text-gray-400 group-hover:text-ubd-red transition">
                                    <div x-show="!fileName">
                                        <span class="block text-sm font-semibold">Klik area ini untuk upload</span>
                                        <span class="block text-xs mt-1">JPG, PNG (Max 2MB)</span>
                                    </div>
                                    <div x-show="fileName" class="text-green-600">
                                        <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span class="block text-sm font-bold break-all" x-text="fileName"></span>
                                        <span class="block text-xs mt-1 text-green-500 font-bold">File Siap Dikirim!</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 flex flex-col-reverse sm:flex-row gap-2">
                        <button type="button" @click="showUploadModal = false; fileName = ''" class="w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:text-sm">Batal</button>
                        <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-ubd-red text-base font-medium text-white hover:bg-red-800 sm:text-sm">Kirim Bukti</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="fixed bottom-0 right-0 z-[100]"><button class="chat-toggle-button" id="chat-toggle-button" onclick="toggleChat()"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z"/></svg></button><div class="chat-popup-container" id="chat-popup-container"><div class="bg-ubd-red p-4 text-white flex justify-between items-center shadow-md"><div class="flex items-center gap-2"><span class="text-xl">🤖</span><h3 class="font-bold text-sm">UBD Assistant</h3></div><button onclick="toggleChat()" class="text-white/80 hover:text-white">&times;</button></div><div class="p-4 h-64 overflow-y-auto bg-gray-50 space-y-3" id="chat-body"><div class="flex justify-start"><div class="bg-white border border-gray-200 p-3 rounded-tr-xl rounded-br-xl rounded-bl-xl text-xs text-gray-700 shadow-sm max-w-[85%]">Halo! Butuh bantuan seputar asrama?</div></div></div><div class="p-3 bg-white border-t border-gray-100 flex gap-2"><input type="text" id="chat-input" placeholder="Ketik pesan..." class="w-full bg-gray-100 border-none rounded-full px-4 py-2 text-xs focus:ring-1 focus:ring-ubd-red"><button id="chat-send-btn" class="bg-ubd-red text-white w-8 h-8 rounded-full flex items-center justify-center hover:bg-red-900 transition flex-shrink-0 text-xs">➤</button></div></div></div>
    
    <script>const chatPopup=document.getElementById('chat-popup-container');const chatButton=document.getElementById('chat-toggle-button');const chatBody=document.getElementById('chat-body');const chatInput=document.getElementById('chat-input');const chatSendBtn=document.getElementById('chat-send-btn');function toggleChat(){chatPopup.classList.toggle('open');chatButton.style.display=chatPopup.classList.contains('open')?'none':'flex'}chatSendBtn.addEventListener('click',()=>{if(chatInput.value.trim()){addMsg(chatInput.value,'user');chatInput.value='';setTimeout(()=>addMsg('Terima kasih. Admin akan segera merespons.','ai'),1000)}});function addMsg(text,type){const div=document.createElement('div');div.className=type==='user'?'flex justify-end':'flex justify-start';const bubbleClass=type==='user'?'bg-ubd-red text-white p-3 rounded-tl-xl rounded-br-xl rounded-bl-xl text-xs shadow-md max-w-[85%]':'bg-white border border-gray-200 p-3 rounded-tr-xl rounded-br-xl rounded-bl-xl text-xs shadow-sm max-w-[85%] text-gray-700';div.innerHTML=`<div class="${bubbleClass}">${text}</div>`;chatBody.appendChild(div);chatBody.scrollTop=chatBody.scrollHeight}</script><script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script><script>AOS.init({duration:600,once:true});</script>
</body>
</html>