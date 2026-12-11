<!DOCTYPE html>
<html lang="id" class="overflow-y-scroll">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Petani') - Petani Cerdas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            opacity: 0;
            transition: opacity 0.18s ease-in-out;
        }
        body.ready {
            opacity: 1;
        }
        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .page-transition {
            animation: fadeSlideUp 0.22s ease-out forwards;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- Navbar Sticky -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2">
            
            <!-- Brand Logo -->
            <a href="{{ route('petani.dashboard') }}" class="flex items-center gap-2 sm:gap-3 min-w-0">
                <img src="{{ asset('images/logo-petani-cerdas.png') }}" alt="Logo Petani Cerdas" class="w-8 h-8 sm:w-10 sm:h-10 object-contain shrink-0">
                <div class="min-w-0">
                    <div class="flex items-center gap-1 tracking-tight">
                        <span class="font-bold text-slate-900 text-sm sm:text-base">PETANI</span>
                        <span class="font-bold text-emerald-600 text-sm sm:text-base">CERDAS</span>
                    </div>
                    <p class="text-[10px] sm:text-[11px] text-slate-500 -mt-0.5 truncate">Sistem Monitoring &amp; Kontrol IoT</p>
                </div>
            </a>

            <!-- Menu Navigasi Tengah (Gunakan font-semibold konsisten agar lebar tombol tidak bergeser) -->
            <nav class="hidden lg:flex items-center gap-1">
                <a href="{{ route('petani.dashboard') }}" 
                   class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('petani.dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('petani.jadwal') }}" 
                   class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('petani.jadwal') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Jadwal Tani
                </a>

                <a href="{{ route('petani.kontrol') }}" 
                   class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('petani.kontrol') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                    <span>Kontrol IoT</span>
                    @if (!Auth::user()->hasFeatureAccess('kontrol'))
                    <svg class="w-3 h-3 text-amber-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                    </svg>
                    @endif
                </a>

                <a href="{{ route('petani.laporan') }}" 
                   class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('petani.laporan') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span>Laporan</span>
                    @if (!Auth::user()->hasFeatureAccess('laporan'))
                    <svg class="w-3 h-3 text-amber-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                    </svg>
                    @endif
                </a>

                <a href="{{ Route::has('petani.paket') ? route('petani.paket') : '#' }}" 
                   class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('petani.paket') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 text-amber-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span>Paket Langganan</span>
                </a>
            </nav>

            <!-- Notifikasi, Profil & Logout Kanan -->
            <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                <button type="button" class="relative p-1.5 sm:p-2 text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition cursor-pointer" title="Notifikasi">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-emerald-500"></span>
                </button>

                <div class="flex items-center gap-2 sm:gap-2.5 pl-2 sm:pl-2.5 border-l border-slate-200">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-emerald-100 border border-emerald-300 text-emerald-800 font-bold text-[11px] sm:text-xs flex items-center justify-center shrink-0">
                        {{ strtoupper(substr(Auth::user()->name ?? 'BS', 0, 2)) }}
                    </div>
                    <div class="hidden sm:block text-left">
                        <p class="text-xs font-bold text-slate-800 leading-tight">{{ Auth::user()->name ?? 'Budi Santoso' }}</p>
                        <div class="flex items-center gap-1 mt-0.5">
                            <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-semibold">Petani Mandiri</span>
                            <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-medium">Paket: {{ Auth::user()->planLabel() }}</span>
                        </div>
                    </div>
                </div>

                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}" class="ml-0.5 sm:ml-1">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-lg text-[11px] sm:text-xs font-semibold bg-red-50 border border-red-200 text-red-600 hover:bg-red-600 hover:text-white hover:border-red-600 transition shadow-2xs cursor-pointer">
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
        <nav class="lg:hidden border-t border-slate-100 px-4 py-2 flex items-center justify-around bg-slate-50/70 text-[11px] overflow-x-auto gap-1">
            <a href="{{ route('petani.dashboard') }}" class="px-2 py-1 rounded-md whitespace-nowrap {{ request()->routeIs('petani.dashboard') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Dashboard</a>
            <a href="{{ route('petani.jadwal') }}" class="px-2 py-1 rounded-md whitespace-nowrap {{ request()->routeIs('petani.jadwal') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Jadwal Tani</a>
            <a href="{{ route('petani.kontrol') }}" class="px-2 py-1 rounded-md whitespace-nowrap {{ request()->routeIs('petani.kontrol') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Kontrol IoT</a>
            <a href="{{ route('petani.laporan') }}" class="px-2 py-1 rounded-md whitespace-nowrap {{ request()->routeIs('petani.laporan') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Laporan</a>
            <a href="{{ Route::has('petani.paket') ? route('petani.paket') : '#' }}" class="px-2 py-1 rounded-md whitespace-nowrap {{ request()->routeIs('petani.paket') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Paket</a>
        </nav>
    </header>

    <!-- Konten Utama dengan animasi transisi mulus -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 page-transition">
        @if (session('success'))
            <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="font-bold text-emerald-700 cursor-pointer">×</button>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-medium flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="font-bold text-red-700 cursor-pointer">×</button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-4 mt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-2">
            <p>&copy; {{ date('Y') }} <strong class="text-slate-700">Petani Cerdas.</strong> Sistem Informasi Pertanian Presisi berbasis IoT &amp; Berlangganan.</p>
            <div class="flex items-center gap-3">
                <a href="#" class="hover:text-emerald-600 transition">Dokumentasi API</a>
                <span>&bull;</span>
                <a href="#" class="hover:text-emerald-600 transition">Bantuan</a>
            </div>
        </div>
    </footer>

    <script>
        requestAnimationFrame(() => {
            document.body.classList.add('ready');
        });

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>