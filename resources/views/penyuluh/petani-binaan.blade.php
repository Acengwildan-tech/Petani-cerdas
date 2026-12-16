@extends('penyuluh.layout')

@section('title', 'Petani Binaan')

@section('content')
  @php
    $daftarLahan = $lahanBinaan ?? [
      [
        'id' => 1,
        'petani' => 'Budi Santoso',
        'blok' => 'Blok A',
        'perangkat' => 'Arduino #01',
        'komoditas' => 'Cabai Merah',
        'warna_dot' => 'bg-emerald-500',
        'tgl_tanam' => '10 Mar 2026',
        'fase' => 'Fase Vegetatif (12 Hari)',
        'badge_fase' => 'bg-emerald-50 text-emerald-700',
        'kelembapan' => 45,
        'jadwal_pupuk' => '25 Mar 2026 (NPK)',
        'pupuk_selesai' => false,
        'estimasi_panen' => '10 Jun 2026',
      ],
      [
        'id' => 2,
        'petani' => 'Budi Santoso',
        'blok' => 'Blok B',
        'perangkat' => 'Arduino #02',
        'komoditas' => 'Tomat',
        'warna_dot' => 'bg-blue-500',
        'tgl_tanam' => '01 Feb 2026',
        'fase' => 'Fase Generatif / Buah',
        'badge_fase' => 'bg-blue-50 text-blue-700',
        'kelembapan' => 74,
        'jadwal_pupuk' => 'Selesai (15 Mar)',
        'pupuk_selesai' => true,
        'estimasi_panen' => '20 Apr 2026',
      ],
      [
        'id' => 3,
        'petani' => 'Dedi Supriadi',
        'blok' => 'Blok C',
        'perangkat' => 'Arduino #03',
        'komoditas' => 'Cabai Rawit',
        'warna_dot' => 'bg-emerald-500',
        'tgl_tanam' => '20 Feb 2026',
        'fase' => 'Fase Vegetatif (30 Hari)',
        'badge_fase' => 'bg-emerald-50 text-emerald-700',
        'kelembapan' => 78,
        'jadwal_pupuk' => '27 Mar 2026 (KCL)',
        'pupuk_selesai' => false,
        'estimasi_panen' => '25 Mei 2026',
      ],
    ];

    $totalBlok = count($daftarLahan);
    $blokKering = collect($daftarLahan)->where('kelembapan', '<', 50)->count();
  @endphp

  <!-- HERO BANNER HIJAU (Khusus Halaman Petani Binaan) -->
  <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0F8A3C] to-[#16A34A] text-white p-6 sm:p-8 shadow-sm">
    <svg class="hidden sm:block absolute right-6 top-1/2 -translate-y-1/2 w-44 h-44 text-white/10 pointer-events-none" fill="currentColor" viewBox="0 0 24 24">
      <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66l.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8Z"/>
    </svg>

    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div class="space-y-2 max-w-2xl">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-xs font-medium">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          Direktori Kelompok Tani Binaan
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Daftar Lahan & Petani Binaan 🌱</h1>
        <p class="text-sm text-emerald-50 leading-relaxed">
          Pantau perkembangan fase tanam, status kelembapan tanah real-time dari sensor FC-28, serta berikan catatan rekomendasi perawatan langsung ke petani.
        </p>
      </div>

      <div class="self-start md:self-center bg-white/10 border border-white/20 rounded-xl px-4 py-3 shrink-0">
        <p class="text-[10px] uppercase tracking-wider text-emerald-100 font-semibold">Rekap Lahan Binaan</p>
        <div class="flex items-center gap-2 mt-1">
          <span class="w-2.5 h-2.5 rounded-full {{ $blokKering > 0 ? 'bg-amber-300' : 'bg-emerald-300' }} animate-pulse"></span>
          <span class="text-sm font-semibold">{{ $totalBlok }} Blok ({{ $blokKering }} Perlu Air)</span>
        </div>
      </div>
    </div>
  </section>

  <!-- TABEL PEMANTAUAN LAHAN & KOMODITAS BINAAN -->
  <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
      <div>
        <h2 class="text-lg font-bold text-slate-900">Pemantauan Lahan & Komoditas Petani Binaan</h2>
        <p class="text-xs text-slate-500 mt-0.5">Rekapitulasi data tanam, kelembapan sensor FC-28, serta status fase pertumbuhan lahan binaan.</p>
      </div>
      <div class="w-full sm:w-auto flex items-center gap-2">
        <input id="searchInput" type="text" placeholder="Cari petani / komoditas..." class="w-full sm:w-64 px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500" />
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[780px] text-left border-collapse">
        <thead>
          <tr class="border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
            <th class="py-3 px-3">Petani & Blok Lahan</th>
            <th class="py-3 px-3">Komoditas</th>
            <th class="py-3 px-3">Tgl Tanam & Fase</th>
            <th class="py-3 px-3">Kelembapan Tanah</th>
            <th class="py-3 px-3">Jadwal Pemupukan</th>
            <th class="py-3 px-3">Estimasi Panen</th>
            <th class="py-3 px-3 text-right">Aksi Penyuluh</th>
          </tr>
        </thead>
        <tbody id="lahanTableBody" class="divide-y divide-slate-100 text-sm">
          @foreach ($daftarLahan as $item)
            @php
              $isKering = $item['kelembapan'] < 50;
              $isBasah = $item['kelembapan'] > 80;
              $statusLabel = $isKering ? 'Kering' : ($isBasah ? 'Basah' : 'Ideal');
              $textColor = $isKering ? 'text-amber-600' : ($isBasah ? 'text-blue-600' : 'text-emerald-600');
              $badgeBg = $isKering ? 'bg-amber-50 text-amber-700' : ($isBasah ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700');
              $barBg = $isKering ? 'bg-amber-500' : ($isBasah ? 'bg-blue-500' : 'bg-emerald-500');
            @endphp
            <tr class="hover:bg-slate-50/80 transition">
              <td class="py-3.5 px-3">
                <p class="font-semibold text-slate-800">{{ $item['petani'] }}</p>
                <p class="text-xs text-slate-500">{{ $item['blok'] }} • {{ $item['perangkat'] }}</p>
              </td>
              <td class="py-3.5 px-3">
                <span class="inline-flex items-center gap-1.5 font-medium text-slate-700">
                  <span class="w-2 h-2 rounded-full {{ $item['warna_dot'] }}"></span> {{ $item['komoditas'] }}
                </span>
              </td>
              <td class="py-3.5 px-3">
                <p class="text-xs font-medium text-slate-700">{{ $item['tgl_tanam'] }}</p>
                <span class="inline-block mt-1 px-2 py-0.5 rounded-md {{ $item['badge_fase'] }} text-[11px] font-medium">{{ $item['fase'] }}</span>
              </td>
              <td class="py-3.5 px-3">
                <div class="flex items-center gap-2">
                  <span class="font-bold {{ $textColor }}">{{ $item['kelembapan'] }}%</span>
                  <span class="px-2 py-0.5 rounded-full {{ $badgeBg }} text-[11px] font-medium">{{ $statusLabel }}</span>
                </div>
                <div class="w-24 h-1.5 bg-slate-100 rounded-full mt-1.5 overflow-hidden">
                  <div class="h-full {{ $barBg }} rounded-full" style="width: {{ min($item['kelembapan'], 100) }}%"></div>
                </div>
              </td>
              <td class="py-3.5 px-3">
                <span class="px-2.5 py-1 rounded-md {{ $item['pupuk_selesai'] ? 'bg-slate-100 text-slate-600' : 'bg-amber-50 text-amber-800' }} text-xs font-medium">
                  {{ $item['jadwal_pupuk'] }}
                </span>
              </td>
              <td class="py-3.5 px-3 text-xs font-medium text-slate-700">{{ $item['estimasi_panen'] }}</td>
              <td class="py-3.5 px-3 text-right">
                <a
                  href="{{ route('penyuluh.riwayat_anjuran', ['petani' => $item['petani'], 'lahan' => $item['blok'] . ' - ' . $item['komoditas']]) }}"
                  class="inline-block px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium transition shadow-2xs"
                >
                  + Beri Catatan
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  document.getElementById('searchInput').addEventListener('input', function(e) {
    const keyword = e.target.value.toLowerCase();
    document.querySelectorAll('#lahanTableBody tr').forEach(row => {
      row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
    });
  });
</script>
@endpush