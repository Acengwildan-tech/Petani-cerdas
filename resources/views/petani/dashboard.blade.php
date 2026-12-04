@extends('petani.layout')

@section('title', 'Dashboard Utama')

@section('content')
<div class="space-y-6">

    <!-- 1. Hero Banner (Hijau Cerah + Siluet Daun Sama Persis dengan Penyuluh) -->
    <div class="relative overflow-hidden bg-gradient-to-r from-[#0b9444] to-[#12a150] rounded-2xl p-6 sm:p-8 text-white shadow-xs">
        <!-- Siluet Daun di Sisi Kanan -->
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
                    Selamat Datang, {{ Auth::user()->name ?? 'Pak Budi' }}! 👋
                </h1>

                <p class="text-sm text-emerald-50 leading-relaxed">
                    Pantau kondisi kelembapan lahan secara <em>real-time</em>, atur penyiraman air bersih otomatis, serta kendalikan penyemprotan hama dari satu panel terpadu.
                </p>
            </div>

            <!-- Kotak Status Monitoring IoT -->
            <div class="bg-white/15 backdrop-blur-xs border border-white/25 rounded-xl px-5 py-3.5 shrink-0">
                <span class="block text-[10px] uppercase tracking-wider text-emerald-100 font-bold">Status Monitoring IoT</span>
                <div class="flex items-center gap-2 mt-1">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse"></span>
                    <span class="text-sm font-bold text-white">Perangkat Aktif (Online)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Tiga Kartu Monitoring Sensor & Aktuator (Gaya Kartu Penyuluh) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        
        <!-- Kartu 1: Kelembapan Tanah -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kelembapan Tanah</span>
                    <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-2">
                    <span class="text-3xl font-extrabold text-amber-600">45%</span>
                </div>
                <p class="text-xs font-semibold text-amber-600 mt-1">Kelembapan &lt; 50% (Perlu Air) &rarr;</p>
                <div class="w-full bg-slate-100 rounded-full h-1.5 mt-3">
                    <div class="bg-amber-500 h-1.5 rounded-full" style="width: 45%"></div>
                </div>
            </div>
            <div class="mt-5 pt-3.5 border-t border-slate-100 flex justify-between items-center text-xs">
                <span class="text-slate-500">Ambang Batas: 50% &ndash; 75%</span>
                <span class="font-bold text-[#0b9444]">Sensor FC-28</span>
            </div>
        </div>

        <!-- Kartu 2: Selang 1 (Air Bersih) -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Selang 1 (Air Bersih)</span>
                    <span class="w-9 h-9 rounded-xl bg-emerald-50 text-[#0b9444] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-2 flex items-center gap-2">
                    <span id="status-air-dot" class="w-2.5 h-2.5 rounded-full bg-slate-400"></span>
                    <span id="status-air-text" class="text-3xl font-extrabold text-slate-900">MATI</span>
                </div>
                <p class="text-xs font-semibold text-[#0b9444] mt-1">
                    Mode Otomatis Sensor: <span id="badge-auto">AKTIF</span>
                </p>
            </div>
            <div class="mt-5 pt-3.5 border-t border-slate-100 flex justify-between items-center text-xs">
                <span class="text-slate-500">Kanal 1 &bull; Relay A</span>
                <button type="button" onclick="togglePompaAir()" class="font-bold text-[#0b9444] hover:underline cursor-pointer">
                    Nyalakan Manual
                </button>
            </div>
        </div>

        <!-- Kartu 3: Selang 2 (Pestisida Hama) -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Selang 2 (Pestisida Hama)</span>
                    <span class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-2 flex items-center gap-2">
                    <span id="status-pestisida-dot" class="w-2.5 h-2.5 rounded-full bg-slate-400"></span>
                    <span id="status-pestisida-text" class="text-3xl font-extrabold text-slate-900">MATI</span>
                </div>
                <p class="text-xs font-semibold text-blue-600 mt-1">Keamanan: Khusus Manual</p>
            </div>
            <div class="mt-5 pt-3.5 border-t border-slate-100 flex justify-between items-center text-xs">
                <span class="text-slate-500">Kanal 2 &bull; Relay B</span>
                <button type="button" onclick="bukaModalPestisida()" class="font-bold text-slate-900 hover:underline cursor-pointer">
                    Semprot Pestisida
                </button>
            </div>
        </div>

    </div>

    <!-- 3. Panel Kontrol Jarak Jauh (IoT) -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-2xs">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-5 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-bold text-slate-900">Panel Kontrol Jarak Jauh (IoT)</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kendalikan saklar penyiraman langsung dari smartphone atau komputer Anda secara real-time</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-[#0b9444]">
                <span class="w-2 h-2 rounded-full bg-[#0b9444]"></span>
                Arduino Uno + ESP8266 Connected
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            
            <!-- Jalur 1: Penyiraman Air Bersih -->
            <div class="bg-[#f8fafc] border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between gap-4">
                <div class="flex items-start gap-3">
                    <span class="w-9 h-9 rounded-xl bg-emerald-100 text-[#0b9444] font-bold text-xs flex items-center justify-center shrink-0">01</span>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Penyiraman Air Bersih</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Menjaga kelembapan tanah tanaman (Batas: 50% &ndash; 75%)</p>
                    </div>
                </div>

                <div class="bg-white border border-slate-200/80 px-4 py-3 rounded-xl flex justify-between items-center">
                    <span class="text-xs font-semibold text-slate-700">Mode Penyiraman Otomatis</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="toggle-auto" checked onchange="ubahModeOtomatis()" class="sr-only peer">
                        <div class="w-10 h-5 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#0b9444]"></div>
                    </label>
                </div>

                <button type="button" id="btn-air" onclick="togglePompaAir()" class="w-full py-2.5 px-4 bg-[#0b9444] hover:bg-[#097a38] text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer">
                    Nyalakan Air Bersih
                </button>
            </div>

            <!-- Jalur 2: Penyemprotan Pestisida -->
            <div class="bg-[#f8fafc] border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between gap-4">
                <div class="flex items-start gap-3">
                    <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 font-bold text-xs flex items-center justify-center shrink-0">02</span>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Penyemprotan Pestisida</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Membasmi hama &amp; serangga tanaman (Khusus Manual)</p>
                    </div>
                </div>

                <div class="bg-amber-50 border border-amber-200/80 px-4 py-3 rounded-xl flex items-center gap-2.5 text-amber-800">
                    <svg class="w-4 h-4 shrink-0 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span class="text-xs font-medium">Pastikan lahan bebas dari aktivitas manusia &amp; ternak sebelum menyemprot.</span>
                </div>

                <button type="button" id="btn-pestisida" onclick="bukaModalPestisida()" class="w-full py-2.5 px-4 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer">
                    Semprot Pestisida Hama
                </button>
            </div>

        </div>
    </div>

    <!-- 4. Ringkasan Jadwal Pertanian -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-2xs">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Ringkasan Jadwal Pertanian</h2>
                <p class="text-xs text-slate-500 mt-0.5">Agenda budidaya dan estimasi panen Blok A (Cabai Merah)</p>
            </div>
            <a href="{{ route('petani.jadwal') }}" class="text-xs font-bold text-[#0b9444] hover:underline">Lihat Semua &rarr;</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-[#f8fafc] border border-slate-200/80 rounded-xl p-4">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tanggal Tanam</span>
                <p class="text-lg font-extrabold text-slate-900 mt-1">10 Maret 2026</p>
                <p class="text-xs text-slate-500 mt-0.5">Usia: 12 Hari (Fase Vegetatif)</p>
            </div>

            <div class="border border-emerald-200 bg-emerald-50/60 rounded-xl p-4">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#0b9444]">Pemupukan Berikutnya</span>
                <p class="text-lg font-extrabold text-slate-900 mt-1">25 Maret 2026</p>
                <p class="text-xs font-semibold text-[#0b9444] mt-0.5">3 Hari Lagi (Pupuk NPK Susulan)</p>
            </div>

            <div class="bg-[#f8fafc] border border-slate-200/80 rounded-xl p-4">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Estimasi Masa Panen</span>
                <p class="text-lg font-extrabold text-slate-900 mt-1">10 Juni 2026</p>
                <p class="text-xs text-slate-500 mt-0.5">&plusmn; 80 Hari Lagi</p>
            </div>
        </div>
    </div>

</div>

<!-- Modal Konfirmasi Keamanan Penyemprotan Pestisida -->
<div id="modal-pestisida" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
        <div class="flex items-center gap-3 text-amber-600 mb-3">
            <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Konfirmasi Keamanan</h3>
        </div>
        <p class="text-sm text-slate-600 leading-relaxed mb-5">
            Anda akan mengaktifkan <strong>Selang 2 (Relay B - Pestisida)</strong>. Pastikan tidak ada petani, warga, atau hewan ternak di sekitar area Blok A sebelum penyemprotan dimulai.
        </p>
        <div class="flex justify-end gap-3">
            <button type="button" onclick="tutupModalPestisida()" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                Batal
            </button>
            <button type="button" onclick="eksekusiPestisida()" class="px-4 py-2 rounded-xl text-sm font-semibold bg-amber-500 hover:bg-amber-600 text-white transition cursor-pointer">
                Ya, Mulai Semprot
            </button>
        </div>
    </div>
</div>

<script>
    let airMenyala = false;
    let pestisidaMenyala = false;

    function ubahModeOtomatis() {
        const isAuto = document.getElementById('toggle-auto').checked;
        const badge = document.getElementById('badge-auto');
        if (isAuto) {
            badge.textContent = 'AKTIF';
            badge.className = 'text-[#0b9444] font-bold';
        } else {
            badge.textContent = 'NONAKTIF';
            badge.className = 'text-slate-500 font-bold';
        }
    }

    function togglePompaAir() {
        airMenyala = !airMenyala;
        const dot = document.getElementById('status-air-dot');
        const text = document.getElementById('status-air-text');
        const btn = document.getElementById('btn-air');

        if (airMenyala) {
            dot.className = 'w-2.5 h-2.5 rounded-full bg-[#0b9444] animate-ping';
            text.textContent = 'MENYALA';
            text.className = 'text-3xl font-extrabold text-[#0b9444]';
            btn.textContent = 'Matikan Air Bersih';
            btn.className = 'w-full py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer';
        } else {
            dot.className = 'w-2.5 h-2.5 rounded-full bg-slate-400';
            text.textContent = 'MATI';
            text.className = 'text-3xl font-extrabold text-slate-900';
            btn.textContent = 'Nyalakan Air Bersih';
            btn.className = 'w-full py-2.5 px-4 bg-[#0b9444] hover:bg-[#097a38] text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer';
        }
    }

    function bukaModalPestisida() {
        if (pestisidaMenyala) {
            pestisidaMenyala = false;
            updateUIPestisida();
            return;
        }
        const modal = document.getElementById('modal-pestisida');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalPestisida() {
        const modal = document.getElementById('modal-pestisida');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function eksekusiPestisida() {
        tutupModalPestisida();
        pestisidaMenyala = true;
        updateUIPestisida();
    }

    function updateUIPestisida() {
        const dot = document.getElementById('status-pestisida-dot');
        const text = document.getElementById('status-pestisida-text');
        const btn = document.getElementById('btn-pestisida');

        if (pestisidaMenyala) {
            dot.className = 'w-2.5 h-2.5 rounded-full bg-amber-500 animate-ping';
            text.textContent = 'MENYEMPROT';
            text.className = 'text-3xl font-extrabold text-amber-600';
            btn.textContent = 'Hentikan Penyemprotan';
            btn.className = 'w-full py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer';
        } else {
            dot.className = 'w-2.5 h-2.5 rounded-full bg-slate-400';
            text.textContent = 'MATI';
            text.className = 'text-3xl font-extrabold text-slate-900';
            btn.textContent = 'Semprot Pestisida Hama';
            btn.className = 'w-full py-2.5 px-4 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer';
        }
    }
</script>
@endsection