<!DOCTYPE html>
<html lang="id" style="overflow-y: scroll;">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Dashboard Admin - Petani Cerdas</title>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

@vite(['resources/css/app.css', 'resources/css/admin-dashboard.css', 'resources/js/admin-dashboard.js'])
</head>

<body>

@php
    $halaman = request('halaman', 'pengguna');
    $adminNama = Auth::user()->name ?? 'Admin Sistem';
    $adminInisial = collect(explode(' ', $adminNama))
        ->filter()
        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<!-- NAVBAR -->
<header class="navbar">
    <div class="navbar-inner">

        <a href="{{ route('admin.dashboard') }}" class="brand">
            <img
                src="{{ asset('images/logo-petani-cerdas.png') }}"
                alt="Logo Petani Cerdas"
                class="brand-logo"
            >

            <div class="brand-text">
                <div class="brand-title">
                    <span class="brand-petani">PETANI</span>
                    <span class="brand-cerdas">CERDAS</span>
                </div>
                <span class="brand-subtitle">Sistem Monitoring & Kontrol IoT</span>
            </div>
        </a>

        <nav class="nav-menu">
            <a href="?halaman=pengguna"
               class="{{ $halaman === 'pengguna' ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Pengguna &amp; Langganan
            </a>

            <a href="?halaman=hardware"
               class="{{ $halaman === 'hardware' ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                </svg>
                Hardware IoT
            </a>

            <a href="?halaman=log"
               class="{{ $halaman === 'log' ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <ellipse cx="12" cy="5" rx="9" ry="3"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5v14c0 1.66 4.03 3 9 3s9-1.34 9-3V5M3 12c0 1.66 4.03 3 9 3s9-1.34 9-3"/>
                </svg>
                Pemeliharaan Sistem
                @if (($pendingProblemsCount ?? 0) > 0)
                    <span class="nav-message-badge" aria-label="{{ $pendingProblemsCount }} pesan baru">
                        {{ $pendingProblemsCount }} Baru
                    </span>
                @endif
            </a>
        </nav>

        <div class="admin">
            @php
                $adminNotifItems = $roleNotifications ?? [];
                $adminNotifUnread = (int) ($unreadNotificationCount ?? 0);
            @endphp
            <div
                class="notif-wrapper"
                id="adminNotifWrapper"
                data-read-url="{{ route('admin.notifikasi.read') }}"
                data-read-all-url="{{ route('admin.notifikasi.read-all') }}"
            >
                <button
                    type="button"
                    class="notif-btn"
                    id="adminNotifButton"
                    onclick="toggleAdminNotifications()"
                    aria-expanded="false"
                    aria-controls="adminDashboardNotifDropdown"
                    title="Notifikasi"
                >
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span id="adminNotifBadge" class="notif-badge-count {{ $adminNotifUnread > 0 ? '' : 'hidden' }}">
                        {{ $adminNotifUnread > 9 ? '9+' : $adminNotifUnread }}
                    </span>
                </button>

                <div id="adminDashboardNotifDropdown" class="notif-dropdown hidden">
                    <div class="notif-dropdown-header">
                        <div class="notif-dropdown-title">
                            <span>Notifikasi</span>
                            <span id="adminNotifHeaderUnread" class="notif-header-unread {{ $adminNotifUnread > 0 ? '' : 'hidden' }}">
                                {{ $adminNotifUnread }} baru
                            </span>
                        </div>
                        <button
                            type="button"
                            id="adminMarkAllNotifBtn"
                            class="notif-mark-all {{ $adminNotifUnread > 0 ? '' : 'hidden' }}"
                            onclick="markAllAdminNotificationsRead()"
                        >
                            Tandai semua dibaca
                        </button>
                    </div>

                    <div class="notif-tabs">
                        <button type="button" id="adminTabAll" class="notif-tab active" onclick="filterAdminNotifications('all')">
                            Semua ({{ count($adminNotifItems) }})
                        </button>
                        <button type="button" id="adminTabUnread" class="notif-tab" onclick="filterAdminNotifications('unread')">
                            Belum Dibaca (<span id="adminTabUnreadCount">{{ $adminNotifUnread }}</span>)
                        </button>
                    </div>

                    <div id="adminNotifList" class="notif-list">
                        @foreach($adminNotifItems as $item)
                            @php
                                $isUnread = ! ($item['is_read'] ?? false);
                                $type = $item['type'] ?? 'user';
                            @endphp
                            <div
                                class="notif-item {{ $isUnread ? 'unread' : '' }}"
                                data-notif-key="{{ $item['key'] }}"
                                data-notif-read="{{ $isUnread ? 'false' : 'true' }}"
                                data-notif-url="{{ $item['url'] }}"
                                onclick="openAdminNotification(this)"
                            >
                                <div class="notif-item-row">
                                    <div class="notif-item-icon type-{{ $type }}">
                                        @if($type === 'user')
                                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                        @elseif($type === 'paket_urgent' || $type === 'paket')
                                            <svg width="15" height="15" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        @else
                                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="notif-item-body">
                                        <div class="notif-item-meta">
                                            <span class="notif-item-badge type-{{ $type }}">{{ $item['badge'] ?? 'Info' }}</span>
                                            <span class="notif-item-time">
                                                <span>{{ $item['time'] ?? '' }}</span>
                                                <span class="notif-item-dot {{ $isUnread ? '' : 'hidden' }}"></span>
                                            </span>
                                        </div>
                                        <p class="notif-item-title">{{ $item['title'] }}</p>
                                        <p class="notif-item-message">{{ $item['message'] }}</p>
                                        @if($isUnread)
                                            <button
                                                type="button"
                                                class="notif-read-btn"
                                                onclick="event.stopPropagation(); markSingleAdminNotificationRead(this.closest('.notif-item'))"
                                            >
                                                Tandai dibaca
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div id="adminNotifEmptyState" class="notif-empty {{ count($adminNotifItems) > 0 ? 'hidden' : '' }}">
                            <strong>Tidak ada notifikasi</strong>
                            <span>Semua aktivitas pengguna dan sistem sudah terbaca.</span>
                        </div>
                    </div>

                    <div class="notif-dropdown-footer">
                        <a href="?halaman=pengguna">Kelola Pengguna</a>
                        <a href="?halaman=log" class="primary">Pesan Problem IoT →</a>
                    </div>
                </div>
            </div>

            <div class="admin-profile">
                <div class="admin-avatar">{{ $adminInisial ?: 'AS' }}</div>

                <div class="admin-info">
                    <strong>{{ $adminNama }}</strong>
                    <span class="role-badge">Administrator</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" style="margin-left: 2px;">
                @csrf

                <button type="submit" class="logout">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>

    </div>

    <!-- Menu Navigasi Mobile -->
    <nav class="mobile-nav">
        <a href="?halaman=pengguna" class="{{ $halaman === 'pengguna' ? 'active' : '' }}">Pengguna &amp; Langganan</a>
        <a href="?halaman=hardware" class="{{ $halaman === 'hardware' ? 'active' : '' }}">Hardware IoT</a>
        <a href="?halaman=log" class="{{ $halaman === 'log' ? 'active' : '' }}">
            Pesan Problem IoT
            @if (($pendingProblemsCount ?? 0) > 0)
                <span class="nav-message-badge" aria-label="{{ $pendingProblemsCount }} pesan baru">
                    {{ $pendingProblemsCount }} Baru
                </span>
            @endif
        </a>
    </nav>
</header>


<!-- KONTEN UTAMA -->
<main class="container">

    <!-- HERO -->
    <section class="hero">
        <svg class="hero-watermark" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66l.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8Z"/>
        </svg>

        <div class="hero-inner">
            <div class="hero-content">
                <span class="access-label">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Hak Akses: Administrator Sistem
                </span>

                <h1>Panel Kontrol Admin Sistem</h1>

                <p>
                    Kelola akun pengguna, verifikasi paket langganan petani,
                    konfigurasi perangkat keras IoT, dan basis data.
                </p>
            </div>

            <div class="iot-status">
                <span class="iot-status-label">Status Perangkat IoT</span>
                <div class="iot-status-row">
                    <span class="iot-pulse-dot"></span>
                    <strong>ESP8266</strong>
                </div>
            </div>
        </div>
    </section>


    <!-- HALAMAN 1: PENGGUNA -->
    @if($halaman === 'pengguna')

    <section class="content-box">

        @if(session('success'))
            <div class="alert-banner alert-success">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert-banner alert-error">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @php
            $daftarPengguna = $users ?? \App\Models\User::orderBy('id')->get();
            $jumlahPengguna = $daftarPengguna->count();
        @endphp

        <div class="management-header">

            <div>
                <h2>Manajemen Akun Pengguna & Verifikasi Langganan</h2>

                <p>
                    Kelola hak akses akun Petani, Penyuluh Pertanian,
                    serta atur paket langganan aktif petani.
                </p>
            </div>

            <button type="button" class="add-button" onclick="openAddAccountModal()">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/>
                </svg>
                Tambah Akun Baru
            </button>

        </div>

        <div class="user-search-toolbar">
            <div class="user-search-field">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z"/>
                </svg>
                <input
                    id="adminUserSearch"
                    class="user-search-input"
                    type="search"
                    autocomplete="off"
                    aria-label="Cari nama, username, peran, paket, atau status pengguna"
                    placeholder="Cari nama, username, peran, paket..."
                >
                <button
                    id="adminUserSearchClear"
                    class="user-search-clear user-search-control-hidden"
                    type="button"
                    aria-label="Hapus kata kunci pencarian"
                >
                    &times;
                </button>
            </div>
            <div class="user-search-summary">
                <button id="adminUserSearchReset" class="user-search-reset user-search-control-hidden" type="button">
                    Reset
                </button>
                <span aria-live="polite">
                    Menampilkan <strong id="adminUserVisibleCount">{{ $jumlahPengguna }}</strong> dari {{ $jumlahPengguna }} akun
                </span>
            </div>
        </div>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>NAMA & USERNAME</th>
                        <th>PERAN (ROLE)</th>
                        <th>PAKET LANGGANAN</th>
                        <th>STATUS AKUN</th>
                        <th class="text-right">AKSI</th>
                    </tr>
                </thead>

                <tbody id="adminUsersTableBody">
                    @forelse($daftarPengguna as $user)
                        @php
                            $roleLabel = match ($user->role) {
                                'admin' => 'admin',
                                'penyuluh' => 'Penyuluh Pertanian',
                                default => 'Petani Mandiri',
                            };
                            $planLabel = match ($user->plan) {
                                'free' => 'Gratis Trial',
                                'basic' => 'Premium Basic',
                                'pro' => 'Pro',
                                'iot' => 'Premium IoT',
                                default => $user->plan ?? '',
                            };
                        @endphp
                        <tr data-search="{{ strtolower($user->name . ' ' . ($user->username ?? '') . ' ' . ($user->email ?? '') . ' ' . $roleLabel . ' ' . $user->role . ' ' . $planLabel . ' ' . ($user->plan ?? '') . ' ' . $user->status) }}">
                            <td>
                                <div class="user">
                                    <strong>{{ $user->name }}</strong>
                                    <small>
                                        user: {{ $user->username }}
                                    </small>
                                </div>
                            </td>

                            <td>{{ $roleLabel }}</td>

                            <td>
                                @if($user->role === 'petani')
                                    <form action="{{ route('admin.users.update-plan', $user) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="plan" class="package-select" onchange="this.form.submit()">
                                            <option value="free" {{ $user->plan === 'free' ? 'selected' : '' }}>Gratis (Trial)</option>
                                            <option value="basic" {{ $user->plan === 'basic' ? 'selected' : '' }}>Premium Basic</option>
                                            <option value="iot" {{ $user->plan === 'iot' ? 'selected' : '' }}>Premium IoT</option>
                                        </select>
                                    </form>
                                    @if($user->plan === 'free')
                                        <small style="display: block; margin-top: 4px; font-size: 10px; color: {{ $user->isTrialExpired() ? '#dc2626' : '#64748b' }};">
                                            {{ $user->isTrialExpired() ? 'Trial habis' : 'Trial: ' . $user->trialDaysRemaining() . ' hari lagi' }}
                                        </small>
                                    @elseif($user->plan_expires_at)
                                        @php
                                            $sisaHariPaket = max(0, (int) now()->startOfDay()->diffInDays($user->plan_expires_at->copy()->startOfDay(), false));
                                        @endphp
                                        <small style="display: block; margin-top: 4px; font-size: 10px; color: {{ $sisaHariPaket <= 3 ? '#dc2626' : '#047857' }};">
                                            Berlaku s/d {{ $user->plan_expires_at->format('d M Y') }} ({{ $sisaHariPaket }} hari lagi)
                                        </small>
                                    @endif
                                @else
                                    <span class="internal">Akses Internal</span>
                                @endif
                            </td>

                            <td>
                                <span class="status {{ $user->status !== 'Aktif' ? 'inactive' : '' }}">
                                    {{ $user->status }}
                                </span>
                            </td>

                            <td class="text-right">
                                @if($user->id === Auth::id())
                                    <span class="main-account">Utama</span>
                                @else
                                    <form
                                        action="{{ route('admin.users.destroy', $user) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus akun {{ addslashes($user->name) }}?')"
                                        style="display: inline;"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #8492a2; padding: 28px;">
                                Belum ada akun pengguna terdaftar.
                            </td>
                        </tr>
                    @endforelse

                    <tr id="adminUserSearchEmpty" class="user-search-hidden">
                        <td colspan="5" class="user-search-empty">
                            Pengguna tidak ditemukan. Ubah kata kunci pencarian atau
                            <button id="adminUserSearchEmptyReset" type="button">reset pencarian</button>.
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

    </section>


    <!-- HALAMAN 2: HARDWARE -->
    @elseif($halaman === 'hardware')

    <!-- DAFTAR KODE IOT PETANI (PREMIUM AKTIF) -->
    <section class="content-box">
        <div class="management-header" style="margin-bottom: 18px;">
            <div>
                <h2>Daftar Kode IoT Petani (Premium Aktif)</h2>
                <p>Hanya menampilkan kode perangkat dengan masa aktif 1 bulan yang masih berlaku dan paket Premium IoT aktif.</p>
            </div>
        </div>

        <form action="{{ route('admin.iot.store') }}" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; align-items: end; margin-bottom: 22px; background: #f8fafc; padding: 16px; border-radius: 12px; border: 1px solid #e2e8f0;">
            @csrf
            <div class="form-group" style="margin-bottom: 0;">
                <label for="gen_user_id">Tautkan ke Petani (Opsional)</label>
                <select id="gen_user_id" name="user_id">
                    <option value="">-- Belum Ditautkan --</option>
                    @foreach($petaniList ?? [] as $p)
                        <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->username }})</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="add-button" style="height: 42px;">
                + Tambah / Generate Kode IoT
            </button>
        </form>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>NAMA PETANI</th>
                        <th>KODE PERANGKAT IOT</th>
                        <th>STATUS TAUTAN</th>
                        <th>BERLAKU SAMPAI</th>
                        <th class="text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activeIotDevices ?? [] as $dev)
                        <tr>
                            <td>
                                @if($dev->user)
                                    <div class="user">
                                        <strong>{{ $dev->user->name }}</strong>
                                        <small>{{ $dev->user->username }}</small>
                                    </div>
                                @else
                                    <span class="internal">Belum diklaim petani</span>
                                @endif
                            </td>
                            <td>
                                <strong style="color: #047857; font-size: 13px;">{{ $dev->device_id }}</strong>
                            </td>
                            <td>
                                @if($dev->user_id)
                                    <span class="status">Aktif / Tertaut</span>
                                @else
                                    <span class="status" style="background: #fef3c7; color: #92400e;">Belum Ditautkan</span>
                                @endif
                            </td>
                            <td>
                                @if($dev->expires_at)
                                    <div class="user">
                                        <strong>{{ $dev->expires_at->format('d M Y') }}</strong>
                                        <small>{{ max(0, (int) now()->startOfDay()->diffInDays($dev->expires_at->copy()->startOfDay(), false)) }} hari tersisa</small>
                                    </div>
                                @else
                                    <span class="internal">Tidak terbatas</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <form action="{{ route('admin.iot.destroy', $dev) }}" method="POST" onsubmit="return confirm('Hapus kode perangkat {{ $dev->device_id }}?')" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #8492a2; padding: 24px;">
                                Belum ada kode perangkat IoT aktif. Klik "+ Tambah / Generate Kode IoT" untuk membuat kode baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>


    <!-- PESAN PROBLEM IOT DARI PETANI (DI HALAMAN HARDWARE IOT) -->

    @php
        $problems = $iotProblems ?? (\Illuminate\Support\Facades\Schema::hasTable('iot_problems')
            ? \App\Models\IotProblem::with('user')->latest('created_at')->get()
            : collect());
        $menungguCount = $problems->where('status', 'Menunggu')->count();
        $diprosesCount = $problems->where('status', 'Diproses')->count();
        $selesaiCount = $problems->where('status', 'Selesai')->count();
    @endphp

    <section class="content-box">

        @if(session('success'))
            <div class="alert-banner alert-success">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert-banner alert-error">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="problem-header">
            <div>
                <h2>Pesan Problem IoT dari Petani</h2>
                <p class="description" style="margin-bottom: 0;">
                    Terima laporan kendala sensor, mikrokontroler, relay, maupun jaringan IoT dari petani dan kirimkan tanggapan penanganan.
                </p>
                <div class="problem-stats">
                    <span class="problem-stat-pill">Total: {{ $problems->count() }}</span>
                    <span class="problem-stat-pill pending">Menunggu: {{ $menungguCount }}</span>
                    <span class="problem-stat-pill processing">Diproses: {{ $diprosesCount }}</span>
                    <span class="problem-stat-pill done">Selesai: {{ $selesaiCount }}</span>
                </div>
            </div>

            <div class="problem-filters">
                <button type="button" class="problem-filter-btn active" onclick="filterDashboardProblems('Semua', this)">Semua</button>
                <button type="button" class="problem-filter-btn" onclick="filterDashboardProblems('Menunggu', this)">Menunggu</button>
                <button type="button" class="problem-filter-btn" onclick="filterDashboardProblems('Diproses', this)">Diproses</button>
                <button type="button" class="problem-filter-btn" onclick="filterDashboardProblems('Selesai', this)">Selesai</button>
            </div>
        </div>

        <div id="dashboardProblemList" class="problem-list">
            @forelse($problems as $problem)
                <div class="problem-card" data-status="{{ $problem->status }}">
                    <div class="problem-card-top">
                        <div>
                            <div class="problem-card-title">
                                <span class="problem-status-badge {{ $problem->status }}">{{ $problem->status }}</span>
                                <strong>{{ $problem->kategori }}</strong>
                            </div>
                            <p class="problem-meta">
                                Dari: <strong>{{ $problem->user->name ?? 'Petani' }}</strong>
                                ({{ $problem->user->email ?? $problem->user->username ?? '-' }})
                                &bull; Perangkat: <strong>{{ $problem->perangkat ?? '-' }}</strong>
                                &bull; Lahan: <strong>{{ $problem->lokasi_lahan ?? '-' }}</strong>
                            </p>
                        </div>
                        <span class="problem-time">
                            {{ $problem->created_at?->format('d M Y, H:i') }} ({{ $problem->created_at?->diffForHumans() }})
                        </span>
                    </div>

                    <div class="problem-message">{{ $problem->pesan }}</div>

                    <div class="problem-actions">
                        <form method="POST" action="{{ route('admin.iot-problems.update', $problem) }}" class="problem-update-form">
                            @csrf
                            @method('PATCH')

                            <div class="problem-field">
                                <label>Status Penanganan</label>
                                <select name="status">
                                    <option value="Menunggu" {{ $problem->status === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="Diproses" {{ $problem->status === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="Selesai" {{ $problem->status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>

                            <div class="problem-field">
                                <label>Catatan / Tanggapan Admin</label>
                                <input
                                    type="text"
                                    name="catatan_admin"
                                    value="{{ $problem->catatan_admin }}"
                                    placeholder="Tulis tanggapan atau langkah perbaikan untuk petani..."
                                >
                            </div>

                            <button type="submit" class="problem-save-btn">Simpan</button>
                        </form>

                        <form method="POST" action="{{ route('admin.iot-problems.destroy', $problem) }}" onsubmit="return confirm('Hapus laporan masalah IoT ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="problem-delete-btn">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="problem-empty">
                    Belum ada pesan masalah IoT yang dikirim oleh petani.
                </div>
            @endforelse
        </div>

    </section>

    <!-- HALAMAN 3: PEMELIHARAAN SISTEM -->
    @elseif($halaman === 'log')

    @include('admin.partials.database-maintenance-dashboard')

    @endif

</main>


<!-- MODAL TAMBAH AKUN BARU -->
@php
    $hasAddAccountError = $errors->hasAny(['name', 'username', 'email', 'password', 'role', 'plan']);
@endphp
<div
    id="addAccountModal"
    class="modal-overlay {{ $hasAddAccountError ? 'active' : '' }}"
    onclick="closeModalOnBackdrop(event)"
>
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="addAccountModalTitle">
        <div class="modal-header">
            <div>
                <h3 id="addAccountModalTitle">Tambah Akun Baru</h3>
                <p>Buat akun Petani, Penyuluh Pertanian, atau Administrator baru.</p>
            </div>
            <button type="button" class="modal-close" onclick="closeAddAccountModal()" aria-label="Tutup">&times;</button>
        </div>

        @if($hasAddAccountError)
            <div class="alert-banner alert-error" style="margin-bottom: 16px;">
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="account_name">Nama Lengkap</label>
                <input
                    type="text"
                    id="account_name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Dedi Supriadi"
                    required
                >
            </div>

            <div class="form-group">
                <label for="account_username">Username</label>
                <input
                    type="text"
                    id="account_username"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="Contoh: dedi atau dedi@petanicerdas.id"
                    required
                >
                <span class="field-hint">Digunakan untuk login (tanpa spasi).</span>
            </div>

            <div class="form-group">
                <label for="account_email">Email (Opsional)</label>
                <input
                    type="email"
                    id="account_email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Contoh: dedi@petanicerdas.id"
                >
            </div>

            <div class="form-group">
                <label for="account_password">Password</label>
                <div class="password-wrapper">
                    <input
                        type="password"
                        id="account_password"
                        name="password"
                        placeholder="Minimal 4 karakter"
                        minlength="4"
                        required
                    >
                    <button
                        type="button"
                        class="toggle-password-btn"
                        onclick="toggleAdminPassword('account_password', this)"
                        aria-label="Lihat Password"
                    >
                        <svg class="eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg class="eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label for="account_role">Peran (Role)</label>
                    <select id="account_role" name="role" onchange="togglePlanField()" required>
                        <option value="petani" {{ old('role', 'petani') === 'petani' ? 'selected' : '' }}>Petani Mandiri</option>
                        <option value="penyuluh" {{ old('role') === 'penyuluh' ? 'selected' : '' }}>Penyuluh Pertanian</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="account_status">Status Akun</label>
                    <select id="account_status" name="status" required>
                        <option value="Aktif" {{ old('status', 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Non-Aktif" {{ old('status') === 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                </div>
            </div>

            <div class="form-group" id="planFieldGroup">
                <label for="account_plan">Paket Langganan</label>
                <select id="account_plan" name="plan">
                    <option value="free" {{ old('plan', 'free') === 'free' ? 'selected' : '' }}>Gratis (Trial)</option>
                    <option value="basic" {{ old('plan') === 'basic' ? 'selected' : '' }}>Premium Basic</option>
                    <option value="iot" {{ old('plan') === 'iot' ? 'selected' : '' }}>Premium IoT</option>
                </select>
            </div>

            <div class="form-group" id="internalAccessNote" style="display: none;">
                <label>Paket Langganan</label>
                <input type="text" value="Akses Internal" disabled style="background: #f8fafc; color: #8492a2;">
            </div>

            <div class="modal-actions">
                <button type="button" class="cancel-button" onclick="closeAddAccountModal()">Batal</button>
                <button type="submit" class="save-button">Simpan Akun Baru</button>
            </div>
        </form>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">

    <span>
        &copy; 2026 Petani Cerdas. Sistem Informasi Pertanian Presisi berbasis IoT.
    </span>

    <span>
        Dokumentasi API &nbsp; &middot; &nbsp; Bantuan
    </span>

</footer>

</body>
</html> 