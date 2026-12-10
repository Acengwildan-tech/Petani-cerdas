@extends('penyuluh.layout')

@section('title', 'Dashboard Penyuluh')

@section('content')
  @php
    $penyuluhNama = auth()->user()->name ?? 'Ir. Siti Aminah';
    $totalLahan = isset($lahanBinaan) ? count($lahanBinaan) : 3;
    $totalPetani = isset($lahanBinaan) ? collect($lahanBinaan)->pluck('petani')->unique()->count() : 2;
    $lahanKering = isset($lahanBinaan) ? collect($lahanBinaan)->where('kelembapan', '<', 50)->count() : 1;
    $agendaPupuk = isset($lahanBinaan) ? collect($lahanBinaan)->where('pupuk_selesai', false)->count() : 2;
  @endphp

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
    <a href="{{ route('penyuluh.binaan') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs hover:border-emerald-300 transition flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Kelompok Petani Binaan</p>
          <p class="text-3xl font-bold text-slate-900 mt-2">{{ $totalLahan }} Lahan</p>
          <p class="text-xs font-medium text-emerald-600 mt-1">{{ $totalPetani }} Petani Aktif Terdaftar →</p>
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
    </a>

    <!-- Kartu 2 -->
    <a href="{{ route('penyuluh.binaan') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs hover:border-amber-300 transition flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Lahan Kondisi Kering</p>
          <p class="text-3xl font-bold {{ $lahanKering > 0 ? 'text-amber-600' : 'text-emerald-600' }} mt-2">{{ $lahanKering }} Blok</p>
          <p class="text-xs font-medium {{ $lahanKering > 0 ? 'text-amber-600' : 'text-emerald-600' }} mt-1">
            {{ $lahanKering > 0 ? 'Kelembapan < 50% (Perlu Air) →' : 'Semua Lahan Lembap Ideal →' }}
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
    </a>

    <!-- Kartu 3 -->
    <a href="{{ route('penyuluh.riwayat_anjuran') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs hover:border-blue-300 transition flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Agenda Pemupukan Terdekat</p>
          <p class="text-3xl font-bold text-slate-900 mt-2">{{ $agendaPupuk }} Jadwal</p>
          <p class="text-xs font-medium text-blue-600 mt-1">Lihat Riwayat Anjuran →</p>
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
    </a>

  </section>

  <!-- CATATAN PENYULUH TERBARU -->
  <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
      <div>
        <h2 class="text-base sm:text-lg font-bold text-slate-900">Catatan Penyuluh Terbaru</h2>
        <p class="text-xs text-slate-500 mt-0.5">Ringkasan rekomendasi terakhir yang dikirimkan kepada petani binaan.</p>
      </div>
      <div class="flex items-center gap-2 shrink-0">
        <a href="{{ route('penyuluh.riwayat_anjuran', ['buat' => 1]) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition shadow-2xs">
          + Buat Catatan
        </a>
        <a href="{{ route('penyuluh.riwayat_anjuran') }}" class="inline-flex items-center gap-1 px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
          Kelola Semua →
        </a>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @forelse (array_slice($rekomendasiList ?? [], 0, 4) as $rek)
        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-2">
          <div class="flex items-center justify-between gap-2 text-xs">
            <span class="font-semibold text-emerald-700">{{ $rek['target'] }}</span>
            <span class="text-slate-400 shrink-0">{{ $rek['waktu'] }}</span>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-xs font-semibold text-slate-800">{{ $rek['kategori'] }}</span>
            @if ($rek['sudah_diterapkan'] ?? false)
              <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-semibold">&#10003; Sudah Diterapkan</span>
            @endif
          </div>
          <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">{{ $rek['pesan'] }}</p>
        </div>
      @empty
        <div class="col-span-full text-center py-6 text-xs text-slate-400">
          Belum ada catatan penyuluh. Klik "+ Buat Catatan" untuk mengirim anjuran pertama.
        </div>
      @endforelse
    </div>
  </section>
@endsection