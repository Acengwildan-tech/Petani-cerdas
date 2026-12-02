<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Penyuluh Pertanian') - Petani Cerdas</title>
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
    $penyuluhNama = auth()->user()->name ?? 'Ir. Siti Aminah';
    $inisial = collect(explode(' ', $penyuluhNama))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
  @endphp

  <!-- TOP NAVIGATION BAR -->
  <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
      
      <!-- Brand Logo -->
      <a href="{{ route('penyuluh.dashboard') }}" class="flex items-center gap-3">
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

      <!-- Menu Navigasi Tengah (Warna hijau pindah otomatis sesuai route aktif) -->
      <nav class="hidden md:flex items-center gap-2">
        <a href="{{ route('penyuluh.dashboard') }}"
           class="flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm transition {{ request()->routeIs('penyuluh.dashboard') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
          </svg>
          Dashboard
        </a>

        <a href="{{ route('penyuluh.binaan') }}"
           class="flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm transition {{ request()->routeIs('penyuluh.binaan') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          Petani Binaan
        </a>

        <a href="{{ route('penyuluh.riwayat_anjuran') }}"
           class="flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm transition {{ request()->routeIs('penyuluh.riwayat_anjuran') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          Riwayat Anjuran
        </a>
      </nav>

      <!-- Profil & Button Logout Kanan -->
      <div class="flex items-center gap-3">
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
            <button
              type="submit"
              class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-200 hover:border-red-600 text-xs font-semibold transition shadow-2xs cursor-pointer"
            >
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
              </svg>
              Keluar
            </button>
          </form>
        @endif
      </div>

    </div>

    <!-- Menu Navigasi Mobile -->
    <nav class="md:hidden border-t border-slate-100 px-4 py-2 flex items-center justify-around bg-slate-50/70 text-xs">
      <a href="{{ route('penyuluh.dashboard') }}" class="px-2.5 py-1.5 rounded-md {{ request()->routeIs('penyuluh.dashboard') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Dashboard</a>
      <a href="{{ route('penyuluh.binaan') }}" class="px-2.5 py-1.5 rounded-md {{ request()->routeIs('penyuluh.binaan') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Petani Binaan</a>
      <a href="{{ route('penyuluh.riwayat_anjuran') }}" class="px-2.5 py-1.5 rounded-md {{ request()->routeIs('penyuluh.riwayat_anjuran') ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-slate-600' }}">Riwayat Anjuran</a>
    </nav>
  </header>

  <!-- MAIN CONTENT -->
  <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    @if (session('success'))
      <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center justify-between">
        <span>{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="font-bold text-emerald-700">×</button>
      </div>
    @endif

    @yield('content')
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

  @stack('scripts')
</body>
</html>