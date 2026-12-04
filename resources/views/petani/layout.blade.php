<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Petani Cerdas</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-petani-cerdas.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#f4f6f8] text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- Top Navbar (Identik dengan Penyuluh) -->
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            
            <!-- Kiri: Logo Brand -->
            <a href="{{ route('petani.dashboard') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('images/logo-petani-cerdas.png') }}" alt="Logo Petani Cerdas" class="w-10 h-10 rounded-xl object-contain bg-white border border-slate-100 p-0.5 shadow-2xs">
                <div>
                    <div class="flex items-center gap-1 tracking-tight leading-none">
                        <span class="font-extrabold text-slate-900 text-base">PETANI</span>
                        <span class="font-extrabold text-[#0b9444] text-base">CERDAS</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-0.5">Sistem Monitoring &amp; Kontrol IoT</p>
                </div>
            </a>

            <!-- Tengah: Menu Navigasi -->
            <nav class="hidden md:flex items-center gap-2">
                <a href="{{ route('petani.dashboard') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('petani.dashboard') ? 'bg-emerald-50 text-[#0b9444]' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('petani.jadwal') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('petani.jadwal') ? 'bg-emerald-50 text-[#0b9444]' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Jadwal Tani
                </a>

                <a href="{{ route('petani.kontrol') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('petani.kontrol') ? 'bg-emerald-50 text-[#0b9444]' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                    Kontrol IoT
                </a>

                <a href="{{ route('petani.laporan') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('petani.laporan') ? 'bg-emerald-50 text-[#0b9444]' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Laporan &amp; Anjuran
                </a>
            </nav>

            <!-- Kanan: Profil User & Tombol Keluar -->
            <div class="flex items-center gap-3 pl-3 border-l border-slate-200/80">
                @php
                    $userName = Auth::user()->name ?? 'Pak Budi';
                    $words = explode(' ', trim($userName));
                    $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                @endphp

                <div class="w-9 h-9 rounded-full bg-emerald-100 text-[#0b9444] font-bold text-xs flex items-center justify-center shrink-0">
                    {{ $initials }}
                </div>

                <div class="hidden sm:block leading-tight">
                    <p class="text-xs font-bold text-slate-900">{{ $userName }}</p>
                    <p class="text-[11px] text-slate-500">Petani Lahan</p>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="ml-1">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-rose-50 text-rose-600 border border-rose-200/70 hover:bg-rose-100 transition cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- Navigasi Mobile -->
        <div class="md:hidden border-t border-slate-100 px-4 py-2 flex items-center gap-2 overflow-x-auto bg-white">
            <a href="{{ route('petani.dashboard') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap {{ request()->routeIs('petani.dashboard') ? 'bg-emerald-50 text-[#0b9444]' : 'text-slate-600' }}">Dashboard</a>
            <a href="{{ route('petani.jadwal') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap {{ request()->routeIs('petani.jadwal') ? 'bg-emerald-50 text-[#0b9444]' : 'text-slate-600' }}">Jadwal Tani</a>
            <a href="{{ route('petani.kontrol') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap {{ request()->routeIs('petani.kontrol') ? 'bg-emerald-50 text-[#0b9444]' : 'text-slate-600' }}">Kontrol IoT</a>
            <a href="{{ route('petani.laporan') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap {{ request()->routeIs('petani.laporan') ? 'bg-emerald-50 text-[#0b9444]' : 'text-slate-600' }}">Laporan</a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-7">
        @yield('content')
    </main>

    <!-- Footer (Identik dengan Penyuluh) -->
    <footer class="bg-white border-t border-slate-200/80 py-5 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-2">
            <p>&copy; {{ date('Y') }} Petani Cerdas. Sistem Informasi Pertanian Presisi berbasis IoT.</p>
            <div class="flex items-center gap-3">
                <a href="{{ route('petani.kontrol') }}" class="hover:text-slate-800 transition">Panel IoT</a>
                <span>&bull;</span>
                <a href="{{ route('petani.laporan') }}" class="hover:text-slate-800 transition">Bantuan &amp; Anjuran</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>