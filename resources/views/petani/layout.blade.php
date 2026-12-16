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
            <nav class="hidden lg:flex items-center gap-0.5 xl:gap-1">
                <a href="{{ route('petani.dashboard') }}" 
                   class="flex items-center gap-1.5 xl:gap-2 px-2.5 xl:px-3 py-2 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors duration-150 {{ request()->routeIs('petani.dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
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
                @php
                    $notifItems = $petaniNotifications ?? [];
                    $notifUnread = (int) ($unreadNotificationCount ?? 0);
                @endphp
                <div class="relative" id="petaniNotifWrapper">
                    <button
                        type="button"
                        id="petaniNotifButton"
                        onclick="togglePetaniNotifications()"
                        aria-expanded="false"
                        aria-controls="petaniNotifDropdown"
                        class="relative p-1.5 sm:p-2 text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition cursor-pointer"
                        title="Notifikasi"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span
                            id="notifBadgeCount"
                            class="{{ $notifUnread > 0 ? 'flex' : 'hidden' }} absolute -top-0.5 -right-0.5 min-w-[16px] h-4 px-1 rounded-full bg-emerald-600 text-white text-[9px] font-bold items-center justify-center ring-2 ring-white"
                        >
                            {{ $notifUnread > 9 ? '9+' : $notifUnread }}
                        </span>
                    </button>

                    <!-- Dropdown Panel Notifikasi -->
                    <div
                        id="petaniNotifDropdown"
                        class="hidden fixed left-4 right-4 top-16 sm:absolute sm:left-auto sm:right-0 sm:top-full sm:mt-2 sm:w-96 bg-white rounded-2xl border border-slate-200 shadow-xl z-50 overflow-hidden"
                    >
                        <!-- Header Dropdown -->
                        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-2 bg-slate-50/70">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-900">Notifikasi</span>
                                <span
                                    id="notifHeaderUnread"
                                    class="{{ $notifUnread > 0 ? 'inline-flex' : 'hidden' }} px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold"
                                >
                                    {{ $notifUnread }} baru
                                </span>
                            </div>

                            <button
                                type="button"
                                id="markAllNotifBtn"
                                onclick="markAllPetaniNotificationsRead()"
                                class="{{ $notifUnread > 0 ? '' : 'hidden' }} text-[11px] font-semibold text-emerald-700 hover:text-emerald-800 hover:underline cursor-pointer"
                            >
                                Tandai semua dibaca
                            </button>
                        </div>

                        <!-- Filter Tab -->
                        <div class="px-4 py-2 border-b border-slate-100 flex items-center gap-1.5 bg-white">
                            <button
                                type="button"
                                id="notifTabAll"
                                onclick="filterPetaniNotifications('all')"
                                class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-emerald-50 text-emerald-700 transition cursor-pointer"
                            >
                                Semua ({{ count($notifItems) }})
                            </button>
                            <button
                                type="button"
                                id="notifTabUnread"
                                onclick="filterPetaniNotifications('unread')"
                                class="px-2.5 py-1 rounded-lg text-[11px] font-semibold text-slate-500 hover:bg-slate-100 transition cursor-pointer"
                            >
                                Belum Dibaca (<span id="notifTabUnreadCount">{{ $notifUnread }}</span>)
                            </button>
                        </div>

                        <!-- Daftar Notifikasi -->
                        <div id="petaniNotifList" class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                            @foreach ($notifItems as $item)
                                @php
                                    $isUnread = ! ($item['is_read'] ?? false);
                                    $type = $item['type'] ?? 'rekomendasi';
                                    $iconWrapperClass = match ($type) {
                                        'panen' => 'bg-amber-100 text-amber-700',
                                        'pupuk' => 'bg-blue-100 text-blue-700',
                                        'paket_urgent' => 'bg-red-100 text-red-700',
                                        'paket' => 'bg-amber-100 text-amber-700',
                                        default => 'bg-emerald-100 text-emerald-700',
                                    };
                                    $badgeClass = match ($type) {
                                        'panen' => 'bg-amber-50 text-amber-700 border-amber-200/80',
                                        'pupuk' => 'bg-blue-50 text-blue-700 border-blue-200/80',
                                        'paket_urgent' => 'bg-red-50 text-red-700 border-red-200/80',
                                        'paket' => 'bg-amber-50 text-amber-700 border-amber-200/80',
                                        default => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                    };
                                @endphp
                                <div
                                    class="notif-item group px-4 py-3 transition cursor-pointer {{ $isUnread ? 'bg-emerald-50/45 hover:bg-emerald-50/80' : 'bg-white hover:bg-slate-50' }}"
                                    data-notif-key="{{ $item['key'] }}"
                                    data-notif-read="{{ $isUnread ? 'false' : 'true' }}"
                                    data-notif-url="{{ $item['url'] }}"
                                    onclick="openPetaniNotification(this)"
                                >
                                    <div class="flex items-start gap-3">
                                        <div class="w-8 h-8 rounded-xl {{ $iconWrapperClass }} flex items-center justify-center shrink-0 mt-0.5">
                                            @if ($type === 'panen')
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            @elseif ($type === 'pupuk')
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            @elseif ($type === 'paket_urgent' || $type === 'paket')
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @else
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            @endif
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-2 mb-1">
                                                <span class="px-1.5 py-0.5 rounded border {{ $badgeClass }} text-[10px] font-bold">
                                                    {{ $item['badge'] ?? 'Info' }}
                                                </span>
                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    <span class="text-[10px] text-slate-400">{{ $item['time'] ?? '' }}</span>
                                                    <span class="notif-dot {{ $isUnread ? 'inline-block' : 'hidden' }} w-2 h-2 rounded-full bg-emerald-500"></span>
                                                </div>
                                            </div>

                                            <p class="notif-title text-xs {{ $isUnread ? 'font-bold text-slate-900' : 'font-semibold text-slate-700' }} leading-snug">
                                                {{ $item['title'] }}
                                            </p>
                                            <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                                {{ $item['message'] }}
                                            </p>

                                            @if ($isUnread)
                                                <div class="notif-read-action mt-1.5">
                                                    <button
                                                        type="button"
                                                        onclick="event.stopPropagation(); markSinglePetaniNotificationRead(this.closest('.notif-item'))"
                                                        class="text-[10px] font-semibold text-emerald-700 hover:underline cursor-pointer"
                                                    >
                                                        Tandai dibaca
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            <div id="notifEmptyState" class="{{ count($notifItems) > 0 ? 'hidden' : '' }} px-5 py-8 text-center">
                                <p class="text-xs font-semibold text-slate-600">Tidak ada notifikasi</p>
                                <p class="text-[11px] text-slate-400 mt-1">Semua jadwal tanam, anjuran penyuluh, dan status akun Anda sudah terbaca.</p>
                            </div>
                        </div>

                        <!-- Footer Dropdown -->
                        <div class="px-4 py-2.5 border-t border-slate-100 bg-slate-50/70 flex items-center justify-between text-[11px]">
                            <a href="{{ Auth::user()->hasFeatureAccess('jadwal') ? route('petani.jadwal') : route('petani.paket') }}" class="font-semibold text-slate-600 hover:text-emerald-700 transition">
                                Lihat Jadwal Tani
                            </a>
                            <a href="{{ Auth::user()->hasFeatureAccess('laporan') ? route('petani.laporan') : route('petani.paket') }}" class="font-semibold text-emerald-700 hover:underline transition">
                                {{ Auth::user()->hasFeatureAccess('laporan') ? 'Buka Laporan & Anjuran →' : 'Lihat Paket →' }}
                            </a>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-2.5 pl-2 sm:pl-2.5 border-l border-slate-200">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-emerald-100 border border-emerald-300 text-emerald-800 font-bold text-[11px] sm:text-xs flex items-center justify-center shrink-0">
                        {{ strtoupper(substr(Auth::user()->name ?? 'BS', 0, 2)) }}
                    </div>
                    <div class="hidden sm:block text-left min-w-0">
                        <p class="text-xs font-bold text-slate-800 leading-tight truncate max-w-[130px] xl:max-w-[180px]">{{ Auth::user()->name ?? 'Budi Santoso' }}</p>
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
        <nav class="lg:hidden border-t border-slate-100 px-3 sm:px-4 py-2 flex items-center justify-start sm:justify-center bg-slate-50/70 text-[11px] overflow-x-auto gap-1.5">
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

        let currentNotifFilter = 'all';

        function togglePetaniNotifications() {
            const dropdown = document.getElementById('petaniNotifDropdown');
            const button = document.getElementById('petaniNotifButton');
            if (!dropdown || !button) return;

            const isHidden = dropdown.classList.contains('hidden');
            dropdown.classList.toggle('hidden', !isHidden);
            button.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
        }

        function closePetaniNotifications() {
            const dropdown = document.getElementById('petaniNotifDropdown');
            const button = document.getElementById('petaniNotifButton');
            if (!dropdown || !button) return;

            dropdown.classList.add('hidden');
            button.setAttribute('aria-expanded', 'false');
        }

        function filterPetaniNotifications(filter) {
            currentNotifFilter = filter;
            const tabAll = document.getElementById('notifTabAll');
            const tabUnread = document.getElementById('notifTabUnread');

            if (tabAll && tabUnread) {
                if (filter === 'unread') {
                    tabUnread.classList.add('bg-emerald-50', 'text-emerald-700');
                    tabUnread.classList.remove('text-slate-500', 'hover:bg-slate-100');
                    tabAll.classList.remove('bg-emerald-50', 'text-emerald-700');
                    tabAll.classList.add('text-slate-500', 'hover:bg-slate-100');
                } else {
                    tabAll.classList.add('bg-emerald-50', 'text-emerald-700');
                    tabAll.classList.remove('text-slate-500', 'hover:bg-slate-100');
                    tabUnread.classList.remove('bg-emerald-50', 'text-emerald-700');
                    tabUnread.classList.add('text-slate-500', 'hover:bg-slate-100');
                }
            }

            syncNotificationEmptyAndCounts();
        }

        function applyNotificationReadUI(itemEl) {
            if (!itemEl) return;
            itemEl.dataset.notifRead = 'true';
            itemEl.classList.remove('bg-emerald-50/45', 'hover:bg-emerald-50/80');
            itemEl.classList.add('bg-white', 'hover:bg-slate-50');

            const dot = itemEl.querySelector('.notif-dot');
            if (dot) dot.classList.add('hidden');

            const title = itemEl.querySelector('.notif-title');
            if (title) {
                title.classList.remove('font-bold', 'text-slate-900');
                title.classList.add('font-semibold', 'text-slate-700');
            }

            const action = itemEl.querySelector('.notif-read-action');
            if (action) action.remove();
        }

        function syncNotificationEmptyAndCounts() {
            const items = Array.from(document.querySelectorAll('#petaniNotifList .notif-item'));
            let unreadCount = 0;
            let visibleCount = 0;

            items.forEach((item) => {
                const isUnread = item.dataset.notifRead === 'false';
                if (isUnread) unreadCount++;

                const shouldShow = currentNotifFilter === 'all' || isUnread;
                item.classList.toggle('hidden', !shouldShow);
                if (shouldShow) visibleCount++;
            });

            const badge = document.getElementById('notifBadgeCount');
            const headerUnread = document.getElementById('notifHeaderUnread');
            const markAllBtn = document.getElementById('markAllNotifBtn');
            const tabUnreadCount = document.getElementById('notifTabUnreadCount');
            const emptyState = document.getElementById('notifEmptyState');

            if (badge) {
                badge.textContent = unreadCount > 9 ? '9+' : String(unreadCount);
                badge.classList.toggle('hidden', unreadCount === 0);
                badge.classList.toggle('flex', unreadCount > 0);
            }

            if (headerUnread) {
                headerUnread.textContent = unreadCount + ' baru';
                headerUnread.classList.toggle('hidden', unreadCount === 0);
                headerUnread.classList.toggle('inline-flex', unreadCount > 0);
            }

            if (markAllBtn) {
                markAllBtn.classList.toggle('hidden', unreadCount === 0);
            }

            if (tabUnreadCount) {
                tabUnreadCount.textContent = String(unreadCount);
            }

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }
        }

        async function markSinglePetaniNotificationRead(itemEl) {
            if (!itemEl) return;
            const key = itemEl.dataset.notifKey;
            if (!key || itemEl.dataset.notifRead === 'true') return;

            applyNotificationReadUI(itemEl);
            syncNotificationEmptyAndCounts();

            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                await fetch(@json(route('petani.notifikasi.read')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({ key }),
                    keepalive: true,
                });
            } catch (e) {
                // UI already updated optimistically
            }
        }

        async function openPetaniNotification(itemEl) {
            if (!itemEl) return;
            const url = itemEl.dataset.notifUrl;
            await markSinglePetaniNotificationRead(itemEl);
            if (url) {
                window.location.href = url;
            }
        }

        async function markAllPetaniNotificationsRead() {
            document.querySelectorAll('#petaniNotifList .notif-item').forEach(applyNotificationReadUI);
            syncNotificationEmptyAndCounts();

            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                await fetch(@json(route('petani.notifikasi.read-all')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                });
            } catch (e) {
                // UI already updated optimistically
            }
        }

        document.addEventListener('click', function (event) {
            const wrapper = document.getElementById('petaniNotifWrapper');
            if (wrapper && !wrapper.contains(event.target)) {
                closePetaniNotifications();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closePetaniNotifications();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>