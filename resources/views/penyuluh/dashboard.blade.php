<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Dashboard Penyuluh Pertanian - Petani Cerdas</title>
  @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  @else
    <script src="https://cdn.tailwindcss.com"></script>
  @endif
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; background-color: #F4F7F6; }
  </style>
</head> 
<body class="text-slate-800 antialiased min-h-screen flex flex-col">

  @php
    // Data fallback otomatis jika Controller belum mengirim variabel
    $penyuluhNama = auth()->user()->name ?? 'Siti Aminah, S.P.';
    $inisial = collect(explode(' ', $penyuluhNama))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');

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

    $daftarRekomendasi = $rekomendasiList ?? [
      [
        'target' => 'Budi Santoso (Blok A - Cabai Merah)',
        'waktu' => 'Hari ini, 08:30',
        'kategori' => 'Anjuran Dosis Pemupukan NPK Susulan',
        'pesan' => 'Kelembapan tanah sempat turun ke 45%. Pastikan penyiraman otomatis mencapai 70% terlebih dahulu sebelum aplikasi pupuk NPK 16-16-16 dengan dosis 10 gram/tanaman pada jadwal 25 Maret.',
      ],
      [
        'target' => 'Budi Santoso (Blok B - Tomat)',
        'waktu' => 'Kemarin',
        'kategori' => 'Saran Pencegahan Hama Fase Generatif',
        'pesan' => 'Tanaman sudah masuk fase berbuah. Lakukan penyemprotan pestisida organik melalui Jalur 2 (Manual) pada sore hari dan pastikan area lahan steril dari warga sebelum menekan saklar.',
      ],
    ];

    $totalLahan = count($daftarLahan);
    $totalPetani = collect($daftarLahan)->pluck('petani')->unique()->count();
    $lahanKering = collect($daftarLahan)->where('kelembapan', '<', 50)->count();
    $agendaPupuk = collect($daftarLahan)->where('pupuk_selesai', false)->count();
  @endphp

  <!-- TOP NAVIGATION BAR -->
  <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
      
      <!-- Brand Logo -->
      <a href="{{ url('/dashboard') }}" class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center text-white shadow-sm">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 21c.5-4.5 2.5-8 7-10M9 18c6.218 0 10.5-3.288 11-12V4h-4.014c-9 0-11.986 4-12 9 0 1 0 3 2 5h3z"/>
          </svg>
        </div>
        <div>
          <div class="flex items-center gap-1 tracking-tight">
            <span class="font-bold text-slate-900 text-base">PETANI</span>
            <span class="font-bold text-emerald-600 text-base">CERDAS</span>
          </div>
          <p class="text-[11px] text-slate-500 -mt-0.5">Sistem Monitoring & Kontrol IoT</p>
        </div>
      </a>

      <!-- Menu Navigasi Tengah -->
      <nav class="hidden md:flex items-center gap-2">
        <a href="{{ url('/dashboard') }}" class="flex items-center gap-2 px-3.5 py-2 rounded-lg bg-emerald-50 text-emerald-700 font-semibold text-sm">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
          </svg>
          Dashboard
        </a>
        <a href="#daftar-binaan" class="flex items-center gap-2 px-3.5 py-2 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium text-sm transition">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          Petani Binaan
        </a>
        <a href="#rekomendasi-section" class="flex items-center gap-2 px-3.5 py-2 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium text-sm transition">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          Rekomendasi & Dosis
        </a>
      </nav>

      <!-- Profil & Logout Kanan -->
      <div class="flex items-center gap-3">
        <button type="button" class="relative p-2 text-slate-500 hover:text-slate-700 rounded-full hover:bg-slate-100 transition" title="Notifikasi Lahan">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
          </svg>
          @if($lahanKering > 0)
            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-amber-500 rounded-full"></span>
          @endif
        </button>

        <div class="flex items-center gap-2.5 pl-3 border-l border-slate-200">
          <div class="w-9 h-9 rounded-full bg-emerald-100 border border-emerald-300 text-emerald-800 font-bold text-xs flex items-center justify-center">
            {{ $inisial }}
          </div>
          <div class="hidden sm:block text-left">
            <p class="text-sm font-semibold text-slate-800 leading-tight">{{ $penyuluhNama }}</p>
            <p class="text-[11px] text-slate-500">Penyuluh Pertanian</p>
          </div>
        </div>

        @if (Route::has('logout'))
          <form method="POST" action="{{ route('logout') }}" class="ml-1">
            @csrf
            <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-medium text-slate-500 hover:text-red-600 hover:bg-red-50 transition" title="Keluar">
              Keluar
            </button>
          </form>
        @endif
      </div>

    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

    <!-- Flash Message Berhasil -->
    @if (session('success'))
      <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center justify-between">
        <span>{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="font-bold text-emerald-700">×</button>
      </div>
    @endif

    <!-- HERO BANNER HIJAU -->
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
            Wilayah Binaan: Kec. Kawali, Kab. Ciamis
          </span>
          <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Selamat Datang, {{ explode(' ', $penyuluhNama)[0] }}! 👋</h1>
          <p class="text-sm text-emerald-50 leading-relaxed">
            Pantau rekapitulasi komoditas, jadwal tanam, serta kondisi kelembapan lahan kelompok tani binaan secara real-time dan berikan rekomendasi perawatan.
          </p>
        </div>

        <div class="self-start md:self-center bg-white/10 border border-white/20 rounded-xl px-4 py-3 shrink-0">
          <p class="text-[10px] uppercase tracking-wider text-emerald-100 font-semibold">Status Monitoring IoT</p>
          <div class="flex items-center gap-2 mt-1">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse"></span>
            <span class="text-sm font-semibold">{{ $totalLahan }} Perangkat Aktif</span>
          </div>
        </div>
      </div>
    </section>

    <!-- 3 KARTU RINGKASAN BINAAN -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-5">
      
      <!-- Kartu 1 -->
      <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col justify-between">
        <div class="flex items-start justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Kelompok Petani Binaan</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $totalLahan }} Lahan</p>
            <p class="text-xs font-medium text-emerald-600 mt-1">{{ $totalPetani }} Petani Aktif Terdaftar</p>
          </div>
          <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
          </div>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
          <span>Komoditas Utama: Cabai & Tomat</span>
          <span class="font-medium text-slate-700">Kawali</span>
        </div>
      </div>

      <!-- Kartu 2 -->
      <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col justify-between">
        <div class="flex items-start justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Lahan Kondisi Kering</p>
            <p class="text-3xl font-bold {{ $lahanKering > 0 ? 'text-amber-600' : 'text-emerald-600' }} mt-2">{{ $lahanKering }} Blok</p>
            <p class="text-xs font-medium {{ $lahanKering > 0 ? 'text-amber-600' : 'text-emerald-600' }} mt-1">
              {{ $lahanKering > 0 ? 'Kelembapan < 50% (Perlu Air)' : 'Semua Lahan Lembap Ideal' }}
            </p>
          </div>
          <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
          </div>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
          <span>Ambang Batas: 50% – 75%</span>
          <span class="text-emerald-600 font-medium">Auto-Siram Siaga</span>
        </div>
      </div>

      <!-- Kartu 3 -->
      <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col justify-between">
        <div class="flex items-start justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Agenda Pemupukan Terdekat</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $agendaPupuk }} Jadwal</p>
            <p class="text-xs font-medium text-blue-600 mt-1">Menunggu Anjuran Dosis</p>
          </div>
          <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
          </div>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
          <span>Terdekat: 25 Maret 2026</span>
          <span class="font-medium text-slate-700">Pupuk NPK</span>
        </div>
      </div>

    </section>

    <!-- TABEL PEMANTAUAN LAHAN & KOMODITAS BINAAN -->
    <section id="daftar-binaan" class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
        <div>
          <h2 class="text-lg font-bold text-slate-900">Pemantauan Lahan & Komoditas Petani Binaan</h2>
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
                  <button
                    type="button"
                    onclick="bukaModalRekomendasi('{{ $item['id'] }}', '{{ $item['petani'] }}', '{{ $item['blok'] }} - {{ $item['komoditas'] }}')"
                    class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium transition shadow-2xs"
                  >
                    + Beri Catatan
                  </button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>

    <!-- RIWAYAT CATATAN & REKOMENDASI PENYULUH -->
    <section id="rekomendasi-section" class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h2 class="text-lg font-bold text-slate-900">Riwayat Catatan & Anjuran Dosis Terkirim</h2>
          <p class="text-xs text-slate-500 mt-0.5">Catatan ini langsung tampil pada halaman Laporan milik masing-masing petani.</p>
        </div>
        <button
          type="button"
          onclick="bukaModalRekomendasi('1', 'Budi Santoso', 'Blok A - Cabai Merah')"
          class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition"
        >
          + Tulis Rekomendasi Baru
        </button>
      </div>

      <div id="listRekomendasi" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach ($daftarRekomendasi as $rek)
          <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50">
            <div class="flex items-center justify-between text-xs mb-1.5">
              <span class="font-semibold text-emerald-700">Untuk: {{ $rek['target'] }}</span>
              <span class="text-slate-400">{{ $rek['waktu'] }}</span>
            </div>
            <p class="text-xs font-semibold text-slate-800 mb-1">{{ $rek['kategori'] }}</p>
            <p class="text-xs text-slate-600 leading-relaxed">{{ $rek['pesan'] }}</p>
          </div>
        @endforeach
      </div>
    </section>

  </main>

  <!-- FOOTER -->
  <footer class="bg-white border-t border-slate-200 mt-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-2">
      <p>© {{ date('Y') }} Petani Cerdas. Sistem Informasi Pertanian Presisi berbasis IoT.</p>
      <div class="flex items-center gap-4">
        <a href="#" class="hover:text-emerald-600">Dokumentasi API</a>
        <span>•</span>
        <a href="#" class="hover:text-emerald-600">Bantuan</a>
      </div>
    </div>
  </footer>

  <!-- MODAL INPUT CATATAN & ANJURAN DOSIS PENYULUH -->
  <div id="modalRekomendasi" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-base font-bold text-slate-900">Kirim Catatan & Rekomendasi</h3>
        <button type="button" onclick="tutupModal()" class="text-slate-400 hover:text-slate-600 text-lg font-bold">×</button>
      </div>

      <form id="formRekomendasi" method="POST" action="{{ Route::has('rekomendasi.store') ? route('rekomendasi.store') : '#' }}" class="space-y-4">
        @csrf
        <input type="hidden" name="lahan_id" id="inputLahanId" value="1">

        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Petani & Lahan Tujuan</label>
          <input id="inputTarget" name="target" type="text" readonly class="w-full px-3 py-2 text-xs bg-slate-100 border border-slate-200 rounded-lg text-slate-700 font-medium" />
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Rekomendasi</label>
          <select id="inputKategori" name="kategori" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-500">
            <option value="Anjuran Dosis Pemupukan">Anjuran Dosis Pemupukan</option>
            <option value="Saran Penanganan Hama & Pestisida">Saran Penanganan Hama & Pestisida</option>
            <option value="Evaluasi Kelembapan & Penyiraman">Evaluasi Kelembapan & Penyiraman</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Isi Catatan / Dosis Perawatan</label>
          <textarea id="inputPesan" name="pesan" rows="4" required placeholder="Tuliskan rekomendasi dosis pupuk, saran penyiraman, atau penanganan hama..." class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-500"></textarea>
        </div>

        <div class="flex items-center justify-end gap-2 pt-2">
          <button type="button" onclick="tutupModal()" class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-medium text-slate-600 hover:bg-slate-50">
            Batal
          </button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
            Kirim ke Petani
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const modal = document.getElementById('modalRekomendasi');
    const inputTarget = document.getElementById('inputTarget');
    const inputLahanId = document.getElementById('inputLahanId');
    const hasBackendRoute = {{ Route::has('rekomendasi.store') ? 'true' : 'false' }};

    function bukaModalRekomendasi(lahanId, namaPetani, blokLahan) {
      inputLahanId.value = lahanId;
      inputTarget.value = `${namaPetani} (${blokLahan})`;
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function tutupModal() {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    // Jika route 'rekomendasi.store' belum dibuat di routes/web.php, simulasi langsung di UI
    document.getElementById('formRekomendasi').addEventListener('submit', function(e) {
      if (!hasBackendRoute) {
        e.preventDefault();
        const target = inputTarget.value;
        const kategori = document.getElementById('inputKategori').value;
        const pesan = document.getElementById('inputPesan').value;

        const card = document.createElement('div');
        card.className = 'p-4 rounded-xl border border-emerald-200 bg-emerald-50/40';
        card.innerHTML = `
          <div class="flex items-center justify-between text-xs mb-1.5">
            <span class="font-semibold text-emerald-700">Untuk: ${target}</span>
            <span class="text-emerald-600 font-medium">Baru saja</span>
          </div>
          <p class="text-xs font-semibold text-slate-800 mb-1">${kategori}</p>
          <p class="text-xs text-slate-600 leading-relaxed">${pesan}</p>
        `;

        document.getElementById('listRekomendasi').prepend(card);
        document.getElementById('inputPesan').value = '';
        tutupModal();
      }
    });

    document.getElementById('searchInput').addEventListener('input', function(e) {
      const keyword = e.target.value.toLowerCase();
      document.querySelectorAll('#lahanTableBody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
      });
    });
  </script>

</body>
</html>