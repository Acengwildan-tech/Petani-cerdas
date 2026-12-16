@extends('petani.layout')

@section('title', 'Kontrol IoT & Pengaturan Sensor')

@section('content')
@php
    $user = Auth::user();
    $userPlan = strtolower(trim((string) ($user->plan ?? 'free')));
    $hasIotAccess = $user && method_exists($user, 'hasFeatureAccess')
        ? $user->hasFeatureAccess('kontrol')
        : in_array($userPlan, ['iot', 'premium_iot', 'premium iot', 'pro_iot'], true);
@endphp

<div class="space-y-6">

    <!-- 1. Hero Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-[#0b9444] to-[#12a150] rounded-2xl p-6 sm:p-8 text-white shadow-xs">
        <svg class="pointer-events-none absolute right-6 -bottom-4 w-44 h-44 text-white/10" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8Z"/>
        </svg>

        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-5">
            <div class="space-y-2.5 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-white/15 text-white border border-white/25">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Lokasi Lahan: Blok A (Cabai Merah)
                </span>

                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Panel Kontrol &amp; Kalibrasi IoT
                </h1>

                <p class="text-sm text-emerald-50 leading-relaxed">
                    Kendalikan saklar relay dua jalur secara jarak jauh, atur ambang batas sensor kelembapan FC-28, serta pantau grafik respons kelembapan tanah secara langsung.
                </p>
            </div>

            <!-- Kanan: Tombol Upgrade (jika belum IoT) & Kotak Status Monitoring IoT -->
            <div class="flex flex-wrap items-center gap-3 self-start md:self-center shrink-0">
                @if (! $hasIotAccess)
                    <a href="{{ Route::has('petani.paket') ? route('petani.paket') : '#' }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-bold shadow-xs transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        Buka Fitur IoT
                    </a>
                @endif

                <div class="bg-white/15 backdrop-blur-xs border border-white/25 rounded-xl px-5 py-3.5">
                    <span class="block text-[10px] uppercase tracking-wider text-emerald-100 font-bold">Status Monitoring IoT</span>
                    @if ($hasIotAccess)
                        <div class="flex items-center gap-2 mt-1">
                            <span id="kontrol-conn-dot" class="w-2.5 h-2.5 rounded-full bg-amber-300"></span>
                            <span id="kontrol-conn-text" class="text-sm font-bold text-white">Memeriksa Perangkat...</span>
                        </div>
                    @else
                        <div class="flex items-center gap-2 mt-1">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-300"></span>
                            <span class="text-sm font-bold text-amber-100">Terkunci (Paket {{ strtoupper($userPlan) }})</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- WADAH KONTEN KONTROL IOT -->
    <div class="relative rounded-2xl {{ ! $hasIotAccess ? 'overflow-hidden' : '' }}">

        <!-- Overlay Kunci Jika Paket Belum Premium IoT -->
        @if (! $hasIotAccess)
            <div class="absolute inset-0 z-20 bg-slate-900/65 backdrop-blur-[2px] flex flex-col items-center justify-center text-center p-6">
                <div class="bg-white/95 border border-slate-200 rounded-2xl max-w-md w-full p-6 sm:p-7 shadow-2xl">
                    <div class="w-12 h-12 rounded-full bg-amber-400 text-slate-900 flex items-center justify-center shadow-md mx-auto mb-3.5">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold mb-2">
                        Fitur Khusus Paket Premium IoT
                    </span>
                    <h3 class="text-lg font-extrabold text-slate-900">
                        Panel Kontrol &amp; Sensor IoT Terkunci
                    </h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Kendali jarak jauh <strong>Saklar Relay 2 Jalur</strong> (Air Bersih &amp; Pestisida), kalibrasi ambang batas <strong>Sensor FC-28</strong>, serta grafik kelembapan real-time hanya dapat diakses pada paket <strong>Premium IoT (Rp199.000/bulan)</strong>.
                    </p>
                    <div class="mt-5 flex flex-col sm:flex-row items-center justify-center gap-2.5">
                        <a href="{{ Route::has('petani.paket') ? route('petani.paket') : '#' }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#0b9444] hover:bg-[#097a38] text-white text-xs font-bold shadow-sm transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            Upgrade ke Premium IoT
                        </a>
                        <a href="{{ route('petani.dashboard') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
                            Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- ISI PANEL KONTROL IOT -->
        <div class="space-y-6 {{ ! $hasIotAccess ? 'select-none pointer-events-none blur-[3px] opacity-60' : '' }}">

            <!-- 2. Kendali Saklar Relay Dua Jalur -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
                <div class="mb-5 pb-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Kendali Saklar Relay Dua Jalur</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Uji coba respons saklar relay secara langsung untuk masing-masing saluran aktuator.</p>
                    </div>
                    <span id="kontrol-live-moisture" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-bold text-[#0b9444]">
                        Kelembapan Live: 0% (Raw: 0)
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    
                    <!-- Jalur 1: Air Bersih -->
                    <div class="bg-[#f8fafc] border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between gap-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <span class="w-9 h-9 rounded-xl bg-emerald-100 text-[#0b9444] font-bold text-xs flex items-center justify-center shrink-0">01</span>
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">Jalur 1 &ndash; Penyiraman Air Bersih</h3>
                                    <p id="desc-threshold" class="text-xs text-slate-500 mt-0.5">Kanal 1 (Pin D1) &bull; Aktif otomatis di bawah 50% s/d 75%</p>
                                </div>
                            </div>
                            <span id="badge-relay-1" class="px-2.5 py-1 rounded-md bg-slate-200/70 text-slate-600 text-[11px] font-bold shrink-0">MATI</span>
                        </div>

                        <div class="bg-white border border-slate-200/80 px-4 py-3 rounded-xl flex justify-between items-center">
                            <span class="text-xs font-semibold text-slate-700">Mode Penyiraman Otomatis</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" id="toggle-auto-kontrol" onchange="ubahModeOtomatis(this.checked)" checked {{ ! $hasIotAccess ? 'disabled' : '' }} class="sr-only peer">
                                <div class="w-10 h-5 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#0b9444]"></div>
                            </label>
                        </div>

                        <button type="button" id="btn-relay-1" onclick="toggleRelay1()" {{ ! $hasIotAccess ? 'disabled' : '' }} class="w-full py-2.5 px-4 bg-[#0b9444] hover:bg-[#097a38] text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer">
                            Nyalakan Pompa Air (Manual Override)
                        </button>
                    </div>

                    <!-- Jalur 2: Pestisida Hama -->
                    <div class="bg-[#f8fafc] border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between gap-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 font-bold text-xs flex items-center justify-center shrink-0">02</span>
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">Jalur 2 &ndash; Penyemprotan Pestisida</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">Kanal 2 (Pin D2) &bull; Khusus Mode Manual demi keselamatan kerja</p>
                                </div>
                            </div>
                            <span id="badge-relay-2" class="px-2.5 py-1 rounded-md bg-slate-200/70 text-slate-600 text-[11px] font-bold shrink-0">MATI</span>
                        </div>

                        <div class="bg-amber-50 border border-amber-200/80 px-4 py-3 rounded-xl flex items-center gap-2.5 text-amber-800">
                            <svg class="w-4 h-4 shrink-0 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span class="text-xs font-medium">Wajib konfirmasi keamanan sebelum mengaktifkan katup cairan pestisida.</span>
                        </div>

                        <button type="button" id="btn-relay-2" onclick="bukaModalRelay2()" {{ ! $hasIotAccess ? 'disabled' : '' }} class="w-full py-2.5 px-4 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer">
                            Semprot Pestisida Hama
                        </button>
                    </div>

                </div>
            </div>

            <!-- 3. Status Perangkat & Pengaturan Batas Kelembapan -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5 pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Status Perangkat &amp; Sensor IoT</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Konfigurasi nilai batas kelembapan dan diagnostik modul mikrokontroler.</p>
                    </div>
                    <button type="button" onclick="ujiPingPerangkat()" id="btn-ping" {{ ! $hasIotAccess ? 'disabled' : '' }} class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-[#0b9444] text-xs font-bold border border-emerald-200/70 transition cursor-pointer self-start sm:self-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.14 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/>
                        </svg>
                        Uji Ping Perangkat
                    </button>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    
                    <!-- Kolom Kiri: Pengaturan Batas Kelembapan (Threshold) -->
                    <div class="bg-[#f8fafc] border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between space-y-5">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Pengaturan Batas Kelembapan (Threshold)</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Atur ambang batas otomatis untuk penyiraman air bersih (Jalur 1).</p>
                        </div>

                        <div class="space-y-2 bg-white border border-slate-200/80 p-4 rounded-xl">
                            <div class="flex justify-between items-center text-xs">
                                <label for="slider-bawah" class="font-semibold text-slate-700">Batas Bawah (Pompa Nyala Otomatis)</label>
                                <span id="label-bawah" class="font-extrabold text-[#0b9444] text-sm">50%</span>
                            </div>
                            <input type="range" id="slider-bawah" min="20" max="65" value="50"
                                onmousedown="sedangGeserSlider = true" ontouchstart="sedangGeserSlider = true"
                                onchange="sedangGeserSlider = false" oninput="updateThreshold()"
                                {{ ! $hasIotAccess ? 'disabled' : '' }}
                                class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#0b9444]">
                            <div class="flex justify-between text-[11px] text-slate-400">
                                <span>20% (Sangat Kering)</span>
                                <span>65%</span>
                            </div>
                        </div>

                        <div class="space-y-2 bg-white border border-slate-200/80 p-4 rounded-xl">
                            <div class="flex justify-between items-center text-xs">
                                <label for="slider-atas" class="font-semibold text-slate-700">Batas Atas (Pompa Mati Otomatis)</label>
                                <span id="label-atas" class="font-extrabold text-[#0b9444] text-sm">75%</span>
                            </div>
                            <input type="range" id="slider-atas" min="60" max="95" value="75"
                                onmousedown="sedangGeserSlider = true" ontouchstart="sedangGeserSlider = true"
                                onchange="sedangGeserSlider = false" oninput="updateThreshold()"
                                {{ ! $hasIotAccess ? 'disabled' : '' }}
                                class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#0b9444]">
                            <div class="flex justify-between text-[11px] text-slate-400">
                                <span>60%</span>
                                <span>95% (Basah)</span>
                            </div>
                        </div>

                        <div class="pt-1 flex items-center justify-between gap-3">
                            <span id="notif-threshold" class="text-xs font-semibold text-[#0b9444] hidden">✓ Konfigurasi tersimpan &amp; Mode Otomatis aktif!</span>
                            <button type="button" id="btn-simpan-threshold" onclick="simpanThreshold()" {{ ! $hasIotAccess ? 'disabled' : '' }} class="ml-auto px-5 py-2.5 rounded-xl bg-[#0b9444] hover:bg-[#097a38] text-white text-xs font-semibold transition shadow-2xs cursor-pointer">
                                Simpan Batas Sensor
                            </button>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Diagnostik Perangkat Keras -->
                    <div class="bg-[#f8fafc] border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between space-y-4">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Diagnostik Perangkat Keras</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Status komponen fisik yang terpasang pada panel kontrol lahan.</p>
                        </div>

                        <div class="space-y-2.5">
                            <div class="bg-white border border-slate-200/80 rounded-xl px-4 py-3 flex justify-between items-center text-xs">
                                <span class="font-medium text-slate-700">Mikrokontroler NodeMCU V3 (ESP8266)</span>
                                <span id="status-mcu" class="font-bold text-amber-600">MENUNGGU SINKRONISASI...</span>
                            </div>

                            <div class="bg-white border border-slate-200/80 rounded-xl px-4 py-3 flex justify-between items-center text-xs">
                                <span class="font-medium text-slate-700">Sensor Kelembapan Tanah</span>
                                <span id="status-sensor-fc28" class="font-bold text-[#0b9444]">FC-28 Analog (Pin A0)</span>
                            </div>

                            <div class="bg-white border border-slate-200/80 rounded-xl px-4 py-3 flex justify-between items-center text-xs">
                                <span class="font-medium text-slate-700">Modul Relay 2-Channel (5V)</span>
                                <span class="font-bold text-[#0b9444]">READY (Pin D1 &amp; Pin D2)</span>
                            </div>

                            <div class="bg-white border border-slate-200/80 rounded-xl px-4 py-3 flex justify-between items-center text-xs">
                                <span class="font-medium text-slate-700">Alamat Server Lokal Laravel</span>
                                <span class="font-bold text-slate-800">{{ request()->getHttpHost() }}</span>
                            </div>
                        </div>

                        <p id="ping-result" class="text-[11px] text-slate-500 text-right">Menunggu paket data pertama dari NodeMCU...</p>
                    </div>

                </div>
            </div>

            <!-- 4. Grafik Monitoring Kelembapan & Aktivitas Pompa -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5 pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Grafik Monitoring Kelembapan &amp; Respons Pompa</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Visualisasi pembacaan sensor kelembapan tanah (%) terhadap ambang batas penyiraman.</p>
                    </div>
                    <div class="flex items-center gap-2 self-start sm:self-auto">
                        <button type="button" onclick="gantiRentangGrafik('24jam')" id="btn-24jam" {{ ! $hasIotAccess ? 'disabled' : '' }} class="px-3.5 py-1.5 rounded-lg text-xs font-bold bg-[#0b9444] text-white transition cursor-pointer">
                            24 Jam Terakhir
                        </button>
                        <button type="button" onclick="gantiRentangGrafik('7hari')" id="btn-7hari" {{ ! $hasIotAccess ? 'disabled' : '' }} class="px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition cursor-pointer">
                            7 Hari Terakhir
                        </button>
                    </div>
                </div>

                <!-- Ringkasan Statistik Singkat Grafik -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                    <div class="bg-[#f8fafc] border border-slate-200/80 rounded-xl p-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kelembapan Saat Ini</span>
                        <p id="stat-rata" class="text-xl font-extrabold text-slate-900 mt-1">0%</p>
                        <span id="stat-target-ideal" class="text-[11px] font-semibold text-[#0b9444]">Target Ideal (50% &ndash; 75%)</span>
                    </div>
                    <div class="bg-[#f8fafc] border border-slate-200/80 rounded-xl p-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Frekuensi Pompa Aktif</span>
                        <p id="stat-pompa" class="text-xl font-extrabold text-slate-900 mt-1">3 Kali Penyiraman</p>
                        <span class="text-[11px] text-slate-500">Jalur 1 (Air Bersih Otomatis)</span>
                    </div>
                    <div class="bg-[#f8fafc] border border-slate-200/80 rounded-xl p-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Penyemprotan Pestisida</span>
                        <p id="stat-pestisida" class="text-xl font-extrabold text-slate-900 mt-1">1 Kali Siklus</p>
                        <span class="text-[11px] text-amber-700 font-medium">Jalur 2 (Manual Terkendali)</span>
                    </div>
                </div>

                <!-- Canvas Grafik Chart.js -->
                <div class="relative h-72 w-full">
                    <canvas id="grafikKelembapan"></canvas>
                </div>
            </div>

        </div>
    </div>

    <!-- 5. Kirim Pesan Masalah IoT ke Admin -->
    @include('partials.petani-iot-problem-section', ['myIotProblems' => $myIotProblems ?? collect()])

</div>
@endsection

@push('scripts')
@if ($hasIotAccess)
<!-- Modal Konfirmasi Keamanan Penyemprotan Pestisida -->
<div id="modal-relay-2" onclick="if (event.target === this) tutupModalRelay2()" class="fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] hidden items-center justify-center z-[999] p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center gap-3 text-amber-600 mb-3">
            <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Peringatan Keamanan Penyemprotan</h3>
        </div>
        <p class="text-sm text-slate-600 leading-relaxed mb-5">
            Anda akan membuka <strong>Kanal 2 (Relay B - Cairan Pestisida)</strong>. Pastikan seluruh area Blok A bebas dari aktivitas manusia maupun ternak sebelum menyemprot.
        </p>
        <div class="flex justify-end gap-3">
            <button type="button" onclick="tutupModalRelay2()" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                Batal
            </button>
            <button type="button" onclick="aktifkanRelay2()" class="px-4 py-2 rounded-xl text-sm font-semibold bg-amber-500 hover:bg-amber-600 text-white transition cursor-pointer">
                Ya, Mulai Semprot
            </button>
        </div>
    </div>
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const hasIotAccess = @json($hasIotAccess);
    const urlIotStatus = @json(route('petani.iot.status', [], false));
    const urlIotControl = @json(route('petani.iot.control', [], false));
    const fallbackCsrfToken = @json(csrf_token());

    let relay1Aktif = false;
    let relay2Aktif = false;
    let sedangKirimPerintah = false;
    let sedangGeserSlider = false;
    let chartInstance = null;
    let rentangAktif = '24jam';

    const dataGrafik = {
        '24jam': {
            labels: ['00:00', '03:00', '06:00', '09:00', '12:00', '15:00', '18:00', '21:00', 'Sekarang'],
            kelembapan: [68, 64, 48, 72, 65, 47, 74, 66, 0],
            pompa: '3 Kali Penyiraman',
            pestisida: '1 Kali Siklus'
        },
        '7hari': {
            labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Hari Ini'],
            kelembapan: [61, 58, 65, 63, 59, 64, 0],
            pompa: '18 Kali Penyiraman',
            pestisida: '2 Kali Siklus'
        }
    };

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || fallbackCsrfToken;
    }

    function initGrafik(rentang = '24jam') {
        const canvas = document.getElementById('grafikKelembapan');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        const dataset = dataGrafik[rentang];
        const batasBawah = parseInt(document.getElementById('slider-bawah').value, 10);
        const batasAtas = parseInt(document.getElementById('slider-atas').value, 10);

        if (chartInstance) {
            chartInstance.destroy();
        }

        chartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: dataset.labels,
                datasets: [
                    {
                        label: 'Kelembapan Tanah (%)',
                        data: dataset.kelembapan,
                        borderColor: '#0b9444',
                        backgroundColor: 'rgba(11, 148, 68, 0.12)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: true,
                        pointBackgroundColor: '#0b9444',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Batas Bawah (Pompa Nyala)',
                        data: dataset.labels.map(() => batasBawah),
                        borderColor: '#f59e0b',
                        borderWidth: 1.5,
                        borderDash: [6, 6],
                        pointRadius: 0,
                        fill: false
                    },
                    {
                        label: 'Batas Atas (Pompa Mati)',
                        data: dataset.labels.map(() => batasAtas),
                        borderColor: '#3b82f6',
                        borderWidth: 1.5,
                        borderDash: [6, 6],
                        pointRadius: 0,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 8,
                            font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' }
                        }
                    }
                },
                scales: {
                    y: {
                        min: 0,
                        max: 100,
                        ticks: {
                            callback: value => value + '%',
                            font: { family: 'Plus Jakarta Sans', size: 11 },
                            color: '#64748b'
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        ticks: {
                            font: { family: 'Plus Jakarta Sans', size: 11 },
                            color: '#64748b'
                        },
                        grid: { display: false }
                    }
                }
            }
        });
    }

    function gantiRentangGrafik(rentang) {
        if (!hasIotAccess) return;
        rentangAktif = rentang;
        const btn24 = document.getElementById('btn-24jam');
        const btn7 = document.getElementById('btn-7hari');

        if (rentang === '24jam') {
            btn24.className = 'px-3.5 py-1.5 rounded-lg text-xs font-bold bg-[#0b9444] text-white transition cursor-pointer';
            btn7.className = 'px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition cursor-pointer';
        } else {
            btn7.className = 'px-3.5 py-1.5 rounded-lg text-xs font-bold bg-[#0b9444] text-white transition cursor-pointer';
            btn24.className = 'px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition cursor-pointer';
        }

        const ds = dataGrafik[rentang];
        document.getElementById('stat-pompa').textContent = ds.pompa;
        document.getElementById('stat-pestisida').textContent = ds.pestisida;
        initGrafik(rentang);
    }

    function updateThreshold() {
        if (!hasIotAccess) return;
        const bawahSlider = document.getElementById('slider-bawah');
        const atasSlider = document.getElementById('slider-atas');

        let bawah = parseInt(bawahSlider.value, 10);
        let atas = parseInt(atasSlider.value, 10);

        if (atas <= bawah + 5) {
            atas = bawah + 10;
            if (atas > 95) {
                atas = 95;
                bawah = 85;
                bawahSlider.value = bawah;
            }
            atasSlider.value = atas;
        }

        document.getElementById('label-bawah').textContent = bawah + '%';
        document.getElementById('label-atas').textContent = atas + '%';
        document.getElementById('desc-threshold').textContent = `Kanal 1 (Pin D1) • Aktif otomatis di bawah ${bawah}% s/d ${atas}%`;

        const targetIdealEl = document.getElementById('stat-target-ideal');
        if (targetIdealEl) {
            targetIdealEl.textContent = `Target Ideal (${bawah}% – ${atas}%)`;
        }

        if (chartInstance) {
            const len = chartInstance.data.labels.length;
            chartInstance.data.datasets[1].data = Array(len).fill(bawah);
            chartInstance.data.datasets[2].data = Array(len).fill(atas);
            chartInstance.update('none');
        }
    }

    async function simpanThreshold() {
        if (!hasIotAccess || sedangKirimPerintah) return;
        sedangGeserSlider = false;

        const bawah = parseInt(document.getElementById('slider-bawah').value, 10);
        const atas = parseInt(document.getElementById('slider-atas').value, 10);

        // Aktifkan mode_auto: 1 sekaligus agar batas sensor baru langsung berlaku
        const berhasil = await kirimPerintahKontrol({
            batas_bawah: bawah,
            batas_atas: atas,
            mode_auto: 1
        });

        if (berhasil) {
            document.getElementById('toggle-auto-kontrol').checked = true;
            const notif = document.getElementById('notif-threshold');
            notif.classList.remove('hidden');
            setTimeout(() => notif.classList.add('hidden'), 3000);
        }
    }

    // =========================================================
    // SINKRONISASI REAL-TIME DENGAN NODEMCU VIA LARAVEL API
    // =========================================================
    async function muatStatusKontrolIoT() {
        if (!hasIotAccess || sedangKirimPerintah) return;
        try {
            const tStart = performance.now();
            const res = await fetch(urlIotStatus, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!res.ok) return;
            const data = await res.json();
            if (sedangKirimPerintah) return;

            const latency = Math.max(1, Math.round(performance.now() - tStart));

            // 1. Update Status Koneksi Banner & Diagnostik
            const connDot = document.getElementById('kontrol-conn-dot');
            const connText = document.getElementById('kontrol-conn-text');
            const statusMcu = document.getElementById('status-mcu');
            const pingResult = document.getElementById('ping-result');

            if (data.online) {
                connDot.className = 'w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse';
                connText.textContent = 'Terhubung (Online)';
                statusMcu.textContent = 'CONNECTED (IOT-KWL-001)';
                statusMcu.className = 'font-bold text-[#0b9444]';
            } else {
                connDot.className = 'w-2.5 h-2.5 rounded-full bg-rose-400';
                connText.textContent = 'Terputus (Offline)';
                statusMcu.textContent = 'OFFLINE (CEK NODEMCU)';
                statusMcu.className = 'font-bold text-rose-600';
            }

            pingResult.textContent = `Latensi server: ${latency} ms • ${data.last_seen ?? 'Baru saja'}`;

            // 2. Sinkronkan Slider Threshold dari Server (jika tersedia & user tidak sedang menggeser)
            if (!sedangGeserSlider && data.batas_bawah !== undefined && data.batas_atas !== undefined) {
                const srvBawah = Number(data.batas_bawah);
                const srvAtas = Number(data.batas_atas);
                if (!Number.isNaN(srvBawah) && !Number.isNaN(srvAtas)) {
                    document.getElementById('slider-bawah').value = srvBawah;
                    document.getElementById('slider-atas').value = srvAtas;
                    updateThreshold();
                }
            }

            // 3. Update Kelembapan Live & Titik Terakhir Grafik
            const moisture = Number(data.moisture ?? 0);
            const rawValue = Number(data.raw_value ?? 0);
            document.getElementById('kontrol-live-moisture').textContent = `Kelembapan Live: ${moisture}% (Raw: ${rawValue})`;
            document.getElementById('stat-rata').textContent = moisture + '%';

            dataGrafik['24jam'].kelembapan[dataGrafik['24jam'].kelembapan.length - 1] = moisture;
            dataGrafik['7hari'].kelembapan[dataGrafik['7hari'].kelembapan.length - 1] = moisture;
            if (chartInstance) {
                const ds = chartInstance.data.datasets[0].data;
                ds[ds.length - 1] = moisture;
                chartInstance.update('none');
            }

            // 4. Sinkronkan Toggle Auto & Relay 1 (Air Bersih)
            document.getElementById('toggle-auto-kontrol').checked = (Number(data.mode_auto) === 1);
            relay1Aktif = (Number(data.relay_air) === 1);
            updateRelay1UI();

            // 5. Sinkronkan Relay 2 (Pestisida)
            relay2Aktif = (Number(data.relay_pestisida) === 1);
            updateRelay2UI();
        } catch (err) {
            console.error('Gagal sinkronisasi kontrol IoT:', err);
        }
    }

    async function kirimPerintahKontrol(payload) {
        if (!hasIotAccess) return false;
        sedangKirimPerintah = true;

        const btn1 = document.getElementById('btn-relay-1');
        const btn2 = document.getElementById('btn-relay-2');
        const btnThreshold = document.getElementById('btn-simpan-threshold');
        const toggleAuto = document.getElementById('toggle-auto-kontrol');

        if (btn1) btn1.disabled = true;
        if (btn2) btn2.disabled = true;
        if (btnThreshold) btnThreshold.disabled = true;
        if (toggleAuto) toggleAuto.disabled = true;

        try {
            const res = await fetch(urlIotControl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            if (!res.ok) {
                const errText = await res.text();
                console.error('Gagal mengirim perintah kontrol:', res.status, errText);
                alert(`Gagal mengirim perintah ke server (HTTP ${res.status}). Coba muat ulang halaman.`);
                return false;
            }

            return true;
        } catch (err) {
            console.error('Error jaringan saat mengirim kontrol:', err);
            alert('Koneksi ke server Laravel terputus. Pastikan HP masih terhubung ke Wi-Fi SERVER_API.');
            return false;
        } finally {
            sedangKirimPerintah = false;
            if (btn1) btn1.disabled = false;
            if (btn2) btn2.disabled = false;
            if (btnThreshold) btnThreshold.disabled = false;
            if (toggleAuto) toggleAuto.disabled = false;
            await muatStatusKontrolIoT();
        }
    }

    function ujiPingPerangkat() {
        muatStatusKontrolIoT();
    }

    async function ubahModeOtomatis(isAuto) {
        if (!hasIotAccess || sedangKirimPerintah) return;
        const berhasil = await kirimPerintahKontrol({ mode_auto: isAuto ? 1 : 0 });
        if (!berhasil) {
            document.getElementById('toggle-auto-kontrol').checked = !isAuto;
        }
    }

    function updateRelay1UI() {
        const badge = document.getElementById('badge-relay-1');
        const btn = document.getElementById('btn-relay-1');

        if (relay1Aktif) {
            badge.textContent = 'MENYALA';
            badge.className = 'px-2.5 py-1 rounded-md bg-emerald-100 text-[#0b9444] text-[11px] font-bold shrink-0';
            btn.textContent = 'Matikan Pompa Air';
            btn.className = 'w-full py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer';
        } else {
            badge.textContent = 'MATI';
            badge.className = 'px-2.5 py-1 rounded-md bg-slate-200/70 text-slate-600 text-[11px] font-bold shrink-0';
            btn.textContent = 'Nyalakan Pompa Air (Manual Override)';
            btn.className = 'w-full py-2.5 px-4 bg-[#0b9444] hover:bg-[#097a38] text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer';
        }
    }

    async function toggleRelay1() {
        if (!hasIotAccess || sedangKirimPerintah) return;
        const targetStatus = !relay1Aktif;
        relay1Aktif = targetStatus;
        document.getElementById('toggle-auto-kontrol').checked = false;
        updateRelay1UI();

        const berhasil = await kirimPerintahKontrol({
            relay_air: targetStatus ? 1 : 0,
            mode_auto: 0
        });

        if (!berhasil) {
            relay1Aktif = !targetStatus;
            updateRelay1UI();
        }
    }

    async function bukaModalRelay2() {
        if (!hasIotAccess || sedangKirimPerintah) return;
        if (relay2Aktif) {
            relay2Aktif = false;
            updateRelay2UI();
            const berhasil = await kirimPerintahKontrol({ relay_pestisida: 0 });
            if (!berhasil) {
                relay2Aktif = true;
                updateRelay2UI();
            }
            return;
        }
        const modal = document.getElementById('modal-relay-2');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalRelay2() {
        const modal = document.getElementById('modal-relay-2');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    async function aktifkanRelay2() {
        if (!hasIotAccess || sedangKirimPerintah) return;
        tutupModalRelay2();
        relay2Aktif = true;
        updateRelay2UI();
        const berhasil = await kirimPerintahKontrol({ relay_pestisida: 1 });
        if (!berhasil) {
            relay2Aktif = false;
            updateRelay2UI();
        }
    }

    function updateRelay2UI() {
        const badge = document.getElementById('badge-relay-2');
        const btn = document.getElementById('btn-relay-2');

        if (relay2Aktif) {
            badge.textContent = 'MENYEMPROT';
            badge.className = 'px-2.5 py-1 rounded-md bg-amber-100 text-amber-700 text-[11px] font-bold shrink-0';
            btn.textContent = 'Hentikan Penyemprotan';
            btn.className = 'w-full py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer';
        } else {
            badge.textContent = 'MATI';
            badge.className = 'px-2.5 py-1 rounded-md bg-slate-200/70 text-slate-600 text-[11px] font-bold shrink-0';
            btn.textContent = 'Semprot Pestisida Hama';
            btn.className = 'w-full py-2.5 px-4 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer';
        }
    }

    initGrafik('24jam');
    if (hasIotAccess) {
        muatStatusKontrolIoT();
        setInterval(muatStatusKontrolIoT, 5000);
    }
</script>
@endpush