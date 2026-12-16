@extends('petani.layout')

@section('title', 'Dashboard Utama')

@php
    $user = Auth::user();
    $hasIoTAccess = $user && method_exists($user, 'hasFeatureAccess')
        ? $user->hasFeatureAccess('kontrol')
        : str_contains(strtolower($user->plan ?? $user->paket ?? ''), 'iot');
@endphp

@section('content')
<div class="space-y-6">

    <!-- 1. Hero Banner -->
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0F8A3C] to-[#16A34A] text-white p-6 sm:p-8 shadow-sm">
        <svg class="hidden sm:block absolute right-6 top-1/2 -translate-y-1/2 w-44 h-44 text-white/10 pointer-events-none" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66l.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8Z"/>
        </svg>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="space-y-2 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-xs font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Lokasi Lahan: Blok A (Cabai Merah)
                </span>

                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">
                    Selamat Datang, {{ $user->name ?? 'Budi Santoso' }}! 👋
                </h1>

                <p class="text-sm text-emerald-50 leading-relaxed">
                    Pantau kelembapan tanah, atur jadwal tanam, dan kelola paket layanan pertanian cerdas Anda.
                </p>
            </div>

            <!-- Kanan: Tombol Upgrade Paket & Status Perangkat IoT -->
            <div class="flex flex-wrap items-center gap-3 self-start md:self-center shrink-0">
                @if (!$hasIoTAccess)
                    <a href="{{ Route::has('petani.paket') ? route('petani.paket') : '#' }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-bold shadow-xs transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        Upgrade Paket
                    </a>
                @endif

                <div class="bg-white/10 border border-white/20 rounded-xl px-4 py-3">
                    <p class="text-[10px] uppercase tracking-wider text-emerald-100 font-semibold">Status Perangkat IoT</p>
                    <div class="flex items-center gap-2 mt-1">
                        <span id="dash-iot-dot" class="w-2.5 h-2.5 rounded-full bg-amber-300"></span>
                        <span id="dash-iot-text" class="text-sm font-semibold">Arduino Uno (Menunggu...)</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Banner Notifikasi Paket Gratis -->
    @if (!$hasIoTAccess)
    <div class="bg-amber-50/90 border border-amber-200/80 rounded-2xl p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start sm:items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs sm:text-sm font-bold text-slate-800">Anda sedang menggunakan Paket Gratis (Trial Dasar)</p>
                <p class="text-xs text-slate-600 mt-0.5">Maksimal 2 jadwal tanam. Upgrade ke Premium Basic, Pro, atau IoT untuk membuka laporan, grafik, dan kontrol sensor.</p>
            </div>
        </div>
        <a href="{{ Route::has('petani.paket') ? route('petani.paket') : '#' }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#0b9444] hover:bg-[#097a38] text-white text-xs font-semibold transition shadow-2xs shrink-0">
            Lihat Paket Langganan
        </a>
    </div>
    @endif

    <!-- 3. Tiga Kartu Monitoring Sensor & Aktuator -->
    <div class="relative rounded-2xl overflow-hidden">
        
        <!-- 3 Kartu Sensor -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 {{ $hasIoTAccess ? '' : 'select-none pointer-events-none blur-[3px] opacity-60' }}">
            <!-- Kartu 1: Kelembapan Tanah -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 flex flex-col justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kelembapan Tanah</span>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span id="dash-moisture-val" class="text-3xl font-extrabold text-slate-900">0%</span>
                        <span id="dash-raw-val" class="text-xs text-slate-400">(Raw: 0)</span>
                    </div>
                    <div class="flex justify-between text-xs mt-2">
                        <span id="dash-moisture-status" class="font-semibold text-amber-600">Menunggu Sensor...</span>
                        <span class="text-slate-500">Target: 75% - 80%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 mt-2">
                        <div id="dash-moisture-bar" class="bg-amber-500 h-2 rounded-full transition-all duration-500" style="width: 0%"></div>
                    </div>
                </div>
                <div class="mt-5 pt-3 border-t border-slate-100 flex justify-between text-xs text-slate-400">
                    <span id="dash-last-seen">Menunggu data Arduino...</span>
                    <span class="font-bold text-emerald-600">Sensor FC-28</span>
                </div>
            </div>

            <!-- Kartu 2: Selang 1 (Air Bersih) -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 flex flex-col justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Selang 1 (Air Bersih)</span>
                    <div class="mt-2 flex items-center gap-2">
                        <span id="dash-air-dot" class="w-2.5 h-2.5 rounded-full bg-slate-400"></span>
                        <span id="dash-air-text" class="text-3xl font-extrabold text-slate-900">MATI</span>
                    </div>
                    <div class="flex items-center justify-between text-xs mt-3">
                        <span id="dash-mode-text" class="text-slate-500">Mode Otomatis Sensor: AKTIF</span>
                        <button type="button" onclick="dashSetAuto()" class="text-[11px] font-bold text-[#0b9444] hover:underline cursor-pointer">
                            Set Auto
                        </button>
                    </div>
                </div>
                <div class="mt-5 pt-3 border-t border-slate-100 flex justify-between items-center text-xs text-slate-400">
                    <span>Kanal 1 - Relay A</span>
                    <button type="button" id="dash-btn-air" onclick="dashToggleAir()" class="font-bold text-blue-600 hover:underline cursor-pointer">
                        Nyalakan Manual
                    </button>
                </div>
            </div>

            <!-- Kartu 3: Selang 2 (Pestisida Hama) -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 flex flex-col justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Selang 2 (Pestisida Hama)</span>
                    <div class="mt-2 flex items-center gap-2">
                        <span id="dash-pest-dot" class="w-2.5 h-2.5 rounded-full bg-slate-400"></span>
                        <span id="dash-pest-text" class="text-3xl font-extrabold text-slate-900">MATI</span>
                    </div>
                    <div class="flex justify-between text-xs mt-3">
                        <span class="text-slate-500">Keamanan Penggunaan</span>
                        <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-700 font-bold">KHUSUS MANUAL</span>
                    </div>
                </div>
                <div class="mt-5 pt-3 border-t border-slate-100 flex justify-between items-center text-xs text-slate-400">
                    <span>Kanal 2 - Relay B</span>
                    <button type="button" id="dash-btn-pest" onclick="dashTogglePest()" class="font-bold text-rose-600 hover:underline cursor-pointer">
                        Semprot Pestisida
                    </button>
                </div>
            </div>
        </div>

        <!-- Overlay Gelap Terkunci di Tengah -->
        @if (!$hasIoTAccess)
        <div class="absolute inset-0 bg-slate-700/75 backdrop-blur-[2px] flex flex-col items-center justify-center text-center p-6">
            <div class="w-11 h-11 rounded-full bg-amber-400 text-slate-900 flex items-center justify-center shadow-md mb-3">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                </svg>
            </div>
            <h3 class="text-base sm:text-lg font-bold text-white">Pemantauan Sensor &amp; Aktuator IoT Terkunci</h3>
            <p class="text-xs text-slate-200 max-w-md mt-1 leading-relaxed">
                @if ($user && method_exists($user, 'isTrialExpired') && $user->isTrialExpired())
                    Masa trial gratis 7 hari Anda telah berakhir. Upgrade paket langganan untuk membuka kembali seluruh fitur.
                @else
                    Fitur pembacaan sensor FC-28 secara real-time dan kendali Selang Air / Pestisida hanya tersedia pada paket <strong>Premium IoT (Rp199.000/bulan)</strong>.
                @endif
            </p>
            <a href="{{ Route::has('petani.paket') ? route('petani.paket') : '#' }}" class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0b9444] hover:bg-[#097a38] text-white text-xs font-bold shadow-sm transition">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                Upgrade ke Premium IoT
            </a>
        </div>
        @endif
    </div>

    <!-- 4. Baris Bawah 2 Kolom: Ringkasan Jadwal Pertanian & Rekomendasi Penyuluh -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Kolom Kiri: Ringkasan Jadwal Pertanian -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#0b9444]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <h2 class="text-sm font-bold text-slate-900">Ringkasan Jadwal Pertanian</h2>
                    </div>
                    <a href="{{ route('petani.jadwal') }}" class="text-xs font-bold text-[#0b9444] hover:underline">Kelola Jadwal &rarr;</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="bg-slate-50/80 border border-slate-200/80 rounded-xl p-3.5">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Komoditas &amp; Tgl Tanam</span>
                        <p class="text-xs font-extrabold text-slate-900 mt-1.5">{{ $nearestJadwal ? $nearestJadwal->komoditas . ' (' . $nearestJadwal->blok . ')' : 'Belum ada data' }}</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Tanam: {{ $nearestJadwal && $nearestJadwal->tgl_tanam ? $nearestJadwal->tgl_tanam->format('Y-m-d') : '-' }}</p>
                    </div>

                    <div class="bg-emerald-50/60 border border-emerald-300 rounded-xl p-3.5">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-[#0b9444]">Jadwal Pemupukan</span>
                        <p class="text-xs font-extrabold text-slate-900 mt-1.5">{{ $nearestJadwal && $nearestJadwal->tgl_pupuk ? $nearestJadwal->tgl_pupuk->format('Y-m-d') : '-' }}</p>
                        <p class="text-[11px] font-semibold text-[#0b9444] mt-0.5">{{ $nearestJadwal->jenis_pupuk ?? 'Belum terjadwal' }}</p>
                    </div>

                    <div class="bg-slate-50/80 border border-slate-200/80 rounded-xl p-3.5">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Estimasi Panen</span>
                        <p class="text-xs font-extrabold text-slate-900 mt-1.5">{{ $nearestJadwal && $nearestJadwal->tgl_panen ? $nearestJadwal->tgl_panen->format('Y-m-d') : '-' }}</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Panen terdekat</p>
                    </div>
                </div>
            </div>

            <div class="mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">Panen Paling Dekat: <strong class="text-slate-800">{{ $nearestJadwal ? $nearestJadwal->komoditas . ' (' . $nearestJadwal->blok . ')' : 'Belum ada tanaman aktif' }}</strong></span>
                <span class="px-2.5 py-1 rounded-md bg-emerald-50 text-[#0b9444] text-[11px] font-semibold">{{ $nearestJadwal->fase_label ?? 'Siap Tanam' }}</span>
            </div>
        </div>

        <!-- Kolom Kanan: Rekomendasi Penyuluh -->
        <div class="bg-white rounded-2xl p-6 border border-emerald-200/80 shadow-2xs flex flex-col justify-between">
            @if (!empty($latestRekomendasi))
                @php
                    $penyuluhNama = $latestRekomendasi['penyuluh_nama'] ?? 'Ir. Siti Aminah';
                    $inisialPenyuluh = collect(explode(' ', $penyuluhNama))
                        ->filter()
                        ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                        ->take(2)
                        ->implode('');
                @endphp
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-[#0b9444] text-[11px] font-bold">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                            Rekomendasi Penyuluh
                        </span>
                        <span class="text-[11px] text-slate-400">{{ $latestRekomendasi['tanggal'] ?? $latestRekomendasi['waktu'] ?? '' }}</span>
                    </div>

                    <h3 class="text-sm font-bold text-slate-900 mb-1">{{ $latestRekomendasi['kategori'] }}</h3>
                    <p class="text-[11px] font-semibold text-[#0b9444] mb-2.5">{{ $latestRekomendasi['target'] }}</p>

                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 text-xs text-slate-600 leading-relaxed whitespace-pre-line">
                        {{ $latestRekomendasi['pesan'] }}
                    </div>
                </div>

                <div class="mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs">
                    <div class="flex items-center gap-2.5">
                        <div class="w-7 h-7 rounded-full bg-slate-800 text-white font-bold text-[10px] flex items-center justify-center">
                            {{ $inisialPenyuluh ?: 'SP' }}
                        </div>
                        <span class="font-bold text-slate-800">{{ $penyuluhNama }}</span>
                    </div>
                    <a href="{{ route('petani.laporan') }}" class="text-xs font-bold text-[#0b9444] hover:underline">Riwayat Catatan</a>
                </div>
            @else
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-[#0b9444] text-[11px] font-bold">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                            Rekomendasi Penyuluh
                        </span>
                    </div>

                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 text-xs text-slate-500 leading-relaxed">
                        Belum ada catatan atau rekomendasi dari penyuluh lapangan untuk lahan Anda.
                    </div>
                </div>

                <div class="mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-end text-xs">
                    <a href="{{ route('petani.laporan') }}" class="text-xs font-bold text-[#0b9444] hover:underline">Riwayat Catatan</a>
                </div>
            @endif
        </div>

    </div>

    <!-- 5. Laporkan Masalah IoT ke Admin -->
    @include('partials.petani-iot-problem-section', ['myIotProblems' => $myIotProblems ?? collect()])

</div>
@endsection

@push('scripts')
@if ($hasIoTAccess)
<script>
    let dashAirAktif = 0;
    let dashPestAktif = 0;

    async function muatDashboardIoT() {
        try {
            const res = await fetch("{{ route('petani.iot.status') }}", {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();

            // 1. Status Koneksi Banner Atas
            const dotEl = document.getElementById('dash-iot-dot');
            const textEl = document.getElementById('dash-iot-text');
            if (dotEl && textEl) {
                dotEl.className = data.online
                    ? 'w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse'
                    : 'w-2.5 h-2.5 rounded-full bg-rose-400';
                textEl.textContent = data.online
                    ? 'Arduino Uno (Online)'
                    : 'Arduino Uno (Offline)';
            }

            // 2. Kartu Kelembapan Tanah
            document.getElementById('dash-moisture-val').textContent = data.moisture + '%';
            document.getElementById('dash-raw-val').textContent = '(Raw: ' + data.raw_value + ')';
            document.getElementById('dash-moisture-bar').style.width = data.moisture + '%';
            document.getElementById('dash-last-seen').textContent = data.last_seen;

            const statusEl = document.getElementById('dash-moisture-status');
            const barEl = document.getElementById('dash-moisture-bar');
            if (data.moisture < 50) {
                statusEl.textContent = 'Kering (Perlu Air)';
                statusEl.className = 'font-semibold text-amber-600';
                barEl.className = 'bg-amber-500 h-2 rounded-full transition-all duration-500';
            } else if (data.moisture <= 80) {
                statusEl.textContent = 'Ideal (Lembap)';
                statusEl.className = 'font-semibold text-emerald-600';
                barEl.className = 'bg-emerald-500 h-2 rounded-full transition-all duration-500';
            } else {
                statusEl.textContent = 'Basah';
                statusEl.className = 'font-semibold text-sky-600';
                barEl.className = 'bg-sky-500 h-2 rounded-full transition-all duration-500';
            }

            // 3. Kartu Selang 1 (Air Bersih)
            dashAirAktif = data.relay_air;
            document.getElementById('dash-air-text').textContent = dashAirAktif === 1 ? 'NYALA' : 'MATI';
            document.getElementById('dash-air-dot').className = dashAirAktif === 1
                ? 'w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping'
                : 'w-2.5 h-2.5 rounded-full bg-slate-400';
            document.getElementById('dash-mode-text').textContent = data.mode_auto === 1
                ? 'Mode Otomatis Sensor: AKTIF'
                : 'Mode Otomatis Sensor: MANUAL';
            document.getElementById('dash-btn-air').textContent = dashAirAktif === 1
                ? 'Matikan Manual'
                : 'Nyalakan Manual';

            // 4. Kartu Selang 2 (Pestisida)
            dashPestAktif = data.relay_pestisida;
            document.getElementById('dash-pest-text').textContent = dashPestAktif === 1 ? 'NYALA' : 'MATI';
            document.getElementById('dash-pest-dot').className = dashPestAktif === 1
                ? 'w-2.5 h-2.5 rounded-full bg-rose-500 animate-ping'
                : 'w-2.5 h-2.5 rounded-full bg-slate-400';
            document.getElementById('dash-btn-pest').textContent = dashPestAktif === 1
                ? 'Hentikan Semprot'
                : 'Semprot Pestisida';
        } catch (err) {
            console.error('Gagal memuat status IoT:', err);
        }
    }

    async function kirimPerintahDashboard(payload) {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        await fetch("{{ route('petani.iot.control') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        });
        muatDashboardIoT();
    }

    function dashToggleAir() {
        kirimPerintahDashboard({ relay_air: dashAirAktif === 1 ? 0 : 1 });
    }

    function dashTogglePest() {
        kirimPerintahDashboard({ relay_pestisida: dashPestAktif === 1 ? 0 : 1 });
    }

    function dashSetAuto() {
        kirimPerintahDashboard({ mode_auto: 1 });
    }

    muatDashboardIoT();
    setInterval(muatDashboardIoT, 3000);
</script>
@endif
@endpush