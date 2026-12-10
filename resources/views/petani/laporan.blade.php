@extends('petani.layout')

@section('title', 'Laporan & Catatan Penyuluh')

@section('content')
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

            <!-- Kanan: Tombol Cetak PDF & Status Monitoring -->
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-bold shadow-xs transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Cetak / Simpan PDF
                </button>

                <div class="bg-white/15 backdrop-blur-xs border border-white/25 rounded-xl px-4 py-2.5">
                    <span class="block text-[10px] uppercase tracking-wider text-emerald-100 font-bold">Status Perangkat IoT</span>
                    <div class="flex items-center gap-2 mt-0.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                        <span class="text-xs font-bold text-white">Arduino Uno + ESP8266</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Kartu Ringkasan Evaluasi Lahan -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rata-rata Kelembapan (7 Hari)</span>
            <p class="text-2xl font-extrabold text-[#0b9444] mt-1">72%</p>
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

    <!-- 3. Kolom Rekomendasi Penyuluh Pertanian (Diperbesar Penuh) -->
    @php
        $daftarCatatan = $rekomendasiList ?? [];
        $anjuranBelumDiterapkan = collect($daftarCatatan)->where('sudah_diterapkan', false)->count();
    @endphp
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Catatan &amp; Rekomendasi Penyuluh</h2>
                <p class="text-xs text-slate-500 mt-0.5">Anjuran dosis pupuk, evaluasi kondisi tanaman, serta instruksi penanganan hama dari penyuluh lapangan.</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-emerald-100 text-[#0b9444] text-xs font-bold self-start sm:self-auto">
                {{ $anjuranBelumDiterapkan > 0 ? $anjuranBelumDiterapkan . ' Anjuran Aktif' : count($daftarCatatan) . ' Catatan Tersimpan' }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5" id="daftarRekomendasi">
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
                <div class="border {{ $cardClass }} rounded-2xl p-5 sm:p-6 flex flex-col justify-between space-y-4">
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded-md {{ $badgeClass }} text-[11px] font-bold uppercase tracking-wide">
                                {{ $rek['kategori'] }}
                            </span>
                            <span class="text-xs font-medium text-slate-400">{{ $rek['tanggal'] ?? $rek['waktu'] }}</span>
                        </div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900">{{ $rek['target'] }}</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                            {{ $rek['pesan'] }}
                        </p>
                    </div>

                    <div class="pt-3.5 border-t {{ $footerBorder }} flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-slate-800 text-white font-bold text-[10px] flex items-center justify-center">{{ $inisialPenyuluh }}</span>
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

    <!-- 4. Tabel Riwayat Aktivitas Penyiraman & Penyemprotan IoT -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
            <div>
                <h2 class="text-base font-bold text-slate-900">Log Aktivitas Penyiraman &amp; Penyemprotan</h2>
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
<script>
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
</script>
@endpush