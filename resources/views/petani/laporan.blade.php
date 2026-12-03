@extends('petani.layout')

@section('title', 'Laporan & Catatan Penyuluh')

@section('content')
<div class="space-y-6">

    <!-- 1. Header Halaman -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-lg font-bold text-slate-900">Laporan Aktivitas IoT & Catatan Penyuluh</h1>
            <p class="text-xs text-slate-500 mt-0.5">Rekapitulasi riwayat penyiraman air, penyemprotan pestisida, grafik tren kelembapan tanah, serta rekomendasi resmi penyuluh lapangan.</p>
        </div>
        <button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 text-xs font-semibold border border-slate-200 transition cursor-pointer shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Cetak / Simpan PDF
        </button>
    </div>

    <!-- 2. Kartu Ringkasan Evaluasi Lahan -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rata-rata Kelembapan (7 Hari)</span>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">72%</p>
            <p class="text-xs text-slate-500 mt-0.5">Mendekati rentang ideal (75% &ndash; 80%)</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Penyiraman Air (Selang 1)</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">14 Kali</p>
            <p class="text-xs text-slate-500 mt-0.5">11 Otomatis Sensor &bull; 3 Manual</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Penyemprotan Pestisida (Selang 2)</span>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">2 Kali</p>
            <p class="text-xs text-slate-500 mt-0.5">Terakhir dilakukan 2 hari lalu (Manual)</p>
        </div>
    </div>

    <!-- 3. Grafik Tren Kelembapan Tanah & Kolom Rekomendasi Penyuluh -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Kiri (7 Kolom): Grafik Tren Kelembapan Tanah -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Grafik Tren Kelembapan Tanah</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Rekaman pembacaan Sensor FC-28 harian pada Blok A (Cabai Merah)</p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 text-[11px] font-semibold self-start">
                    Target Ideal: 75% &ndash; 80%
                </span>
            </div>

            <div class="relative h-64 w-full">
                <canvas id="grafikKelembapan"></canvas>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between text-[11px] text-slate-400">
                <span>Sumber Data: Sensor Kelembapan Tanah FC-28</span>
                <span>Batas Kering: &lt; 50%</span>
            </div>
        </div>

        <!-- Kanan (5 Kolom): Kolom Rekomendasi Penyuluh Pertanian -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Catatan & Rekomendasi Penyuluh</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Anjuran dosis pupuk & penanganan hama lapangan</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">
                        2 Anjuran
                    </span>
                </div>

                <div class="space-y-3.5" id="daftarRekomendasi">
                    <!-- Rekomendasi 1 -->
                    <div class="border border-emerald-200/80 bg-emerald-50/40 rounded-xl p-4 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase tracking-wide">
                                Anjuran Pemupukan
                            </span>
                            <span class="text-[11px] text-slate-400">22 Mar 2026</span>
                        </div>
                        <h3 class="text-xs font-bold text-slate-900">Dosis Pupuk NPK Susulan Blok A (Cabai Merah)</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Kelembapan Blok A terpantau sempat turun ke 45%. Pastikan penyiraman air bersih (Selang 1) dilakukan terlebih dahulu hingga tanah mencapai 75% sebelum pemberian pupuk NPK 16-16-16 (dosis 10 gr/tanaman).
                        </p>
                        <div class="pt-2 border-t border-emerald-200/50 flex items-center justify-between text-[11px]">
                            <span class="font-medium text-slate-500">Oleh: Penyuluh Pertanian</span>
                            <button type="button" onclick="tandaiSelesai(this)" class="font-semibold text-emerald-700 hover:underline cursor-pointer">
                                Tandai Sudah Diterapkan
                            </button>
                        </div>
                    </div>

                    <!-- Rekomendasi 2 -->
                    <div class="border border-amber-200/80 bg-amber-50/40 rounded-xl p-4 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold uppercase tracking-wide">
                                Penanganan Hama
                            </span>
                            <span class="text-[11px] text-slate-400">19 Mar 2026</span>
                        </div>
                        <h3 class="text-xs font-bold text-slate-900">Pencegahan Kutu Kebul Fase Vegetatif</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Lakukan penyemprotan pestisida organik melalui Selang 2 pada pagi hari (pukul 07.00 &ndash; 08.30 WIB) dengan durasi 3 menit. Pastikan lahan kosong dari warga dan ternak saat penyemprotan berlangsung.
                        </p>
                        <div class="pt-2 border-t border-amber-200/50 flex items-center justify-between text-[11px]">
                            <span class="font-medium text-slate-500">Oleh: Penyuluh Pertanian</span>
                            <span class="inline-flex items-center gap-1 font-semibold text-emerald-700">
                                &#10003; Sudah Diterapkan
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- 4. Tabel Riwayat Aktivitas Penyiraman & Penyemprotan IoT -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
            <div>
                <h2 class="text-base font-bold text-slate-900">Log Aktivitas Penyiraman & Penyemprotan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Catatan otomatis eksekusi aktuator Relay Kanal 1 (Air Bersih) dan Kanal 2 (Pestisida Hama).</p>
            </div>
            <select id="filterSaluran" onchange="filterLog()" class="px-3 py-2 border border-slate-200 rounded-lg text-xs text-slate-700 focus:outline-none focus:border-emerald-500 self-start sm:self-auto">
                <option value="">Semua Saluran</option>
                <option value="Selang 1">Selang 1 (Air Bersih)</option>
                <option value="Selang 2">Selang 2 (Pestisida Hama)</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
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
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('grafikKelembapan').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['16 Mar', '17 Mar', '18 Mar', '19 Mar', '20 Mar', '21 Mar', '22 Mar'],
                datasets: [{
                    label: 'Kelembapan Tanah (%)',
                    data: [76, 68, 52, 78, 74, 61, 45],
                    borderColor: '#059669',
                    backgroundColor: 'rgba(16, 185, 129, 0.12)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#059669',
                    pointRadius: 4,
                    tension: 0.35,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        min: 30,
                        max: 100,
                        ticks: {
                            callback: function (value) { return value + '%'; },
                            font: { size: 11 }
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        ticks: { font: { size: 11 } },
                        grid: { display: false }
                    }
                }
            }
        });
    });

    function filterLog() {
        const nilai = document.getElementById('filterSaluran').value;
        const baris = document.querySelectorAll('#tabelLogBody tr');
        baris.forEach(tr => {
            if (nilai === '' || tr.dataset.saluran === nilai) {
                tr.classList.remove('hidden');
            } else {
                tr.classList.add('hidden');
            }
        });
    }

    function tandaiSelesai(btn) {
        btn.outerHTML = '<span class="inline-flex items-center gap-1 font-semibold text-emerald-700">&#10003; Sudah Diterapkan</span>';
    }
</script>
@endpush