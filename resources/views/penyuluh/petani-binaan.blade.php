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
  @endphp

  <!-- TABEL PEMANTAUAN LAHAN & KOMODITAS BINAAN -->
  <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
      <div>
        <h1 class="text-lg font-bold text-slate-900">Pemantauan Lahan & Komoditas Petani Binaan</h1>
        <p class="text-xs text-slate-500 mt-0.5">Rekapitulasi data tanam, kelembapan sensor FC-28, serta status fase pertumbuhan lahan binaan.</p>
      </div>
      <div class="flex items-center gap-2">
        <input id="searchInput" type="text" placeholder="Cari petani / komoditas..." class="px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500" />
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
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