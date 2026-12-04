<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petani Cerdas - Sistem Pertanian Presisi Berbasis IoT</title>
    <!-- Favicon Tab Browser -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-petani-cerdas.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- Navbar -->
    <header class="bg-white/90 backdrop-blur-md border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo-petani-cerdas.png') }}" alt="Logo Petani Cerdas" class="w-10 h-10 rounded-xl object-contain bg-white border border-slate-100 shadow-xs p-0.5">
                <div>
                    <div class="flex items-center gap-1 tracking-tight">
                        <span class="font-bold text-slate-900 text-base">PETANI</span>
                        <span class="font-bold text-emerald-600 text-base">CERDAS</span>
                    </div>
                    <p class="text-[11px] text-slate-500 -mt-0.5">Sistem Monitoring & Kontrol IoT</p>
                </div>
            </a>

            <!-- Navigasi Tengah -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="#fitur" class="hover:text-emerald-600 transition">Fitur Utama</a>
                <a href="#peran" class="hover:text-emerald-600 transition">Akses Pengguna</a>
            </nav>

            <!-- Tombol Login / Dashboard Sesuai Role -->
            <div class="flex items-center gap-3">
                @auth
                    @php
                        $dashboardUrl = match(Auth::user()->role) {
                            'admin' => route('admin.dashboard'),
                            'penyuluh' => route('penyuluh.dashboard'),
                            default => route('petani.dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashboardUrl }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-emerald-600 text-white hover:bg-emerald-700 transition shadow-sm">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 text-white hover:bg-emerald-700 transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        Masuk Sistem
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 grid lg:grid-cols-12 gap-12 items-center">
            <!-- Kiri: Teks Utama -->
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Pertanian Presisi Berbasis Arduino Uno & ESP8266
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    Pantau Kelembapan Tanah & Kendalikan Lahan dari <span class="text-emerald-600">Genggaman</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                    Platform terintegrasi untuk memantau kondisi lahan secara <em>real-time</em>, mengotomatisasi penyiraman air bersih, mengatur jadwal budidaya, serta menghubungkan petani dengan penyuluh lapangan.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-sm font-semibold bg-emerald-600 text-white hover:bg-emerald-700 transition shadow-md shadow-emerald-600/20">
                        Mulai Pantau Lahan
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                    <a href="#fitur" class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl text-sm font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                        Pelajari Fitur
                    </a>
                </div>
            </div>

            <!-- Kanan: Preview Mockup Kartu Monitoring -->
            <div class="lg:col-span-5">
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 shadow-lg space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/logo-petani-cerdas.png') }}" alt="Logo" class="w-9 h-9 rounded-lg object-contain bg-white border border-slate-200 p-0.5">
                            <div>
                                <p class="text-xs font-medium text-slate-500">Status Perangkat Lapangan</p>
                                <p class="text-sm font-bold text-slate-900">Blok Lahan A - Cabai Merah</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span> Online
                        </span>
                    </div>

                    <!-- Preview Kelembapan -->
                    <div class="bg-white p-4 rounded-xl border border-slate-200">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-xs font-semibold text-slate-500">Kelembapan Tanah (FC-28)</span>
                            <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">Ideal (75% - 80%)</span>
                        </div>
                        <div class="flex items-end gap-2">
                            <span class="text-3xl font-extrabold text-slate-900">78%</span>
                            <span class="text-xs text-slate-400 mb-1">Diperbarui 5 detik lalu</span>
                        </div>
                        <div class="w-full bg-slate-100 h-2 rounded-full mt-3 overflow-hidden">
                            <div class="bg-emerald-500 h-full rounded-full" style="width: 78%"></div>
                        </div>
                    </div>

                    <!-- Preview 2 Jalur Relay -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                            <p class="text-xs text-slate-500">Selang 1 (Air Bersih)</p>
                            <p class="text-sm font-bold text-emerald-600 mt-1">Mode Otomatis</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Relay A: Standby</p>
                        </div>
                        <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                            <p class="text-xs text-slate-500">Selang 2 (Pestisida)</p>
                            <p class="text-sm font-bold text-amber-600 mt-1">Khusus Manual</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Pengaman Aktif</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Fitur Utama -->
    <section id="fitur" class="py-16 lg:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Empat Modul Utama Terintegrasi</h2>
            <p class="text-sm sm:text-base text-slate-600 mt-2">Dirancang khusus untuk mempermudah pencatatan budidaya dan kendali perangkat keras di lahan pertanian.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Modul 1 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-2xs hover:border-emerald-300 transition">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-slate-900 text-base mb-2">Monitoring Real-Time</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Pantau persentase kelembapan tanah langsung dari sensor FC-28 dengan indikator status Kering, Ideal, atau Basah.</p>
            </div>

            <!-- Modul 2 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-2xs hover:border-emerald-300 transition">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                </div>
                <h3 class="font-bold text-slate-900 text-base mb-2">Kontrol IoT 2 Jalur</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Penyiraman air bersih otomatis maupun manual, serta penyemprotan pestisida manual yang dilengkapi konfirmasi keamanan.</p>
            </div>

            <!-- Modul 3 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-2xs hover:border-emerald-300 transition">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-slate-900 text-base mb-2">Jadwal Tani Digital</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Catat blok lahan, komoditas tanaman, fase pertumbuhan, jadwal pemupukan susulan, hingga estimasi masa panen.</p>
            </div>

            <!-- Modul 4 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-2xs hover:border-emerald-300 transition">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-slate-900 text-base mb-2">Laporan & Penyuluh</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Riwayat penyiraman otomatis tersimpan rapi beserta kolom rekomendasi dan catatan langsung dari Penyuluh Pertanian.</p>
            </div>
        </div>
    </section>

    <!-- Section Hak Akses Pengguna -->
    <section id="peran" class="bg-white border-t border-slate-200 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900">Satu Sistem untuk Tiga Peran</h2>
                    <p class="text-sm text-slate-600 mt-1">Pengalihan dashboard otomatis menyesuaikan hak akses akun Anda setelah login.</p>
                </div>
                <a href="{{ route('login') }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700">
                    Masuk ke akun Anda &rarr;
                </a>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200">
                    <span class="inline-block px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-100 text-emerald-800 mb-3">Petani</span>
                    <h3 class="font-bold text-slate-900 mb-1.5">Pemantauan & Kendali Lahan</h3>
                    <p class="text-sm text-slate-600">Melihat kelembapan lahan, mengoperasikan penyiraman air atau pestisida, mencatat jadwal tanam, dan membaca arahan penyuluh.</p>
                </div>

                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200">
                    <span class="inline-block px-2.5 py-1 rounded-md text-xs font-bold bg-blue-100 text-blue-800 mb-3">Penyuluh Pertanian</span>
                    <h3 class="font-bold text-slate-900 mb-1.5">Pendampingan & Evaluasi</h3>
                    <p class="text-sm text-slate-600">Memantau perkembangan lahan binaan serta memberikan catatan teknis terkait penanganan hama dan dosis pemupukan.</p>
                </div>

                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200">
                    <span class="inline-block px-2.5 py-1 rounded-md text-xs font-bold bg-slate-200 text-slate-800 mb-3">Administrator</span>
                    <h3 class="font-bold text-slate-900 mb-1.5">Manajemen Sistem & IoT</h3>
                    <p class="text-sm text-slate-600">Mengelola akun Petani dan Penyuluh, mengatur ID perangkat keras, serta kalibrasi ambang batas sensor kelembapan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-2">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/logo-petani-cerdas.png') }}" alt="Logo Petani Cerdas" class="w-5 h-5 object-contain">
                <p>&copy; {{ date('Y') }} Petani Cerdas. Sistem Informasi Pertanian Presisi berbasis IoT.</p>
            </div>
            <div class="flex gap-4">
                <span>Arduino Uno + ESP8266</span>
                <span>&bull;</span>
                <span>Sensor FC-28</span>
            </div>
        </div>
    </footer>

</body>
</html>