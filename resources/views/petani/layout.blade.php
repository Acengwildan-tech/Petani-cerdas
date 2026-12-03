<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Petani') - Petani Cerdas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- Navbar Sticky (Konsisten dengan Penyuluh) -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            
            <!-- Brand Logo -->
            <a href="{{ route('petani.dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center text-white shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 21c.5-4.5 2.5-8 7-10M9 18c6.218 0 10.5-3.288 11-12V4h-4.014c-9 0-11.986 4-12 9 0 1 0 3 2 5h3z"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-1 tracking-tight">
                        <span class="font-bold text-slate-900 text-base">PETANI</span>
                        <span class="font-bold text-emerald-600 text-base">CERDAS</span>
                    </div>
                    <p class="text-[11px] text-slate-500 -mt-0.5">Sistem Monitoring & Kontrol IoT</p>
                </div>
            </a>

            <!-- Menu Navigasi Tengah -->
            <nav class="hidden md:flex items-center gap-2">
                <a href="{{ route('petani.dashboard') }}" 
                   class="flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm transition {{ request()->routeIs('petani.dashboard') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('petani.jadwal') }}" 
                   class="flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm transition {{ request()->routeIs('petani.jadwal') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Jadwal Tani
                </a>

                <a href="{{ route('petani.kontrol') }}" 
                   class="flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm transition {{ request()->routeIs('petani.kontrol') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                    Kontrol IoT
                </a>

                <a href="{{ route('petani.laporan') }}" 
                   class="flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm transition {{ request()->routeIs('petani.laporan') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Laporan
                </a>
            </nav>

            <!-- Profil & Logout Kanan (Tombol Keluar identik dengan Penyuluh) -->
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2.5 pl-3 border-l border-slate-200">
                    <div class="w-9 h-9 rounded-full bg-emerald-100 border border-emerald-300 text-emerald-800 font-bold text-xs flex items-center justify-center">
                        {{ strtoupper(substr(Auth::user()->name ?? 'PT', 0, 2)) }}
                    </div>
                    <div class="hidden sm:block text-left">
                        <p class="text-sm font-semibold text-slate-800 leading-tight">{{ Auth::user()->name ?? 'Budi Santoso' }}</p>
                        <p class="text-[11px] text-slate-500">Petani Mandiri</p>
                    </div>
                </div>

                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}" class="ml-1">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-50 border border-red-200 text-red-600 hover:bg-red-600 hover:text-white hover:border-red-600 transition shadow-xs cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Keluar
                        </button>
                    </form>
                @endif
            </div>

        </div>

        <!-- Menu Navigasi Mobile -->
        <nav class="md:hidden border-t border-slate-100 px-4 py-2 flex items-center justify-around bg-slate-50/70 text-xs">
            <a href="{{ route('petani.dashboard') }}" class="px-2.5 py-1.5 rounded-md {{ request()->routeIs('petani.dashboard') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Dashboard</a>
            <a href="{{ route('petani.jadwal') }}" class="px-2.5 py-1.5 rounded-md {{ request()->routeIs('petani.jadwal') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Jadwal Tani</a>
            <a href="{{ route('petani.kontrol') }}" class="px-2.5 py-1.5 rounded-md {{ request()->routeIs('petani.kontrol') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Kontrol IoT</a>
            <a href="{{ route('petani.laporan') }}" class="px-2.5 py-1.5 rounded-md {{ request()->routeIs('petani.laporan') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Laporan</a>
        </nav>
    </header>

    <!-- Konten Utama -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-4 mt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-2">
            <p>&copy; {{ date('Y') }} Petani Cerdas. Sistem Informasi Pertanian Presisi berbasis IoT.</p>
            <div class="flex gap-4">
                <span>Arduino Uno + ESP8266</span>
                <span>&bull;</span>
                <span>Sensor FC-28</span>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>