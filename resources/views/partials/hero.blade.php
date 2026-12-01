@php $user = auth()->user(); @endphp
<section class="flex flex-col justify-between gap-5 lg:flex-row lg:items-center rounded-3xl bg-gradient-to-r from-green-700 to-emerald-600 p-8 text-white sm:p-11">
    <div class="min-w-0 max-w-3xl">
        <span class="inline-block rounded-full bg-black/20 px-4 py-1 text-sm">
            @if ($user->role === 'petani') 📍 Lokasi Lahan: Blok A (Cabai Merah)
            @elseif ($user->role === 'penyuluh') 👤 Hak Akses: Penyuluh Pertanian (Supervisor)
            @else ☰ Hak Akses: Administrator Sistem @endif
        </span>
        <h1 class="mt-3 text-3xl font-extrabold sm:text-4xl">
            {{ $user->role === 'admin' ? 'Panel Kontrol Admin Sistem 🛠️' : 'Selamat Datang, '.$user->name.'! '.($user->role === 'petani' ? '👋' : '🌾') }}
        </h1>
        <p class="mt-3 text-green-50">
            @if ($user->role === 'petani') Pantau kelembapan tanah, atur jadwal tanam, dan kelola paket layanan pertanian cerdas Anda.
            @elseif ($user->role === 'penyuluh') Awasi kondisi lahan kelompok petani binaan dan kirimkan anjuran dosis pemupukan atau penanganan hama secara langsung.
            @else Kelola akun pengguna, verifikasi paket langganan petani, konfigurasi perangkat keras IoT, dan basis data. @endif
        </p>
    </div>
    <div class="flex shrink-0 flex-wrap items-center gap-4">
        @if ($user->role === 'petani')
            <a href="#" class="rounded-xl bg-amber-400 px-6 py-3 font-bold text-slate-900">👑 Upgrade Paket</a>
        @endif
        <div class="rounded-xl border border-white/20 bg-black/20 px-5 py-3">
            <p class="text-xs font-bold text-green-200">STATUS PERANGKAT IOT</p>
            <p class="font-bold">● Arduino Uno + ESP8266</p>
        </div>
    </div>
</section>
