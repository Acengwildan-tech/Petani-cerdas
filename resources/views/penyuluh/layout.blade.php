<!DOCTYPE html>
<html lang="id" class="overflow-y-scroll">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Penyuluh Pertanian') - Petani Cerdas</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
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
            }
            to {
                opacity: 1;
            }
        }
        .page-transition {
            animation: fadeSlideUp 0.22s ease-out forwards;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen overflow-x-hidden">

    @php
        $penyuluhNama = auth()->user()->name ?? 'Ir. Siti Aminah';
        $inisial = collect(explode(' ', $penyuluhNama))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
    @endphp

    <!-- Navbar Sticky -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2">
            
            <!-- Brand Logo (Identik dengan Petani) -->
            <a href="{{ route('penyuluh.dashboard') }}" class="flex items-center gap-2 sm:gap-3 min-w-0">
                <img src="{{ asset('images/logo-petani-cerdas.png') }}" alt="Logo Petani Cerdas" class="w-8 h-8 sm:w-10 sm:h-10 object-contain shrink-0">
                <div class="min-w-0">
                    <div class="flex items-center gap-1 tracking-tight">
                        <span class="font-bold text-slate-900 text-sm sm:text-base">PETANI</span>
                        <span class="font-bold text-emerald-600 text-sm sm:text-base">CERDAS</span>
                    </div>
                    <p class="text-[10px] sm:text-[11px] text-slate-500 -mt-0.5 truncate">Sistem Monitoring &amp; Kontrol IoT</p>
                </div>
            </a>

            <!-- Menu Navigasi Tengah (Ukuran & font disamakan dengan Petani) -->
            <nav class="hidden lg:flex items-center gap-1">
                <a href="{{ route('penyuluh.dashboard') }}" 
                   class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('penyuluh.dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('penyuluh.binaan') }}" 
                   class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('penyuluh.binaan') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Petani Binaan
                </a>

                <a href="{{ route('penyuluh.riwayat_anjuran') }}" 
                   class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('penyuluh.riwayat_anjuran') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Riwayat Anjuran
                </a>
            </nav>

            <!-- Notifikasi, Profil & Button Logout Kanan -->
            <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                @include('partials.notification-dropdown', [
                    'items' => $roleNotifications ?? [],
                    'unreadCount' => $unreadNotificationCount ?? 0,
                    'dropdownId' => 'penyuluhNotifDropdown',
                    'readUrl' => route('penyuluh.notifikasi.read'),
                    'readAllUrl' => route('penyuluh.notifikasi.read-all'),
                    'footerLeftUrl' => route('penyuluh.binaan'),
                    'footerLeftLabel' => 'Lihat Petani Binaan',
                    'footerRightUrl' => route('penyuluh.riwayat_anjuran'),
                    'footerRightLabel' => 'Riwayat Anjuran →',
                    'emptyText' => 'Semua pembaruan lahan binaan dan anjuran sudah terbaca.',
                ])

                <div class="flex items-center gap-2 sm:gap-2.5 pl-2 sm:pl-2.5 border-l border-slate-200">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-emerald-100 border border-emerald-300 text-emerald-800 font-bold text-[11px] sm:text-xs flex items-center justify-center shrink-0">
                        {{ $inisial }}
                    </div>
                    <div class="hidden sm:block text-left min-w-0">
                        <p class="text-xs font-bold text-slate-800 leading-tight truncate max-w-[130px] xl:max-w-[180px]">{{ $penyuluhNama }}</p>
                        <div class="flex items-center gap-1 mt-0.5">
                            <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-semibold">Penyuluh Pertanian</span>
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
        <nav class="lg:hidden border-t border-slate-100 px-3 sm:px-4 py-2 flex items-center justify-start sm:justify-center bg-slate-50/70 text-[11px] overflow-x-auto gap-1.5">
            <a href="{{ route('penyuluh.dashboard') }}" class="px-2 py-1 rounded-md whitespace-nowrap {{ request()->routeIs('penyuluh.dashboard') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Dashboard</a>
            <a href="{{ route('penyuluh.binaan') }}" class="px-2 py-1 rounded-md whitespace-nowrap {{ request()->routeIs('penyuluh.binaan') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Petani Binaan</a>
            <a href="{{ route('penyuluh.riwayat_anjuran') }}" class="px-2 py-1 rounded-md whitespace-nowrap {{ request()->routeIs('penyuluh.riwayat_anjuran') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Riwayat Anjuran</a>
        </nav>
    </header>

    <!-- Konten Utama dengan animasi transisi mulus -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6 page-transition">
        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="font-bold text-emerald-700 cursor-pointer">×</button>
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-medium flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="font-bold text-red-700 cursor-pointer">×</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-medium flex items-start justify-between gap-3">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" onclick="this.parentElement.remove()" class="font-bold text-red-700 cursor-pointer">×</button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer (Identik dengan Petani) -->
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