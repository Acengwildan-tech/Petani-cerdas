@php
    $user = auth()->user();
    $menus = [
        'petani' => [
            ['petani.dashboard', 'Dashboard', false],
            ['petani.jadwal', 'Jadwal Tani', false],
            ['petani.iot', 'Kontrol IoT', $user->plan !== 'iot'],
            ['petani.laporan', 'Laporan & Grafik', $user->plan === 'free'],
            ['petani.paket', 'Paket Langganan', false],
        ],
        'penyuluh' => [
            ['penyuluh.dashboard', 'Monitoring Petani', false],
            ['penyuluh.rekomendasi', 'Kirim Rekomendasi', false],
            ['penyuluh.riwayat', 'Riwayat Anjuran', false],
        ],
        'admin' => [
            ['admin.dashboard', 'Pengguna & Langganan', false],
            ['admin.hardware', 'Hardware IoT', false],
            ['admin.database', 'Log & Database', false],
        ],
    ];
    $roles = ['petani' => 'Petani Mandiri', 'penyuluh' => 'Penyuluh Pertanian', 'admin' => 'Administrator'];
    $plans = ['free' => 'Gratis (Trial Dasar)', 'basic' => 'Premium Basic', 'pro' => 'Premium Pro', 'iot' => 'Premium IoT'];
    $initials = collect(explode(' ', $user->name))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('');
@endphp
<header class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-8">
        <a href="{{ route($user->role.'.dashboard') }}" class="flex items-center gap-3">
            <span class="grid size-11 place-items-center rounded-xl bg-emerald-600 text-xl">🌿</span>
            <span>
                <span class="block font-extrabold">PETANI <span class="text-emerald-600">CERDAS</span></span>
                <span class="block text-xs text-slate-500">Sistem Monitoring &amp; Kontrol IoT</span>
            </span>
        </a>
        <nav class="order-last flex w-full flex-wrap gap-1 text-sm font-medium xl:order-none xl:w-auto">
            @foreach ($menus[$user->role] as [$route, $label, $locked])
                <a href="{{ Route::has($route) ? route($route) : '#' }}" class="rounded-xl px-3 py-2 {{ request()->routeIs($route) ? 'bg-emerald-50 font-bold text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ $label }} @if ($locked)<span class="text-xs">🔒</span>@endif
                </a>
            @endforeach
        </nav>
        <div class="flex items-center gap-3">
            <span class="grid size-10 place-items-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-700">{{ $initials }}</span>
            <span class="text-xs">
                <span class="block text-sm font-bold">{{ $user->name }}</span>
                <span class="text-slate-500">{{ $roles[$user->role] }}</span>
                @if ($user->role === 'petani')
                    <span class="block text-emerald-700">Paket: {{ $plans[$user->plan] }}</span>
                @endif
            </span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-sm font-bold text-red-600">Keluar</button>
            </form>
        </div>
    </div>
</header>
