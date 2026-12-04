<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Petani Cerdas</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-petani-cerdas.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#f4f6f8] text-slate-800 antialiased flex flex-col min-h-screen">

    @php
        $halaman = request('halaman', 'pengguna');
        $adminName = Auth::user()->name ?? 'Administrator';
        $words = explode(' ', trim($adminName));
        $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : 'S'));
    @endphp

    <!-- Top Navbar (Identik dengan Penyuluh & Petani) -->
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">

            <!-- Kiri: Logo Brand -->
            <a href="?halaman=pengguna" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('images/logo-petani-cerdas.png') }}" alt="Logo Petani Cerdas" class="w-10 h-10 rounded-xl object-contain bg-white border border-slate-100 p-0.5 shadow-2xs">
                <div>
                    <div class="flex items-center gap-1 tracking-tight leading-none">
                        <span class="font-extrabold text-slate-900 text-base">PETANI</span>
                        <span class="font-extrabold text-[#0b9444] text-base">CERDAS</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-0.5">Sistem Monitoring &amp; Kontrol IoT</p>
                </div>
            </a>

            <!-- Tengah: Menu Navigasi Admin -->
            <nav class="hidden md:flex items-center gap-2">
                <a href="?halaman=pengguna"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition {{ $halaman === 'pengguna' ? 'bg-emerald-50 text-[#0b9444]' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Pengguna &amp; Langganan
                </a>

                <a href="?halaman=hardware"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition {{ $halaman === 'hardware' ? 'bg-emerald-50 text-[#0b9444]' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                    </svg>
                    Hardware IoT
                </a>

                <a href="?halaman=log"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition {{ $halaman === 'log' ? 'bg-emerald-50 text-[#0b9444]' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                    </svg>
                    Log &amp; Database
                </a>
            </nav>

            <!-- Kanan: Profil Admin & Tombol Keluar -->
            <div class="flex items-center gap-3 pl-3 border-l border-slate-200/80">
                <div class="w-9 h-9 rounded-full bg-emerald-100 text-[#0b9444] font-bold text-xs flex items-center justify-center shrink-0">
                    {{ $initials }}
                </div>

                <div class="hidden sm:block leading-tight">
                    <p class="text-xs font-bold text-slate-900">{{ $adminName }}</p>
                    <p class="text-[11px] text-slate-500">Administrator</p>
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
            <a href="?halaman=pengguna" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap {{ $halaman === 'pengguna' ? 'bg-emerald-50 text-[#0b9444]' : 'text-slate-600' }}">Pengguna &amp; Langganan</a>
            <a href="?halaman=hardware" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap {{ $halaman === 'hardware' ? 'bg-emerald-50 text-[#0b9444]' : 'text-slate-600' }}">Hardware IoT</a>
            <a href="?halaman=log" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap {{ $halaman === 'log' ? 'bg-emerald-50 text-[#0b9444]' : 'text-slate-600' }}">Log &amp; Database</a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-7 space-y-6">

        <!-- Hero Banner (Seragam dengan Penyuluh & Petani) -->
        <section class="relative overflow-hidden bg-gradient-to-r from-[#0b9444] to-[#12a150] rounded-2xl p-6 sm:p-8 text-white shadow-xs">
            <!-- Siluet Daun di Sisi Kanan -->
            <svg class="pointer-events-none absolute right-6 -bottom-4 w-44 h-44 text-white/10" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8Z"/>
            </svg>

            <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-5">
                <div class="space-y-2.5 max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-white/15 text-white border border-white/25">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Hak Akses: Administrator Sistem
                    </span>

                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Panel Kontrol Admin Sistem 🛠️
                    </h1>

                    <p class="text-sm text-emerald-50 leading-relaxed">
                        Kelola akun pengguna, verifikasi paket langganan petani, konfigurasi perangkat keras IoT, dan pemeliharaan basis data.
                    </p>
                </div>

                <!-- Kotak Status Perangkat IoT -->
                <div class="bg-white/15 backdrop-blur-xs border border-white/25 rounded-xl px-5 py-3.5 shrink-0">
                    <span class="block text-[10px] uppercase tracking-wider text-emerald-100 font-bold">Status Perangkat IoT</span>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse"></span>
                        <span class="text-sm font-bold text-white">Arduino Uno + ESP8266</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- ======================================
             HALAMAN 1: PENGGUNA & LANGGANAN
        ====================================== --}}
        @if($halaman === 'pengguna')
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Manajemen Akun Pengguna &amp; Verifikasi Langganan</h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Kelola hak akses akun Petani, Penyuluh Pertanian, serta atur paket langganan aktif petani.
                    </p>
                </div>

                <button type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#0b9444] hover:bg-[#097a38] text-white text-xs font-semibold transition shadow-2xs shrink-0 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    Tambah Akun Baru
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[680px]">
                    <thead>
                        <tr class="bg-[#f8fafc] border-b border-slate-200/70 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3.5 px-6">Nama &amp; Username</th>
                            <th class="py-3.5 px-6">Peran (Role)</th>
                            <th class="py-3.5 px-6">Paket Langganan</th>
                            <th class="py-3.5 px-6">Status Akun</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <!-- Baris Admin Utama -->
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <p class="font-bold text-slate-900">{{ $adminName }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">user: {{ Auth::user()->username ?? Auth::user()->email ?? 'admin' }}</p>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 font-semibold capitalize">
                                    {{ Auth::user()->role ?? 'admin' }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-slate-400 font-medium">Akses Internal</span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-50 text-[#0b9444] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#0b9444]"></span>
                                    Aktif
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <span class="text-slate-400 font-semibold">Utama</span>
                            </td>
                        </tr>

                        <!-- Baris Petani -->
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <p class="font-bold text-slate-900">Budi Santoso</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">user: petani</p>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-md bg-emerald-50 text-[#0b9444] font-semibold">
                                    Petani Mandiri
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <select class="border border-slate-200 rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-700 bg-white focus:outline-none focus:border-[#0b9444]">
                                    <option selected>Premium IoT</option>
                                    <option>Paket Gratis</option>
                                </select>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-50 text-[#0b9444] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#0b9444]"></span>
                                    Aktif
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button type="button" class="text-rose-600 hover:text-rose-700 font-semibold hover:underline cursor-pointer">
                                    Hapus
                                </button>
                            </td>
                        </tr>

                        <!-- Baris Penyuluh -->
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <p class="font-bold text-slate-900">Ir. Siti Aminah, M.P.</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">user: penyuluh</p>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 font-semibold">
                                    Penyuluh Pertanian
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-slate-400 font-medium">Akses Internal</span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-50 text-[#0b9444] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#0b9444]"></span>
                                    Aktif
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button type="button" class="text-rose-600 hover:text-rose-700 font-semibold hover:underline cursor-pointer">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- ======================================
             HALAMAN 2: HARDWARE IOT
        ====================================== --}}
        @elseif($halaman === 'hardware')
        <section class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-2xs">
            <div class="pb-4 mb-5 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900">Konfigurasi Perangkat &amp; Kalibrasi Sensor IoT</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Registrasi ID perangkat Arduino Uno + ESP8266 dan kalibrasi batas nilai sensor FC-28.
                </p>
            </div>

            <form action="#" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="device_id" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        ID Perangkat Mikrokontroler
                    </label>
                    <input
                        type="text"
                        id="device_id"
                        name="device_id"
                        value="IOT-MIL-001"
                        placeholder="Masukkan ID perangkat"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-[#f8fafc] focus:bg-white text-xs font-medium text-slate-800 focus:outline-none focus:border-[#0b9444]"
                    >
                </div>

                <div>
                    <label for="ip_address" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Alamat IP Lokal Modul Wi-Fi (ESP8266)
                    </label>
                    <input
                        type="text"
                        id="ip_address"
                        name="ip_address"
                        value="192.168.1.105"
                        placeholder="Contoh: 192.168.1.105"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-[#f8fafc] focus:bg-white text-xs font-medium text-slate-800 focus:outline-none focus:border-[#0b9444]"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="dry_value" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Kalibrasi Kering (%)
                        </label>
                        <input
                            type="number"
                            id="dry_value"
                            name="dry_value"
                            value="50"
                            placeholder="50"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-[#f8fafc] focus:bg-white text-xs font-medium text-slate-800 focus:outline-none focus:border-[#0b9444]"
                        >
                    </div>

                    <div>
                        <label for="ideal_value" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Kalibrasi Ideal (%)
                        </label>
                        <input
                            type="number"
                            id="ideal_value"
                            name="ideal_value"
                            value="75"
                            placeholder="75"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-[#f8fafc] focus:bg-white text-xs font-medium text-slate-800 focus:outline-none focus:border-[#0b9444]"
                        >
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3 px-4 rounded-xl bg-[#0b9444] hover:bg-[#097a38] text-white text-xs font-bold transition shadow-2xs cursor-pointer">
                        Simpan Konfigurasi Perangkat
                    </button>
                </div>
            </form>
        </section>

        {{-- ======================================
             HALAMAN 3: LOG & DATABASE
        ====================================== --}}
        @elseif($halaman === 'log')
        <section class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-2xs space-y-5">
            <div class="pb-4 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900">Pemeliharaan Basis Data &amp; Log Sistem</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Cadangkan seluruh data pendataan petani, log sensor, dan reset data simulasi sistem.
                </p>
            </div>

            <div class="bg-[#f8fafc] border border-slate-200/80 rounded-xl p-4 space-y-3 text-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                    <span class="text-slate-500 font-medium">Status Basis Data:</span>
                    <span class="font-bold text-[#0b9444]">Terhubung (LocalStorage Sync Aktif)</span>
                </div>

                <div class="border-t border-slate-200/70 pt-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                    <span class="text-slate-500 font-medium">Versi Aplikasi:</span>
                    <span class="font-bold text-slate-800">Petani Cerdas v2.2 (RPL SMKN 1 Kawali)</span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <button type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#0b9444] hover:bg-[#097a38] text-white text-xs font-semibold transition shadow-2xs cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Unduh Backup Database (.SQL)
                </button>

                <button type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/80 text-xs font-semibold transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Reset Seluruh Data Simulasi
                </button>
            </div>
        </section>

        @else
        <section class="bg-white rounded-2xl border border-slate-200/80 p-6 text-center space-y-3">
            <h2 class="text-base font-bold text-slate-900">Halaman tidak ditemukan</h2>
            <a href="?halaman=pengguna" class="inline-block text-xs font-bold text-[#0b9444] hover:underline">
                &larr; Kembali ke Pengguna &amp; Langganan
            </a>
        </section>
        @endif

    </main>

    <!-- Footer (Identik dengan Penyuluh & Petani) -->
    <footer class="bg-white border-t border-slate-200/80 py-5 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-2">
            <p>&copy; {{ date('Y') }} Petani Cerdas. Sistem Informasi Pertanian Presisi berbasis IoT.</p>
            <div class="flex items-center gap-3">
                <a href="?halaman=hardware" class="hover:text-slate-800 transition">Dokumentasi API</a>
                <span>&bull;</span>
                <a href="?halaman=log" class="hover:text-slate-800 transition">Bantuan</a>
            </div>
        </div>
    </footer>

</body>
</html>