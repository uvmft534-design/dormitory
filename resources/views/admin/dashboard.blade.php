<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | UBD Dormitory</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="//unpkg.com/alpinejs" defer></script>
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .bg-ubd-red { background-color: #991b1b; }
        .text-ubd-red { color: #991b1b; }
        .hover-ubd-red:hover { background-color: #7f1d1d; }
        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #991b1b; }
    </style>
</head>
<body class="text-slate-800 antialiased" 
      x-data="{ 
          sidebarOpen: false, 
          activeTab: 'dashboard',
          searchTerm: '' 
      }">

    <div class="flex h-screen overflow-hidden bg-slate-50">

        <aside class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-200 transform transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-0 shadow-lg lg:shadow-none flex flex-col"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <div class="flex items-center justify-center h-20 border-b border-gray-100 px-6 shrink-0">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo.png') }}" alt="UBD" class="h-10 w-auto">
                    <div><span class="block text-sm font-extrabold text-gray-900 leading-none">UBD</span><span class="block text-[10px] font-bold text-ubd-red tracking-wide uppercase">Admin Panel</span></div>
                </div>
            </div>
            <nav class="flex-1 px-4 space-y-1 overflow-y-auto py-6">
                <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Overview</p>
                <button @click="activeTab = 'dashboard'; searchTerm = ''; sidebarOpen = false" :class="activeTab === 'dashboard' ? 'bg-red-50 text-ubd-red font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-ubd-red'" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>Dashboard
                </button>

                <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 mt-6">Validasi & Data</p>
                
                <button @click="activeTab = 'verifikasi-akun'; searchTerm = ''; sidebarOpen = false" :class="activeTab === 'verifikasi-akun' ? 'bg-red-50 text-ubd-red font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-ubd-red'" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition justify-between">
                    <div class="flex items-center gap-3"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>Data Akun</div>
                    @if($stats['pending_users'] > 0) <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $stats['pending_users'] }}</span> @endif
                </button>

                <button @click="activeTab = 'verifikasi-booking'; searchTerm = ''; sidebarOpen = false" :class="activeTab === 'verifikasi-booking' ? 'bg-red-50 text-ubd-red font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-ubd-red'" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition justify-between">
                    <div class="flex items-center gap-3"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>Data Booking</div>
                    @if($stats['pending_bookings'] > 0) <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $stats['pending_bookings'] }}</span> @endif
                </button>

                <button @click="activeTab = 'verifikasi-tagihan'; searchTerm = ''; sidebarOpen = false" :class="activeTab === 'verifikasi-tagihan' ? 'bg-red-50 text-ubd-red font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-ubd-red'" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition justify-between">
                    <div class="flex items-center gap-3"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>Data Tagihan</div>
                    @if($stats['pending_invoices'] > 0) <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $stats['pending_invoices'] }}</span> @endif
                </button>

                <button @click="activeTab = 'verifikasi-keluar'; searchTerm = ''; sidebarOpen = false" :class="activeTab === 'verifikasi-keluar' ? 'bg-red-50 text-ubd-red font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-ubd-red'" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition justify-between">
                    <div class="flex items-center gap-3"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>Pengajuan Keluar</div>
                    @if($stats['pending_exit_requests'] > 0) <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $stats['pending_exit_requests'] }}</span> @endif
                </button>

                <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 mt-6">Manajemen</p>
                <button @click="activeTab = 'kamar'; searchTerm = ''; sidebarOpen = false" :class="activeTab === 'kamar' ? 'bg-red-50 text-ubd-red font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-ubd-red'" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>Data Kamar</button>
                
                <button @click="activeTab = 'pengaduan'; searchTerm = ''; sidebarOpen = false" :class="activeTab === 'pengaduan' ? 'bg-red-50 text-ubd-red font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-ubd-red'" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition justify-between">
                    <div class="flex items-center gap-3"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>Pusat Pengaduan</div>
                    @if($stats['pending_complaints'] > 0) <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $stats['pending_complaints'] }}</span> @endif
                </button>
                
                <button @click="activeTab = 'laporan'; sidebarOpen = false" :class="activeTab === 'laporan' ? 'bg-red-50 text-ubd-red font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-ubd-red'" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>Laporan & Export</button>
            </nav>
            <div class="p-4 border-t border-gray-100"><form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium text-red-600 rounded-xl hover:bg-red-50 transition"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>Keluar</button></form></div>
        </aside>

        <main class="flex-1 flex flex-col overflow-hidden relative transition-all duration-300">
            <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-6 lg:px-10 z-20 shrink-0">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700 lg:hidden focus:outline-none"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg></button>
                    <div><h1 class="text-xl font-bold text-gray-800" x-text="activeTab.replace('-', ' ').toUpperCase()"></h1><p class="text-xs text-gray-500 hidden sm:block">Administrator Panel</p></div>
                </div>
                <div class="flex-1 max-w-md mx-4" x-show="activeTab !== 'dashboard' && activeTab !== 'laporan'">
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3"><svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg></span>
                        <input type="text" x-model="searchTerm" placeholder="Cari Nama, NIM, atau Status..." class="w-full bg-gray-100 border-none rounded-xl py-2 pl-10 pr-4 text-sm focus:ring-2 focus:ring-ubd-red transition" autocomplete="off">
                    </div>
                </div>
                <div class="flex items-center gap-3"><div class="text-right hidden md:block"><p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p><p class="text-xs text-gray-500">Super Admin</p></div><div class="w-10 h-10 rounded-full bg-ubd-red text-white flex items-center justify-center font-bold">A</div></div>
            </header>

            <div class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 p-6 lg:p-10">
                @if(session('success')) <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl shadow-sm flex items-start gap-3"><div class="text-green-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div><div class="flex-1"><h4 class="font-bold text-sm text-gray-800">Berhasil</h4><p class="text-sm text-gray-600">{{ session('success') }}</p></div><button @click="show = false">&times;</button></div> @endif

                <div x-show="activeTab === 'dashboard'" x-transition.opacity>
    
    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        Data Mahasiswa
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <div>
                <p class="text-gray-500 text-[10px] font-bold uppercase tracking-wide">Total User</p>
                <h3 class="text-2xl font-extrabold text-gray-800">{{ $stats['total_users'] }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 cursor-pointer hover:shadow-md transition" @click="activeTab = 'verifikasi-akun'">
            <div class="p-3 bg-orange-50 text-orange-600 rounded-xl relative">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                @if($stats['pending_users'] > 0) <span class="absolute -top-1 -right-1 flex h-3 w-3"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span><span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span></span> @endif
            </div>
            <div>
                <p class="text-gray-500 text-[10px] font-bold uppercase tracking-wide text-orange-600">Verifikasi User</p>
                <h3 class="text-2xl font-extrabold text-gray-800">{{ $stats['pending_users'] }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="p-3 bg-green-50 text-green-600 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-gray-500 text-[10px] font-bold uppercase tracking-wide">User Aktif</p>
                <h3 class="text-2xl font-extrabold text-gray-800">{{ $stats['active_users'] }}</h3>
            </div>
        </div>
    </div>

    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2 mt-8">
        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
        Operasional & Hunian
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 cursor-pointer hover:shadow-md transition" @click="activeTab = 'verifikasi-booking'">
            <div class="p-3 bg-yellow-50 text-yellow-600 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-gray-500 text-[10px] font-bold uppercase tracking-wide">Verif. Booking</p>
                <h3 class="text-2xl font-extrabold text-gray-800">{{ $stats['pending_bookings'] }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 cursor-pointer hover:shadow-md transition" @click="activeTab = 'verifikasi-tagihan'">
            <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div>
                <p class="text-gray-500 text-[10px] font-bold uppercase tracking-wide">Verif. Tagihan</p>
                <h3 class="text-2xl font-extrabold text-gray-800">{{ $stats['pending_invoices'] }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 cursor-pointer hover:shadow-md transition" @click="activeTab = 'kamar'">
            <div class="p-3 bg-red-50 text-ubd-red rounded-xl">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M2 22h20V2L2 2v20zM12 11h2v2h-2v-2z"></path></svg>
            </div>
            <div>
                <p class="text-gray-500 text-[10px] font-bold uppercase tracking-wide">Total Kamar</p>
                <h3 class="text-2xl font-extrabold text-gray-800">{{ $stats['total_rooms'] }}</h3>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="p-3 bg-gray-50 text-gray-600 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
            <div>
                <p class="text-gray-500 text-[10px] font-bold uppercase tracking-wide">Kamar Terisi</p>
                <h3 class="text-2xl font-extrabold text-gray-800">{{ $stats['filled_rooms'] }}</h3>
            </div>
        </div>
    </div>
</div>

                <div x-show="activeTab === 'verifikasi-akun'" style="display: none;">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 text-gray-500 font-bold border-b border-gray-100"><tr><th class="px-6 py-4">Mahasiswa</th><th class="px-6 py-4">Fakultas</th><th class="px-6 py-4 text-center">Status</th><th class="px-6 py-4 text-center">Aksi</th></tr></thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($users as $user)
                                    <tr class="hover:bg-gray-50 transition" x-show="$el.innerText.toLowerCase().includes(searchTerm.toLowerCase())">
                                        <td class="px-6 py-4"><p class="font-bold text-gray-800">{{ $user->name }}</p><p class="text-xs text-gray-500">{{ $user->nim }}</p></td>
                                        <td class="px-6 py-4 text-gray-600">{{ $user->fakultas }}</td>
                                        <td class="px-6 py-4 text-center">
                                            @if($user->status == 'active') <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-bold">Aktif</span>
                                            @elseif($user->status == 'pending') <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-bold">Pending</span>
                                            @else <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-bold">Ditolak</span> @endif
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($user->status == 'pending')
                                            <form action="{{ route('admin.user_verify', $user->id) }}" method="POST" class="flex justify-center gap-2">@csrf
                                                <button type="submit" name="action" value="approve" class="bg-emerald-50 text-emerald-600 border border-emerald-200 px-3 py-1 rounded text-xs font-bold hover:bg-emerald-100">✔</button>
                                                <button type="submit" name="action" value="reject" class="bg-red-50 text-red-600 border border-red-200 px-3 py-1 rounded text-xs font-bold hover:bg-red-100">✖</button>
                                            </form>
                                            @else <span class="text-gray-300 text-xs">Selesai</span> @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'verifikasi-booking'" style="display: none;">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 text-gray-500 font-bold border-b border-gray-100"><tr><th class="px-6 py-4">Mahasiswa</th><th class="px-6 py-4">Kamar</th><th class="px-6 py-4">Bukti</th><th class="px-6 py-4 text-center">Status</th><th class="px-6 py-4 text-center">Aksi</th></tr></thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($bookings as $booking)
                                    <tr class="hover:bg-gray-50 transition" x-show="$el.innerText.toLowerCase().includes(searchTerm.toLowerCase())">
                                        <td class="px-6 py-4"><p class="font-bold text-gray-800">{{ $booking->user->name }}</p><span class="text-xs bg-gray-100 px-2 rounded">#{{ $booking->id }}</span></td>
                                        <td class="px-6 py-4"><p class="font-bold">No. {{ $booking->room_number }}</p><p class="text-xs">{{ $booking->building }}</p></td>
                                        <td class="px-6 py-4">@if($booking->payment_proof) <a href="{{ asset('payment_proofs/' . $booking->payment_proof) }}" target="_blank" class="text-blue-600 underline text-xs font-bold">Lihat</a> @else - @endif</td>
                                        <td class="px-6 py-4 text-center">
                                            @if($booking->status == 'approved' || $booking->status == 'active') <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-bold">Disetujui</span>
                                            @elseif($booking->status == 'pending_verification') <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-bold">Verifikasi</span>
                                            @elseif($booking->status == 'pending_payment') <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs font-bold">Belum Bayar</span>
                                            @elseif($booking->status == 'finished') <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold">Selesai</span>
                                            @else <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-bold">Ditolak</span> @endif
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($booking->status == 'pending_verification')
                                            <form action="{{ route('admin.verify', $booking->id) }}" method="POST" class="flex justify-center gap-2">@csrf
                                                <button type="submit" name="action" value="approve" class="bg-green-600 text-white px-3 py-1 rounded text-xs font-bold">Terima</button>
                                                <button type="submit" name="action" value="reject" class="bg-red-100 text-red-600 px-3 py-1 rounded text-xs font-bold">Tolak</button>
                                            </form>
                                            @else <span class="text-gray-300 text-xs">-</span> @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'verifikasi-tagihan'" style="display: none;">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 text-gray-500 font-bold border-b border-gray-100"><tr><th class="px-6 py-4">Mahasiswa</th><th class="px-6 py-4">Periode</th><th class="px-6 py-4">Bukti</th><th class="px-6 py-4 text-center">Status</th><th class="px-6 py-4 text-center">Aksi</th></tr></thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($invoices as $invoice)
                                    <tr class="hover:bg-gray-50 transition" x-show="$el.innerText.toLowerCase().includes(searchTerm.toLowerCase())">
                                        <td class="px-6 py-4 font-bold">{{ $invoice->user->name }}</td>
                                        <td class="px-6 py-4">{{ $invoice->month }} {{ $invoice->year }}</td>
                                        <td class="px-6 py-4">@if($invoice->payment_proof) <a href="{{ asset('payment_proofs/' . $invoice->payment_proof) }}" target="_blank" class="text-blue-600 underline text-xs font-bold">Foto</a> @else - @endif</td>
                                        <td class="px-6 py-4 text-center">
                                            @if($invoice->status == 'paid') <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-bold">Lunas</span>
                                            @elseif($invoice->status == 'pending') <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-bold">Pending</span>
                                            @else <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-bold">Belum/Tolak</span> @endif
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($invoice->status == 'pending')
                                            <form action="{{ route('admin.invoice.verify', $invoice->id) }}" method="POST" class="flex justify-center gap-2">@csrf
                                                <button type="submit" name="action" value="approve" class="bg-green-600 text-white px-3 py-1 rounded text-xs font-bold">ACC</button>
                                                <button type="submit" name="action" value="reject" class="bg-red-100 text-red-600 px-3 py-1 rounded text-xs font-bold">Tolak</button>
                                            </form>
                                            @else <span class="text-gray-300 text-xs">-</span> @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'verifikasi-keluar'" style="display: none;">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 text-gray-500 font-bold border-b border-gray-100"><tr><th class="px-6 py-4">Tgl Request</th><th class="px-6 py-4">Mahasiswa</th><th class="px-6 py-4">Kamar</th><th class="px-6 py-4">Alasan</th><th class="px-6 py-4 text-center">Status</th><th class="px-6 py-4 text-center">Aksi</th></tr></thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($exitRequests as $req)
                                    <tr class="hover:bg-gray-50 transition" x-show="$el.innerText.toLowerCase().includes(searchTerm.toLowerCase())">
                                        <td class="px-6 py-4 text-gray-500">{{ $req->created_at->format('d/m/Y') }}</td>
                                        <td class="px-6 py-4 font-bold">{{ $req->user->name }}</td>
                                        <td class="px-6 py-4">{{ $req->booking->room_number ?? '-' }}</td>
                                        <td class="px-6 py-4 italic text-gray-600">"{{ $req->reason }}"</td>
                                        <td class="px-6 py-4 text-center">
                                            @if($req->status == 'approved') <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-bold">Disetujui</span>
                                            @elseif($req->status == 'pending') <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-bold">Pending</span>
                                            @else <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-bold">Ditolak</span> @endif
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($req->status == 'pending')
                                            <div class="flex justify-center gap-2">
                                                <form action="{{ route('admin.exit_approve', $req->id) }}" method="POST" onsubmit="return confirm('Yakin setujui?')">@csrf<button class="bg-green-600 text-white px-3 py-1 rounded text-xs font-bold">ACC</button></form>
                                                <form action="{{ route('admin.exit_reject', $req->id) }}" method="POST" onsubmit="return confirm('Yakin tolak?')">@csrf<button class="bg-red-600 text-white px-3 py-1 rounded text-xs font-bold">Tolak</button></form>
                                            </div>
                                            @else <span class="text-gray-300 text-xs">Selesai</span> @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'kamar'" style="display: none;">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-800">Data Kamar</h3>
                        <a href="{{ route('rooms.create') }}" class="bg-ubd-red text-white px-5 py-2.5 rounded-xl text-sm font-bold">Tambah Kamar</a>
                    </div>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 text-gray-500 font-bold border-b border-gray-100"><tr><th class="px-6 py-4">Nomor</th><th class="px-6 py-4">Tipe</th><th class="px-6 py-4">Status</th><th class="px-6 py-4">Penghuni</th><th class="px-6 py-4 text-center">Aksi</th></tr></thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($rooms as $room)
                                    <tr class="hover:bg-gray-50 transition" x-show="$el.innerText.toLowerCase().includes(searchTerm.toLowerCase())">
                                        <td class="px-6 py-4 font-bold">{{ $room->number }}</td>
                                        <td class="px-6 py-4">{{ $room->type }} ({{ $room->building }})</td>
                                        <td class="px-6 py-4">@if($room->status == 'Tersedia') <span class="text-green-600 font-bold">Tersedia</span> @else <span class="text-red-600 font-bold">Penuh</span> @endif</td>
                                        <td class="px-6 py-4">@if($room->activeBooking && $room->activeBooking->user) {{ $room->activeBooking->user->name }} @else - @endif</td>
                                        <td class="px-6 py-4 text-center"><a href="{{ route('rooms.edit', $room->id) }}" class="text-blue-600 font-bold">Edit</a> <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" class="inline ml-2" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-red-600 font-bold">Hapus</button></form></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'pengaduan'" style="display: none;">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 text-gray-500 font-bold border-b border-gray-100"><tr><th class="px-6 py-4">Pelapor</th><th class="px-6 py-4">Keluhan</th><th class="px-6 py-4 text-center">Status</th><th class="px-6 py-4 text-center">Aksi</th></tr></thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($complaints as $complaint)
                                    <tr class="hover:bg-gray-50 transition" x-show="$el.innerText.toLowerCase().includes(searchTerm.toLowerCase())">
                                        <td class="px-6 py-4 font-bold">{{ $complaint->user->name }}</td>
                                        <td class="px-6 py-4">{{ $complaint->subject }} <br> <span class="text-xs text-gray-500">{{ Str::limit($complaint->description, 50) }}</span></td>
                                        <td class="px-6 py-4 text-center">
                                            @if($complaint->status == 'Pending') <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded text-xs font-bold">Pending</span>
                                            @elseif($complaint->status == 'Proses') <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold">Proses</span>
                                            @else <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-bold">Selesai</span> @endif
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <form action="{{ route('admin.complaint.update', $complaint->id) }}" method="POST" class="flex justify-center gap-2">@csrf
                                                @if($complaint->status != 'Proses') <button type="submit" name="status" value="Proses" class="text-blue-600 border border-blue-200 px-2 py-1 rounded text-xs font-bold">Proses</button> @endif
                                                @if($complaint->status != 'Selesai') <button type="submit" name="status" value="Selesai" class="text-green-600 border border-green-200 px-2 py-1 rounded text-xs font-bold">Selesai</button> @endif
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'laporan'" style="display: none;" x-data="{ reportSubTab: 'keuangan' }">
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-gray-200 hover:shadow-lg transition group cursor-pointer" @click="reportSubTab = 'keuangan'" :class="reportSubTab === 'keuangan' ? 'ring-2 ring-ubd-red' : ''">
            <div class="flex justify-between items-start">
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600 mb-4"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.report.pdf', ['type' => 'payments']) }}" class="text-[10px] font-bold bg-red-50 text-red-600 px-2 py-1 rounded hover:bg-red-100">PDF</a>
                    <a href="{{ route('admin.report.excel', ['type' => 'payment_history']) }}" class="text-[10px] font-bold bg-green-50 text-green-600 px-2 py-1 rounded hover:bg-green-100">Excel</a>
                </div>
            </div>
            <h4 class="font-bold text-gray-800">Laporan Keuangan</h4>
            <p class="text-xs text-gray-500 mt-1">Rekap pembayaran masuk & tagihan.</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-200 hover:shadow-lg transition group cursor-pointer" @click="reportSubTab = 'pengaduan'" :class="reportSubTab === 'pengaduan' ? 'ring-2 ring-ubd-red' : ''">
             <div class="flex justify-between items-start">
                <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-orange-600 mb-4"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg></div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.report.pdf', ['type' => 'complaints']) }}" class="text-[10px] font-bold bg-red-50 text-red-600 px-2 py-1 rounded hover:bg-red-100">PDF</a>
                    <a href="{{ route('admin.report.excel', ['type' => 'complaints']) }}" class="text-[10px] font-bold bg-green-50 text-green-600 px-2 py-1 rounded hover:bg-green-100">Excel</a>
                </div>
            </div>
            <h4 class="font-bold text-gray-800">Data Pengaduan</h4>
            <p class="text-xs text-gray-500 mt-1">Arsip keluhan mahasiswa.</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-200 hover:shadow-lg transition group cursor-pointer" @click="reportSubTab = 'hunian'" :class="reportSubTab === 'hunian' ? 'ring-2 ring-ubd-red' : ''">
             <div class="flex justify-between items-start">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 mb-4"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg></div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.report.pdf', ['type' => 'rooms']) }}" class="text-[10px] font-bold bg-red-50 text-red-600 px-2 py-1 rounded hover:bg-red-100">PDF</a>
                    <a href="{{ route('admin.report.excel', ['type' => 'rooms']) }}" class="text-[10px] font-bold bg-green-50 text-green-600 px-2 py-1 rounded hover:bg-green-100">Excel</a>
                </div>
            </div>
            <h4 class="font-bold text-gray-800">Status Hunian</h4>
            <p class="text-xs text-gray-500 mt-1">Data kamar & penghuni aktif.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden min-h-[400px]">
        
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <h3 class="font-bold text-gray-800" x-text="
                reportSubTab === 'keuangan' ? 'Arsip Data Pembayaran & Tagihan' : 
                reportSubTab === 'pengaduan' ? 'Arsip Data Pengaduan Masuk' : 
                'Data Lengkap Hunian & Penghuni'
            "></h3>
            <div class="flex gap-2">
                <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Filter View:</span>
                <span class="text-xs font-bold text-ubd-red capitalize" x-text="reportSubTab"></span>
            </div>
        </div>

        <div x-show="reportSubTab === 'keuangan'" class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-500 font-bold border-b border-gray-100"><tr><th class="px-6 py-4">Periode</th><th class="px-6 py-4">Mahasiswa</th><th class="px-6 py-4">Nominal</th><th class="px-6 py-4 text-center">Status</th><th class="px-6 py-4 text-center">Tgl Bayar</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($invoices as $inv)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">{{ $inv->month }} {{ $inv->year }}</td>
                        <td class="px-6 py-4 font-bold">{{ $inv->user->name }}</td>
                        <td class="px-6 py-4 font-mono">Rp {{ number_format($inv->amount) }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($inv->status == 'paid') <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-bold">Lunas</span>
                            @elseif($inv->status == 'pending') <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-bold">Menunggu</span>
                            @else <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-bold">Belum/Tolak</span> @endif
                        </td>
                        <td class="px-6 py-4 text-center text-gray-500">{{ $inv->updated_at->format('d/m/Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div x-show="reportSubTab === 'pengaduan'" style="display: none;" class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-500 font-bold border-b border-gray-100"><tr><th class="px-6 py-4">Tgl Lapor</th><th class="px-6 py-4">Pelapor</th><th class="px-6 py-4">Subjek Masalah</th><th class="px-6 py-4 text-center">Status Akhir</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($complaints as $comp)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-500">{{ $comp->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 font-bold">{{ $comp->user->name }}</td>
                        <td class="px-6 py-4">{{ $comp->subject }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($comp->status == 'Selesai') <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-bold">Selesai</span>
                            @elseif($comp->status == 'Proses') <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold">Diproses</span>
                            @else <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded text-xs font-bold">Pending</span> @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div x-show="reportSubTab === 'hunian'" style="display: none;" class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-500 font-bold border-b border-gray-100"><tr><th class="px-6 py-4">Kamar</th><th class="px-6 py-4">Tipe</th><th class="px-6 py-4">Status</th><th class="px-6 py-4">Penghuni Saat Ini</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($rooms as $room)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-extrabold text-gray-800">{{ $room->number }}</td>
                        <td class="px-6 py-4">{{ $room->type }} / {{ $room->building }}</td>
                        <td class="px-6 py-4">@if($room->status == 'Tersedia') <span class="text-green-600 font-bold">Kosong</span> @else <span class="text-red-600 font-bold">Terisi</span> @endif</td>
                        <td class="px-6 py-4">
                            @if($room->activeBooking && $room->activeBooking->user) 
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 bg-ubd-red text-white rounded-full flex items-center justify-center text-[10px]">{{ substr($room->activeBooking->user->name, 0, 1) }}</div>
                                    <span class="font-bold">{{ $room->activeBooking->user->name }}</span>
                                </div>
                            @else <span class="text-gray-300 italic">-</span> @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

            </div>
        </main>
    </div>
</body>
</html>