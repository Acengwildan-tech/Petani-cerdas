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
    $daftarKomoditas = collect($daftarLahan)
      ->pluck('komoditas')
      ->filter()
      ->unique(fn ($kom) => strtolower($kom))
      ->sort()
      ->values();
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
  <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
    <!-- Header Judul -->
    <div class="px-6 pt-6 pb-4">
      <h2 class="text-lg font-bold text-slate-900">Pemantauan Lahan & Komoditas Petani Binaan</h2>
      <p class="text-xs text-slate-500 mt-0.5">Rekapitulasi data tanam, kelembapan sensor FC-28, serta status fase pertumbuhan lahan binaan.</p>
    </div>

    <!-- Toolbar Pencarian & Filter (Rata Kiri di Atas Tabel) -->
    <div class="px-6 py-3.5 bg-slate-50/70 border-y border-slate-200/80 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
      <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2.5 w-full lg:w-auto">
        <!-- Input Cari + Ikon + Tombol Hapus -->
        <div class="relative w-full sm:w-80">
          <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z"/>
          </svg>
          <input
            id="searchInput"
            type="text"
            autocomplete="off"
            aria-label="Cari petani, blok lahan, Arduino, atau komoditas"
            placeholder="Cari petani, blok, Arduino, atau komoditas..."
            class="w-full pl-9 pr-8 py-2 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition"
          />
          <button
            id="clearSearchBtn"
            type="button"
            aria-label="Hapus kata kunci pencarian"
            class="hidden absolute right-2 top-1/2 -translate-y-1/2 p-0.5 rounded-full text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition"
          >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
            </svg>
          </button>
        </div>

        <!-- Filter Status Kelembapan -->
        <select
          id="statusFilter"
          aria-label="Filter status kelembapan"
          class="w-full sm:w-auto px-3 py-2 text-xs bg-white border border-slate-200 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition"
        >
          <option value="">Semua Status</option>
          <option value="kering">Kering (Perlu Air)</option>
          <option value="ideal">Ideal</option>
          <option value="basah">Basah</option>
        </select>

        <!-- Filter Komoditas (Otomatis dari Data Lahan) -->
        <select
          id="komoditasFilter"
          aria-label="Filter komoditas"
          class="w-full sm:w-auto px-3 py-2 text-xs bg-white border border-slate-200 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition"
        >
          <option value="">Semua Komoditas</option>
          @foreach ($daftarKomoditas as $komoditas)
            <option value="{{ strtolower($komoditas) }}">
              {{ ucwords(str_replace('_', ' ', $komoditas)) }}
            </option>
          @endforeach
        </select>

        <!-- Tombol Reset Filter (Muncul Saat Ada Filter Aktif) -->
        <button
          id="resetFilterBtn"
          type="button"
          class="hidden px-3 py-2 text-xs font-medium text-slate-600 hover:text-slate-900 bg-white hover:bg-slate-100 border border-slate-200 rounded-lg transition"
        >
          Reset
        </button>
      </div>

      <!-- Info Jumlah Hasil -->
      <p class="text-xs text-slate-500 shrink-0">
        Menampilkan <span id="visibleCount" class="font-semibold text-slate-800">{{ $totalBlok }}</span> dari {{ $totalBlok }} blok lahan
      </p>
    </div>

    <!-- Tabel Data -->
    <div class="px-6 pt-2 pb-5">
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
                $statusKey = $isKering ? 'kering' : ($isBasah ? 'basah' : 'ideal');
                $statusLabel = $isKering ? 'Kering' : ($isBasah ? 'Basah' : 'Ideal');
                $textColor = $isKering ? 'text-amber-600' : ($isBasah ? 'text-blue-600' : 'text-emerald-600');
                $badgeBg = $isKering ? 'bg-amber-50 text-amber-700' : ($isBasah ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700');
                $barBg = $isKering ? 'bg-amber-500' : ($isBasah ? 'bg-blue-500' : 'bg-emerald-500');
                $komoditasRaw = $item['komoditas'] ?? '';
                $searchIndex = strtolower(
                  ($item['petani'] ?? '') . ' ' .
                  ($item['blok'] ?? '') . ' ' .
                  ($item['perangkat'] ?? '') . ' ' .
                  $komoditasRaw . ' ' .
                  str_replace('_', ' ', $komoditasRaw) . ' ' .
                  ($item['fase'] ?? '') . ' ' .
                  ($item['jadwal_pupuk'] ?? '')
                );
              @endphp
              <tr
                class="hover:bg-slate-50/80 transition"
                data-search="{{ $searchIndex }}"
                data-status="{{ $statusKey }}"
                data-komoditas="{{ strtolower($komoditasRaw) }}"
              >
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

            <!-- Tampilan Saat Data Kosong / Hasil Pencarian Tidak Ada -->
            <tr id="emptyStateRow" class="{{ $totalBlok === 0 ? '' : 'hidden' }}">
              <td colspan="7" class="py-10 px-4 text-center">
                <div class="flex flex-col items-center">
                  <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-2.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z"/>
                    </svg>
                  </div>
                  <p id="emptyStateText" class="text-sm font-semibold text-slate-700">
                    {{ $totalBlok === 0 ? 'Belum ada data lahan binaan.' : 'Data petani atau blok lahan tidak ditemukan.' }}
                  </p>
                  <p id="emptyStateSub" class="text-xs text-slate-500 mt-1">
                    {{ $totalBlok === 0 ? 'Data lahan milik petani binaan akan otomatis tampil di sini.' : 'Coba ubah kata kunci pencarian atau pilih ulang filter.' }}
                  </p>
                  <button
                    id="emptyResetBtn"
                    type="button"
                    class="{{ $totalBlok === 0 ? 'hidden' : '' }} mt-3 px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition"
                  >
                    Reset Pencarian
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
@vite(['resources/js/penyuluh-binaan.js'])
@endpush