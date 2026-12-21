<!DOCTYPE html>
<html lang="id" class="overflow-y-scroll">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administrator') - Petani Cerdas</title>
    @vite(['resources/css/app.css', 'resources/css/layout-common.css', 'resources/js/app.js', 'resources/js/layout-common.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen overflow-x-hidden">

    @php
        $adminNama = Auth::user()->name ?? 'Administrator';
        $inisial = collect(explode(' ', $adminNama))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
    @endphp

    <!-- Navbar Sticky -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2">
            
            <!-- Brand Logo -->
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 sm:gap-3 min-w-0">
                <img src="{{ asset('images/logo-petani-cerdas.png') }}" alt="Logo Petani Cerdas" class="w-8 h-8 sm:w-10 sm:h-10 object-contain shrink-0">
                <div class="min-w-0">
                    <div class="flex items-center gap-1 tracking-tight">
                        <span class="font-bold text-slate-900 text-sm sm:text-base">PETANI</span>
                        <span class="font-bold text-emerald-600 text-sm sm:text-base">CERDAS</span>
                    </div>
                    <p class="text-[10px] sm:text-[11px] text-slate-500 -mt-0.5 truncate">Sistem Monitoring &amp; Kontrol IoT</p>
                </div>
            </a>

            <!-- Menu Navigasi Tengah Admin -->
            <nav class="hidden lg:flex items-center gap-1">
                <a href="{{ route('admin.pengguna') }}" 
                   class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('admin.dashboard', 'admin.pengguna') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Pengguna & Langganan
                </a>

                <a href="{{ route('admin.hardware') }}" 
                   class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('admin.hardware') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                    </svg>
                    Hardware IoT
                </a>

                <a href="{{ route('admin.log') }}" 
                   class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('admin.log') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                    Pemeliharaan Sistem
                    @if (($pendingProblemsCount ?? 0) > 0)
                        <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2 py-0.5 text-[10px] font-bold leading-none text-red-700" aria-label="{{ $pendingProblemsCount }} pesan baru">
                            <span class="h-1.5 w-1.5 rounded-full bg-red-600" aria-hidden="true"></span>
                            {{ $pendingProblemsCount }} Baru
                        </span>
                    @endif
                </a>
            </nav>

            <!-- Notifikasi, Profil & Logout Kanan -->
            <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                @include('partials.notification-dropdown', [
                    'items' => $roleNotifications ?? [],
                    'unreadCount' => $unreadNotificationCount ?? 0,
                    'dropdownId' => 'adminNotifDropdown',
                    'readUrl' => route('admin.notifikasi.read'),
                    'readAllUrl' => route('admin.notifikasi.read-all'),
                    'footerLeftUrl' => route('admin.pengguna'),
                    'footerLeftLabel' => 'Kelola Pengguna',
                    'footerRightUrl' => route('admin.log'),
                    'footerRightLabel' => 'Pemeliharaan Sistem →',
                    'emptyText' => 'Semua aktivitas pengguna dan sistem sudah terbaca.',
                ])

                <div class="flex items-center gap-2 sm:gap-2.5 pl-2 sm:pl-2.5 border-l border-slate-200">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-emerald-100 border border-emerald-300 text-emerald-800 font-bold text-[11px] sm:text-xs flex items-center justify-center shrink-0">
                        {{ $inisial }}
                    </div>
                    <div class="hidden sm:block text-left min-w-0">
                        <p class="text-xs font-bold text-slate-800 leading-tight truncate max-w-[130px] xl:max-w-[180px]">{{ $adminNama }}</p>
                        <div class="flex items-center gap-1 mt-0.5">
                            <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-semibold">Administrator</span>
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
            <a href="{{ route('admin.pengguna') }}" class="px-2 py-1 rounded-md whitespace-nowrap {{ request()->routeIs('admin.dashboard', 'admin.pengguna') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Pengguna & Langganan</a>
            <a href="{{ route('admin.hardware') }}" class="px-2 py-1 rounded-md whitespace-nowrap {{ request()->routeIs('admin.hardware') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Hardware IoT</a>
            <a href="{{ route('admin.log') }}" class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md whitespace-nowrap {{ request()->routeIs('admin.log') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">
                Pemeliharaan Sistem
                @if (($pendingProblemsCount ?? 0) > 0)
                    <span class="inline-flex items-center rounded-full bg-red-100 px-1.5 py-0.5 text-[9px] font-bold leading-none text-red-700" aria-label="{{ $pendingProblemsCount }} pesan baru">
                        {{ $pendingProblemsCount }} Baru
                    </span>
                @endif
            </a>
        </nav>
    </header>

    <!-- Konten Utama (Hero Banner dipindah ke masing-masing halaman) -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6 page-transition">
        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="font-bold text-emerald-700 cursor-pointer">×</button>
            </div>
        @endif
        @if (session('error'))
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-medium flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="font-bold text-red-700 cursor-pointer">×</button>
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

    @stack('scripts')
</body>
</html>