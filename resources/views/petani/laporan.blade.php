@extends('petani.layout')

@section('title', 'Laporan & Catatan Penyuluh')

@section('content')
@php
    $userPlan = strtolower(trim((string) (Auth::user()->plan ?? 'free')));
    // Fitur Laporan Log Aktivitas & Panen terbuka untuk paket berbayar (Basic, Pro, IoT)
    $hasLaporanAccess = in_array($userPlan, ['basic', 'premium_basic', 'pro', 'premium_pro', 'iot', 'premium_iot', 'premium iot'], true);
@endphp

<div class="space-y-6">

    <!-- 1. Hero Banner (Card Hijau Sama Persis dengan Dashboard & Kontrol IoT) -->
    <div class="relative overflow-hidden bg-gradient-to-r from-[#0b9444] to-[#12a150] rounded-2xl p-6 sm:p-8 text-white shadow-xs">
        <!-- Siluet Daun di Sisi Kanan -->
        <svg class="pointer-events-none absolute right-6 -bottom-4 w-44 h-44 text-white/10" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8Z"/>
        </svg>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-5">
            <div class="space-y-2.5 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-white/15 text-white border border-white/25">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Lokasi Lahan: Blok A (Cabai Merah)
                </span>

                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Laporan Aktivitas &amp; Catatan Penyuluh 📋
                </h1>

                <p class="text-sm text-emerald-50 leading-relaxed">
                    Rekapitulasi riwayat penyiraman air, penyemprotan pestisida, serta rekomendasi resmi pemupukan dan penanganan hama dari penyuluh lapangan.
                </p>
            </div>

            <!-- Kanan: Tombol Upgrade (jika Gratis) & Status Monitoring -->
            <div class="flex flex-wrap items-center gap-3 self-start lg:self-center shrink-0">
                @if (! $hasLaporanAccess)
                    <a href="{{ Route::has('petani.paket') ? route('petani.paket') : '#' }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-bold shadow-xs transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        Buka Laporan Lengkap
                    </a>
                @endif

                <div class="bg-white/15 backdrop-blur-xs border border-white/25 rounded-xl px-4 py-2.5">
                    <span class="block text-[10px] uppercase tracking-wider text-emerald-100 font-bold">Status Perangkat IoT</span>
                    <div class="flex items-center gap-2 mt-0.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                        <span class="text-xs font-bold text-white">ESP8622</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Kolom Rekomendasi Penyuluh Pertanian (Tetap Terbuka untuk Semua Paket) -->
    @php
        $daftarCatatan = $rekomendasiList ?? [];
        $anjuranBelumDiterapkan = collect($daftarCatatan)->where('sudah_diterapkan', false)->count();
    @endphp
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <div>
                <h2 class="text-base font-bold text-slate-900">Catatan &amp; Rekomendasi Penyuluh</h2>
                <p class="text-xs text-slate-500 mt-0.5">Anjuran dosis pupuk, evaluasi kondisi tanaman, serta instruksi penanganan hama dari penyuluh lapangan.</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-[#0b9444] text-[11px] font-bold self-start sm:self-auto shrink-0">
                {{ $anjuranBelumDiterapkan > 0 ? $anjuranBelumDiterapkan . ' Anjuran Aktif' : count($daftarCatatan) . ' Catatan Tersimpan' }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="daftarRekomendasi">
            @forelse ($daftarCatatan as $rek)
                @php
                    $isHama = str_contains(strtolower($rek['kategori'] ?? ''), 'hama');
                    $cardClass = $isHama
                        ? 'border-amber-200/90 bg-amber-50/40'
                        : 'border-emerald-200/90 bg-emerald-50/40';
                    $badgeClass = $isHama
                        ? 'bg-amber-100 text-amber-800'
                        : 'bg-emerald-100 text-emerald-800';
                    $footerBorder = $isHama
                        ? 'border-amber-200/60'
                        : 'border-emerald-200/60';
                    $penyuluhNama = $rek['penyuluh_nama'] ?? 'Ir. Siti Aminah';
                    $inisialPenyuluh = collect(explode(' ', $penyuluhNama))
                        ->filter()
                        ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                        ->take(2)
                        ->implode('');
                    $sudahDiterapkan = (bool) ($rek['sudah_diterapkan'] ?? false);
                @endphp
                <div class="border {{ $cardClass }} rounded-xl p-4 flex flex-col justify-between gap-3">
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="px-2 py-0.5 rounded {{ $badgeClass }} text-[10px] font-bold uppercase tracking-wide">
                                {{ $rek['kategori'] }}
                            </span>
                            <span class="text-[11px] text-slate-400 shrink-0">{{ $rek['tanggal'] ?? $rek['waktu'] }}</span>
                        </div>
                        <h3 class="text-xs font-bold text-slate-900">{{ $rek['target'] }}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">
                            {{ $rek['pesan'] }}
                        </p>
                    </div>

                    <div class="pt-2.5 border-t {{ $footerBorder }} flex items-center justify-between text-[11px]">
                        <div class="flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-full bg-slate-800 text-white font-bold text-[9px] flex items-center justify-center">{{ $inisialPenyuluh }}</span>
                            <span class="font-semibold text-slate-700">{{ $penyuluhNama }}</span>
                        </div>
                        @if ($sudahDiterapkan)
                            <span class="inline-flex items-center gap-1 font-bold text-[#0b9444]">
                                &#10003; Sudah Diterapkan
                            </span>
                        @else
                            <form method="POST" action="{{ route('petani.rekomendasi.terapkan', $rek['id']) }}">
                                @csrf
                                <button type="submit" class="font-bold text-[#0b9444] hover:underline cursor-pointer">
                                    Tandai Sudah Diterapkan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-8 text-xs text-slate-400">
                    Belum ada catatan atau rekomendasi dari penyuluh lapangan untuk lahan Anda.
                </div>
            @endforelse
        </div>
    </div>

    <!-- 3. Tabel Riwayat Aktivitas & Panen (Terkunci jika Paket Gratis, Terbuka jika Berbayar) -->
    <div id="log-aktivitas-section" class="relative bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs {{ ! $hasLaporanAccess ? 'overflow-hidden' : '' }}">

        <!-- Overlay Kunci Jika Paket Masih Gratis -->
        @if (! $hasLaporanAccess)
            <div class="absolute inset-0 z-20 bg-slate-900/65 backdrop-blur-[2px] flex flex-col items-center justify-center text-center p-6 no-print">
                <div class="bg-white/95 border border-slate-200 rounded-2xl max-w-md w-full p-6 sm:p-7 shadow-2xl">
                    <div class="w-12 h-12 rounded-full bg-amber-400 text-slate-900 flex items-center justify-center shadow-md mx-auto mb-3.5">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold mb-2">
                        Fitur Paket Berbayar (Basic / Pro / IoT)
                    </span>
                    <h3 class="text-lg font-extrabold text-slate-900">
                        Log Aktivitas &amp; Laporan Panen Terkunci
                    </h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Rekapitulasi riwayat penyiraman air, penyemprotan pestisida, statistik hasil panen lahan, serta fitur <strong>Cetak / Simpan PDF</strong> hanya tersedia pada paket berlangganan.
                    </p>
                    <div class="mt-5 flex flex-col sm:flex-row items-center justify-center gap-2.5">
                        <a href="{{ Route::has('petani.paket') ? route('petani.paket') : '#' }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#0b9444] hover:bg-[#097a38] text-white text-xs font-bold shadow-sm transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            Upgrade Paket Sekarang
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Konten Log Aktivitas & Panen (Blur jika Free, normal jika sudah berlangganan) -->
        <div class="{{ ! $hasLaporanAccess ? 'select-none pointer-events-none blur-[3px] opacity-60' : '' }}">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Log Aktivitas</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Catatan otomatis eksekusi aktuator Relay Kanal 1 (Air Bersih), Kanal 2 (Pestisida Hama), serta riwayat panen lahan.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto no-print">
                    <select id="filterSaluran" onchange="filterLog()" {{ ! $hasLaporanAccess ? 'disabled' : '' }} class="px-3 py-2 border border-slate-200 rounded-lg text-xs text-slate-700 focus:outline-none focus:border-emerald-500 bg-white">
                        <option value="">Semua Saluran</option>
                        <option value="Selang 1">Selang 1 (Air Bersih)</option>
                        <option value="Selang 2">Selang 2 (Pestisida Hama)</option>
                    </select>
                    <button type="button" onclick="window.print()" {{ ! $hasLaporanAccess ? 'disabled' : '' }} class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-2xs transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 002 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 002 2v4h10z"/>
                        </svg>
                        Cetak / Simpan PDF
                    </button>
                </div>
            </div>

            <!-- Ringkasan Statistik Log Aktivitas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 mb-5">
                <div class="rounded-xl border border-sky-200/80 bg-sky-50/50 p-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-sky-700">Total Penyiraman Air</span>
                    <p id="stat-penyiraman" class="text-xl font-extrabold text-slate-900 mt-1">3 Kali</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Eksekusi Selang 1 (Air Bersih)</p>
                </div>
                <div class="rounded-xl border border-amber-200/80 bg-amber-50/50 p-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Penyemprotan Pestisida</span>
                    <p id="stat-pestisida" class="text-xl font-extrabold text-slate-900 mt-1">1 Kali</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Eksekusi Selang 2 (Manual)</p>
                </div>
                <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/50 p-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Rata-rata Kelembapan Tanah</span>
                    <p id="stat-kelembapan" class="text-xl font-extrabold text-emerald-700 mt-1">66%</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Rata-rata dari log aktivitas</p>
                </div>
                <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/70 p-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">Total Hasil Panen</span>
                    <p id="stat-panen" class="text-xl font-extrabold text-emerald-800 mt-1">{{ $panenList->sum('hasil_kg') }} kg</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Akumulasi seluruh blok lahan</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="py-3 px-3">Waktu Eksekusi</th>
                            <th class="py-3 px-3">Blok Lahan</th>
                            <th class="py-3 px-3">Saluran Aktuator</th>
                            <th class="py-3 px-3">Mode Pemicu</th>
                            <th class="py-3 px-3">Kelembapan Awal &rarr; Akhir</th>
                            <th class="py-3 px-3">Durasi</th>
                        </tr>
                    </thead>
                    <tbody id="tabelLogBody" class="divide-y divide-slate-100 text-xs">
                        <tr data-saluran="Selang 1" class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-3 font-medium text-slate-800">22 Mar 2026, 07:15 WIB</td>
                            <td class="py-3.5 px-3 text-slate-600">Blok A (Cabai Merah)</td>
                            <td class="py-3.5 px-3">
                                <span class="px-2.5 py-1 rounded-md bg-sky-50 text-sky-700 font-semibold">Selang 1 &ndash; Air Bersih</span>
                            </td>
                            <td class="py-3.5 px-3">
                                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 font-semibold">Otomatis Sensor</span>
                            </td>
                            <td class="py-3.5 px-3 font-semibold text-slate-700">48% &rarr; 76%</td>
                            <td class="py-3.5 px-3 text-slate-600">8 Menit</td>
                        </tr>
                        <tr data-saluran="Selang 2" class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-3 font-medium text-slate-800">20 Mar 2026, 07:40 WIB</td>
                            <td class="py-3.5 px-3 text-slate-600">Blok A (Cabai Merah)</td>
                            <td class="py-3.5 px-3">
                                <span class="px-2.5 py-1 rounded-md bg-amber-50 text-amber-700 font-semibold">Selang 2 &ndash; Pestisida Hama</span>
                            </td>
                            <td class="py-3.5 px-3">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold">Manual (Konfirmasi)</span>
                            </td>
                            <td class="py-3.5 px-3 font-semibold text-slate-700">74% &rarr; 75%</td>
                            <td class="py-3.5 px-3 text-slate-600">3 Menit</td>
                        </tr>
                        <tr data-saluran="Selang 1" class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-3 font-medium text-slate-800">19 Mar 2026, 16:30 WIB</td>
                            <td class="py-3.5 px-3 text-slate-600">Blok A (Cabai Merah)</td>
                            <td class="py-3.5 px-3">
                                <span class="px-2.5 py-1 rounded-md bg-sky-50 text-sky-700 font-semibold">Selang 1 &ndash; Air Bersih</span>
                            </td>
                            <td class="py-3.5 px-3">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold">Manual Override</span>
                            </td>
                            <td class="py-3.5 px-3 font-semibold text-slate-700">52% &rarr; 78%</td>
                            <td class="py-3.5 px-3 text-slate-600">6 Menit</td>
                        </tr>
                        <tr data-saluran="Selang 1" class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-3 font-medium text-slate-800">18 Mar 2026, 08:05 WIB</td>
                            <td class="py-3.5 px-3 text-slate-600">Blok B (Tomat)</td>
                            <td class="py-3.5 px-3">
                                <span class="px-2.5 py-1 rounded-md bg-sky-50 text-sky-700 font-semibold">Selang 1 &ndash; Air Bersih</span>
                            </td>
                            <td class="py-3.5 px-3">
                                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 font-semibold">Otomatis Sensor</span>
                            </td>
                            <td class="py-3.5 px-3 font-semibold text-slate-700">49% &rarr; 75%</td>
                            <td class="py-3.5 px-3 text-slate-600">7 Menit</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Riwayat Panen (Masuk ke Log Aktivitas & ikut tercetak) -->
            <div class="mt-6 pt-6 border-t border-slate-100">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Riwayat Panen Lahan</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Rekapitulasi hasil panen komoditas dari blok lahan yang telah selesai masa budidaya.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-[#0b9444] text-[11px] font-bold self-start sm:self-auto shrink-0">
                        {{ $panenList->count() }} Periode Panen
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                <th class="py-3 px-3">Tanggal Panen</th>
                                <th class="py-3 px-3">Blok Lahan</th>
                                <th class="py-3 px-3">Komoditas</th>
                                <th class="py-3 px-3">Total Hasil</th>
                                <th class="py-3 px-3">Kualitas</th>
                                <th class="py-3 px-3">Catatan</th>
                            </tr>
                        </thead>
                        <tbody id="tabelPanenBody" class="divide-y divide-slate-100 text-xs">
                            @forelse ($panenList as $panen)
                                <tr class="hover:bg-slate-50/80 transition" data-hasil="{{ $panen->hasil_kg }}">
                                    <td class="py-3.5 px-3 font-medium text-slate-800">{{ \Carbon\Carbon::parse($panen->tgl_panen)->translatedFormat('d M Y') }}</td>
                                    <td class="py-3.5 px-3 text-slate-600">{{ $panen->blok }}</td>
                                    <td class="py-3.5 px-3 font-semibold text-slate-800">{{ $panen->komoditas }}</td>
                                    <td class="py-3.5 px-3 font-bold text-emerald-700">{{ number_format($panen->hasil_kg, 2, ',', '.') }} kg</td>
                                    <td class="py-3.5 px-3">
                                        @if($panen->kualitas)
                                            <span class="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 font-semibold">{{ $panen->kualitas }}</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-md bg-slate-50 text-slate-500 font-semibold">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-3 text-slate-600">{{ $panen->catatan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-xs text-slate-400">
                                        Belum ada riwayat panen yang dicatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
@if ($hasLaporanAccess)
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #log-aktivitas-section,
        #log-aktivitas-section * {
            visibility: visible;
        }
        #log-aktivitas-section {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
        }
        .no-print {
            display: none !important;
        }
    }
</style>
@endif
<script>
    const hasLaporanAccess = @json($hasLaporanAccess);

    function hitungRingkasanLog() {
        const baris = document.querySelectorAll('#tabelLogBody tr:not(.hidden)');
        let jumlahPenyiraman = 0;
        let jumlahPestisida = 0;
        let totalKelembapan = 0;
        let jumlahSampel = 0;

        baris.forEach(tr => {
            if (tr.dataset.saluran === 'Selang 1') jumlahPenyiraman++;
            if (tr.dataset.saluran === 'Selang 2') jumlahPestisida++;

            const cellKelembapan = tr.children[4];
            if (cellKelembapan) {
                const angka = cellKelembapan.textContent.match(/\d+/g);
                if (angka && angka.length > 0) {
                    angka.forEach(val => {
                        totalKelembapan += parseInt(val, 10);
                        jumlahSampel++;
                    });
                }
            }
        });

        document.getElementById('stat-penyiraman').textContent = `${jumlahPenyiraman} Kali`;
        document.getElementById('stat-pestisida').textContent = `${jumlahPestisida} Kali`;
        const rataRata = jumlahSampel > 0 ? Math.round(totalKelembapan / jumlahSampel) : 0;
        document.getElementById('stat-kelembapan').textContent = `${rataRata}%`;

        let totalPanenKg = 0;
        document.querySelectorAll('#tabelPanenBody tr').forEach(tr => {
            const hasil = parseFloat(tr.dataset.hasil || '0');
            if (!isNaN(hasil)) totalPanenKg += hasil;
        });
        document.getElementById('stat-panen').textContent = `${totalPanenKg.toLocaleString('id-ID')} kg`;
    }

    function filterLog() {
        if (!hasLaporanAccess) return;
        const nilai = document.getElementById('filterSaluran').value;
        const baris = document.querySelectorAll('#tabelLogBody tr');
        baris.forEach(tr => {
            if (nilai === '' || tr.dataset.saluran === nilai) {
                tr.classList.remove('hidden');
            } else {
                tr.classList.add('hidden');
            }
        });
        hitungRingkasanLog();
    }

    document.addEventListener('DOMContentLoaded', hitungRingkasanLog);
</script>
@endpush