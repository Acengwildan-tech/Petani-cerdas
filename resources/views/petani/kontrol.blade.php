@extends('petani.layout')

@section('title', 'Kontrol IoT & Pengaturan Sensor')

@section('content')
<div class="space-y-6">

    <!-- 1. Hero Banner -->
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
                    Panel Kontrol &amp; Kalibrasi IoT
                </h1>

                <p class="text-sm text-emerald-50 leading-relaxed">
                    Kendalikan saklar relay dua jalur secara jarak jauh, atur ambang batas sensor kelembapan FC-28, serta pantau grafik respons kelembapan tanah secara langsung.
                </p>
            </div>

            <!-- Kotak Status Monitoring IoT -->
            <div class="bg-white/15 backdrop-blur-xs border border-white/25 rounded-xl px-5 py-3.5 shrink-0">
                <span class="block text-[10px] uppercase tracking-wider text-emerald-100 font-bold">Status Monitoring IoT</span>
                <div class="flex items-center gap-2 mt-1">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse"></span>
                    <span class="text-sm font-bold text-white">Terhubung (Online)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Kendali Saklar Relay Dua Jalur (POSISI DI ATAS) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
        <div class="mb-5 pb-4 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-900">Kendali Saklar Relay Dua Jalur</h2>
            <p class="text-xs text-slate-500 mt-0.5">Uji coba respons saklar relay secara langsung untuk masing-masing saluran aktuator.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            
            <!-- Jalur 1: Air Bersih -->
            <div class="bg-[#f8fafc] border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="w-9 h-9 rounded-xl bg-emerald-100 text-[#0b9444] font-bold text-xs flex items-center justify-center shrink-0">01</span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Jalur 1 &ndash; Penyiraman Air Bersih</h3>
                            <p id="desc-threshold" class="text-xs text-slate-500 mt-0.5">Kanal 1 (Relay A) &bull; Aktif otomatis di bawah 50% s/d 75%</p>
                        </div>
                    </div>
                    <span id="badge-relay-1" class="px-2.5 py-1 rounded-md bg-slate-200/70 text-slate-600 text-[11px] font-bold shrink-0">MATI</span>
                </div>

                <div class="bg-white border border-slate-200/80 px-4 py-3 rounded-xl flex justify-between items-center">
                    <span class="text-xs font-semibold text-slate-700">Mode Penyiraman Otomatis</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="toggle-auto-kontrol" checked class="sr-only peer">
                        <div class="w-10 h-5 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#0b9444]"></div>
                    </label>
                </div>

                <button type="button" id="btn-relay-1" onclick="toggleRelay1()" class="w-full py-2.5 px-4 bg-[#0b9444] hover:bg-[#097a38] text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer">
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
                            <p class="text-xs text-slate-500 mt-0.5">Kanal 2 (Relay B) &bull; Khusus Mode Manual demi keselamatan kerja</p>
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

                <button type="button" id="btn-relay-2" onclick="bukaModalRelay2()" class="w-full py-2.5 px-4 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer">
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
            <button type="button" onclick="ujiPingPerangkat()" id="btn-ping" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-[#0b9444] text-xs font-bold border border-emerald-200/70 transition cursor-pointer self-start sm:self-auto">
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

                <!-- Batas Bawah -->
                <div class="space-y-2 bg-white border border-slate-200/80 p-4 rounded-xl">
                    <div class="flex justify-between items-center text-xs">
                        <label for="slider-bawah" class="font-semibold text-slate-700">Batas Bawah (Pompa Nyala Otomatis)</label>
                        <span id="label-bawah" class="font-extrabold text-[#0b9444] text-sm">50%</span>
                    </div>
                    <input type="range" id="slider-bawah" min="20" max="65" value="50" oninput="updateThreshold()" class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#0b9444]">
                    <div class="flex justify-between text-[11px] text-slate-400">
                        <span>20% (Sangat Kering)</span>
                        <span>65%</span>
                    </div>
                </div>

                <!-- Batas Atas -->
                <div class="space-y-2 bg-white border border-slate-200/80 p-4 rounded-xl">
                    <div class="flex justify-between items-center text-xs">
                        <label for="slider-atas" class="font-semibold text-slate-700">Batas Atas (Pompa Mati Otomatis)</label>
                        <span id="label-atas" class="font-extrabold text-[#0b9444] text-sm">75%</span>
                    </div>
                    <input type="range" id="slider-atas" min="60" max="95" value="75" oninput="updateThreshold()" class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#0b9444]">
                    <div class="flex justify-between text-[11px] text-slate-400">
                        <span>60%</span>
                        <span>95% (Basah)</span>
                    </div>
                </div>

                <div class="pt-1 flex items-center justify-between gap-3">
                    <span id="notif-threshold" class="text-xs font-semibold text-[#0b9444] hidden">✓ Konfigurasi tersimpan ke perangkat!</span>
                    <button type="button" onclick="simpanThreshold()" class="ml-auto px-5 py-2.5 rounded-xl bg-[#0b9444] hover:bg-[#097a38] text-white text-xs font-semibold transition shadow-2xs cursor-pointer">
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
                        <span class="font-medium text-slate-700">Mikrokontroler Arduino Uno + ESP8266</span>
                        <span id="status-mcu" class="font-bold text-[#0b9444]">CONNECTED (192.168.1.105)</span>
                    </div>

                    <div class="bg-white border border-slate-200/80 rounded-xl px-4 py-3 flex justify-between items-center text-xs">
                        <span class="font-medium text-slate-700">Sensor Kelembapan Tanah</span>
                        <span class="font-bold text-[#0b9444]">AKTIF (FC-28 Analog)</span>
                    </div>

                    <div class="bg-white border border-slate-200/80 rounded-xl px-4 py-3 flex justify-between items-center text-xs">
                        <span class="font-medium text-slate-700">Modul Relay 2-Channel (5V)</span>
                        <span class="font-bold text-[#0b9444]">READY</span>
                    </div>

                    <div class="bg-white border border-slate-200/80 rounded-xl px-4 py-3 flex justify-between items-center text-xs">
                        <span class="font-medium text-slate-700">Catu Daya &amp; Step-Down LM2596</span>
                        <span class="font-bold text-slate-800">DC 12V &rarr; 5.0V Stabil</span>
                    </div>
                </div>

                <p id="ping-result" class="text-[11px] text-slate-500 text-right">Latensi terakhir: 24 ms &bull; Terakhir dicek baru saja</p>
            </div>

        </div>
    </div>

    <!-- 4. Grafik Monitoring Kelembapan & Aktivitas Pompa (TAMBAHAN DI BAGIAN BAWAH) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-bold text-slate-900">Grafik Monitoring Kelembapan &amp; Respons Pompa</h2>
                <p class="text-xs text-slate-500 mt-0.5">Visualisasi pembacaan sensor kelembapan tanah (%) terhadap ambang batas penyiraman.</p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                <button type="button" onclick="gantiRentangGrafik('24jam')" id="btn-24jam" class="px-3.5 py-1.5 rounded-lg text-xs font-bold bg-[#0b9444] text-white transition cursor-pointer">
                    24 Jam Terakhir
                </button>
                <button type="button" onclick="gantiRentangGrafik('7hari')" id="btn-7hari" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition cursor-pointer">
                    7 Hari Terakhir
                </button>
            </div>
        </div>

        <!-- Ringkasan Statistik Singkat Grafik -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-[#f8fafc] border border-slate-200/80 rounded-xl p-4">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kelembapan Rata-Rata</span>
                <p id="stat-rata" class="text-xl font-extrabold text-slate-900 mt-1">62.4%</p>
                <span class="text-[11px] font-semibold text-[#0b9444]">Kondisi Ideal (50% &ndash; 75%)</span>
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

<!-- Modal Konfirmasi Keamanan Penyemprotan Pestisida -->
<div id="modal-relay-2" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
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
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let relay1Aktif = false;
    let relay2Aktif = false;
    let chartInstance = null;

    // Data Grafik
    const dataGrafik = {
        '24jam': {
            labels: ['00:00', '03:00', '06:00', '09:00', '12:00', '15:00', '18:00', '21:00', 'Sekarang'],
            kelembapan: [68, 64, 48, 72, 65, 47, 74, 66, 62],
            rata: '62.4%',
            pompa: '3 Kali Penyiraman',
            pestisida: '1 Kali Siklus'
        },
        '7hari': {
            labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            kelembapan: [61, 58, 65, 63, 59, 64, 62],
            rata: '61.7%',
            pompa: '18 Kali Penyiraman',
            pestisida: '2 Kali Siklus'
        }
    };

    function initGrafik(rentang = '24jam') {
        const ctx = document.getElementById('grafikKelembapan').getContext('2d');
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
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 8,
                            font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 10,
                        titleFont: { family: 'Plus Jakarta Sans', size: 12 },
                        bodyFont: { family: 'Plus Jakarta Sans', size: 11 }
                    }
                },
                scales: {
                    y: {
                        min: 20,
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
        document.getElementById('stat-rata').textContent = ds.rata;
        document.getElementById('stat-pompa').textContent = ds.pompa;
        document.getElementById('stat-pestisida').textContent = ds.pestisida;

        initGrafik(rentang);
    }

    function updateThreshold() {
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
        document.getElementById('desc-threshold').textContent = `Kanal 1 (Relay A) • Aktif otomatis di bawah ${bawah}% s/d ${atas}%`;

        // Perbarui garis batas pada grafik secara real-time saat slider digeser
        if (chartInstance) {
            const len = chartInstance.data.labels.length;
            chartInstance.data.datasets[1].data = Array(len).fill(bawah);
            chartInstance.data.datasets[2].data = Array(len).fill(atas);
            chartInstance.update('none');
        }
    }

    function simpanThreshold() {
        const notif = document.getElementById('notif-threshold');
        notif.classList.remove('hidden');
        setTimeout(() => notif.classList.add('hidden'), 3000);
    }

    function ujiPingPerangkat() {
        const statusMcu = document.getElementById('status-mcu');
        const pingResult = document.getElementById('ping-result');
        statusMcu.textContent = 'MEMERIKSA KONEKSI...';
        statusMcu.className = 'font-bold text-amber-600';

        setTimeout(() => {
            const ms = Math.floor(Math.random() * 18) + 16;
            statusMcu.textContent = 'CONNECTED (192.168.1.105)';
            statusMcu.className = 'font-bold text-[#0b9444]';
            pingResult.textContent = `Latensi terakhir: ${ms} ms • Respons ESP8266 normal`;
        }, 600);
    }

    function toggleRelay1() {
        relay1Aktif = !relay1Aktif;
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

    function bukaModalRelay2() {
        if (relay2Aktif) {
            relay2Aktif = false;
            updateRelay2UI();
            return;
        }
        const modal = document.getElementById('modal-relay-2');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalRelay2() {
        const modal = document.getElementById('modal-relay-2');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function aktifkanRelay2() {
        tutupModalRelay2();
        relay2Aktif = true;
        updateRelay2UI();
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

    // Inisialisasi grafik saat halaman dimuat
    initGrafik('24jam');
</script>
@endpush