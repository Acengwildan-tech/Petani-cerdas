
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - Petani Cerdas</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background: #f7f9fc;
    color: #26364b;
    font-size: 14px;
    min-height: 100vh;
}

/* NAVBAR */
.navbar {
    width: 100%;
    min-height: 78px;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 5%;
    border-bottom: 1px solid #edf1f5;
    gap: 15px;
    position: sticky;
    top: 0;
    z-index: 100;
}

.brand {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}

.brand-logo {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    object-fit: contain;
}

.brand-text h3 {
    color: #167d43;
    font-size: 17px;
    font-weight: 800;
}

.brand-text span {
    display: block;
    color: #8292a0;
    font-size: 11px;
    margin-top: 4px;
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 8px;
}

.nav-menu a {
    text-decoration: none;
    color: #53647a;
    font-size: 14px;
    font-weight: 500;
    padding: 11px 15px;
    border-radius: 20px;
    white-space: nowrap;
}

.nav-menu a:hover {
    background: #f0f8f3;
    color: #138e49;
}

.nav-menu a.active {
    background: #e7f7ed;
    color: #138e49;
    font-weight: 700;
}

/* ADMIN */
.admin {
    display: flex;
    align-items: center;
    gap: 10px;
}

.notification {
    color: #8292a1;
    font-size: 19px;
}

.admin-avatar {
    width: 36px;
    height: 36px;
    border: 1px solid #14a653;
    background: #e7f7ed;
    color: #14a653;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 700;
}

.admin-info {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.admin-info strong {
    font-size: 13px;
}

.admin-info small {
    font-size: 11px;
    color: #8a98a8;
}

/* TOMBOL KELUAR - SAMA SEPERTI PENYULUH */
.logout {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 8px;
    background: #fef2f2;
    color: #dc2626;
    border: 1px solid #fecaca;
    font-size: 12px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    transition: 0.2s ease;
    margin-left: 7px;
}

.logout:hover {
    background: #dc2626;
    color: white;
    border-color: #dc2626;
}

.logout:active {
    background: #b91c1c;
    color: white;
    border-color: #b91c1c;
}

.logout:focus-visible {
    outline: 2px solid #ef4444;
    outline-offset: 3px;
}

/* CONTAINER */
.container {
    width: calc(100% - 48px);
    max-width: none;
    margin: 25px auto;
}

/* HERO */
.hero {
    width: 100%;
    min-height: 198px;
    background: linear-gradient(105deg,#087b39,#138b45,#168b48);
    border-radius: 15px;
    color: white;
    padding: 30px 36px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}

.hero-content {
    position: relative;
    z-index: 2;
}

.access-label {
    display: inline-block;
    background: #08713a;
    border-radius: 20px;
    padding: 7px 13px;
    font-size: 12px;
    font-weight: 600;
}

.hero h1 {
    font-size: 30px;
    margin: 13px 0 8px;
    font-weight: 800;
}

.hero p {
    font-size: 14px;
    line-height: 1.6;
    max-width: 750px;
    color: #effff3;
}

.iot-status {
    position: relative;
    z-index: 2;
    background: #ffffff22;
    border: 1px solid #ffffff30;
    padding: 16px 20px;
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.iot-status small {
    font-size: 11px;
    font-weight: 700;
}

.iot-status strong {
    font-size: 12px;
    white-space: nowrap;
}

.circle {
    position: absolute;
    width: 190px;
    height: 190px;
    border-radius: 50%;
    right: 25px;
    top: -20px;
    background: #ffffff18;
}

/* KOTAK KONTEN */
.content-box {
    width: 100%;
    max-width: none;
    margin-top: 28px;
    background: white;
    border: 1px solid #e8eef4;
    border-radius: 15px;
    padding: 32px;
}

.content-box h2 {
    font-size: 18px;
    color: #26364b;
    font-weight: 700;
    margin-bottom: 8px;
}

.description {
    font-size: 13px;
    color: #8492a2;
    line-height: 1.6;
    margin-bottom: 22px;
}

/* HALAMAN PENGGUNA */
.management-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 22px;
}

.management-header p {
    font-size: 13px;
    color: #8492a2;
    line-height: 1.6;
}

.add-button {
    border: none;
    border-radius: 7px;
    background: #12a653;
    color: white;
    padding: 12px 17px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    cursor: pointer;
}

.add-button:hover {
    background: #078441;
}

.table-container {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

thead {
    background: #f8fafc;
}

th {
    height: 45px;
    text-align: left;
    padding: 0 18px;
    color: #8b9bad;
    font-size: 12px;
    font-weight: 700;
    border-top: 1px solid #f0f3f6;
    border-bottom: 1px solid #edf1f5;
}

td {
    height: 65px;
    padding: 10px 18px;
    border-bottom: 1px solid #f0f3f6;
    color: #34445a;
    font-size: 13px;
}

tbody tr:last-child td {
    border-bottom: none;
}

.user {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.user strong {
    font-size: 13px;
    color: #29394e;
}

.user small {
    font-size: 11px;
    color: #91a1b2;
}

.package-select {
    border: 1px solid #e4eaf0;
    border-radius: 5px;
    padding: 8px;
    color: #34445a;
    font-size: 12px;
    background: white;
    font-family: inherit;
    min-width: 150px;
}

.status {
    display: inline-block;
    background: #d8f8e6;
    color: #07964b;
    border-radius: 5px;
    padding: 5px 10px;
    font-size: 11px;
    font-weight: 600;
}

.text-right {
    text-align: right;
}

.delete {
    border: none;
    background: transparent;
    color: #f04444;
    font-family: inherit;
    font-size: 12px;
    cursor: pointer;
}

.internal {
    color: #91a0b1;
    font-size: 12px;
}

.main-account {
    color: #8393a5;
    font-size: 12px;
}

/* HALAMAN HARDWARE */
.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-size: 12px;
    color: #34445a;
    font-weight: 600;
    margin-bottom: 8px;
}

.form-group input {
    width: 100%;
    height: 42px;
    border: 1px solid #dce5ee;
    border-radius: 7px;
    padding: 0 13px;
    font-family: inherit;
    font-size: 13px;
    color: #34445a;
    outline: none;
    background: white;
}

.form-group input:focus {
    border-color: #12a653;
    box-shadow: 0 0 0 3px #12a65315;
}

.form-group input::placeholder {
    color: #a0adba;
}

.calibration {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.save-button {
    width: 100%;
    height: 44px;
    border: none;
    border-radius: 7px;
    background: #12a653;
    color: white;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.save-button:hover {
    background: #078441;
}

/* HALAMAN LOG DATABASE */
.database-info {
    background: #f8fafc;
    border: 1px solid #e1eaf2;
    border-radius: 10px;
    padding: 16px;
    margin-bottom: 20px;
}

.database-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 9px 0;
    font-size: 13px;
}

.database-row + .database-row {
    border-top: 1px solid #e5ebf1;
}

.connected {
    color: #07964b;
    font-weight: 700;
}

.version {
    color: #26364b;
    font-weight: 600;
}

.database-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.backup-button {
    background: #12a653;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 12px 18px;
    font-size: 13px;
    font-family: inherit;
    font-weight: 600;
    cursor: pointer;
}

.reset-button {
    background: #fff3f3;
    color: #ef4444;
    border: 1px solid #fecaca;
    border-radius: 8px;
    padding: 12px 18px;
    font-size: 13px;
    font-family: inherit;
    font-weight: 600;
    cursor: pointer;
}

/* FOOTER */
.footer {
    width: calc(100% - 48px);
    max-width: none;
    margin: 195px auto 0;
    padding: 15px 0;
    border-top: 1px solid #e8eef4;
    display: flex;
    justify-content: space-between;
    color: #8b9bad;
    font-size: 11px;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .navbar {
        flex-wrap: wrap;
        height: auto;
        padding: 15px 24px;
        gap: 12px;
    }

    .nav-menu {
        order: 3;
        width: 100%;
        overflow-x: auto;
    }

    .hero h1 {
        font-size: 26px;
    }

    .container {
        width: calc(100% - 32px);
    }
}

@media (max-width: 600px) {
    .admin-info,
    .notification {
        display: none;
    }

    .container,
    .footer {
        width: 94%;
    }

    .hero {
        min-height: 180px;
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
        padding: 22px;
    }

    .hero h1 {
        font-size: 22px;
    }

    .hero p {
        font-size: 12px;
    }

    .iot-status {
        width: 100%;
    }

    .content-box {
        padding: 20px;
    }

    .calibration {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .management-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .footer {
        flex-direction: column;
        gap: 9px;
        margin-top: 70px;
    }
}
</style>
</head>

<body>

@php
    $halaman = request('halaman', 'pengguna');
@endphp

<!-- NAVBAR -->
<header class="navbar">

    <div class="brand">

        <img
            src="{{ asset('images/logo-petani-cerdas.png') }}"
            alt="Logo Petani Cerdas"
            class="brand-logo"
        >

        <div class="brand-text">
            <h3>PETANI CERDAS</h3>
            <span>Sistem Monitoring & Kontrol IoT</span>
        </div>

    </div>

    <nav class="nav-menu">

        <a href="?halaman=pengguna"
           class="{{ $halaman === 'pengguna' ? 'active' : '' }}">
            ♟ Pengguna & Langganan
        </a>

        <a href="?halaman=hardware"
           class="{{ $halaman === 'hardware' ? 'active' : '' }}">
            ▤ Hardware IoT
        </a>

        <a href="?halaman=log"
           class="{{ $halaman === 'log' ? 'active' : '' }}">
            ☷ Log & Database
        </a>

    </nav>

    <div class="admin">

        <span class="notification">♧</span>

        <div class="admin-avatar">AS</div>

        <div class="admin-info">
            <strong>{{ Auth::user()->name }}</strong>
            <small>Administrator</small>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout">
                <svg width="14" height="14" fill="none"
                     stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Keluar
            </button>
        </form>

    </div>

</header>


<!-- KONTEN UTAMA -->
<main class="container">

    <!-- HERO -->
    <section class="hero">

        <div class="hero-content">

            <span class="access-label">
                ☰ &nbsp; Hak Akses: Administrator Sistem
            </span>

            <h1>Panel Kontrol Admin Sistem ⚒</h1>

            <p>
                Kelola akun pengguna, verifikasi paket langganan petani,
                konfigurasi perangkat keras IoT, dan basis data.
            </p>

        </div>

        <div class="iot-status">
            <small>STATUS PERANGKAT IOT</small>
            <strong>🟢 Arduino Uno + ESP8266</strong>
        </div>

        <div class="circle"></div>

    </section>


    <!-- HALAMAN 1: PENGGUNA -->
    @if($halaman === 'pengguna')

    <section class="content-box">

        <div class="management-header">

            <div>
                <h2>Manajemen Akun Pengguna & Verifikasi Langganan</h2>

                <p>
                    Kelola hak akses akun Petani, Penyuluh Pertanian,
                    serta atur paket langganan aktif petani.
                </p>
            </div>

            <button type="button" class="add-button">
                ♙ &nbsp; Tambah Akun Baru
            </button>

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

                <tbody>

                    <tr>
                        <td>
                            <div class="user">
                                <strong>{{ Auth::user()->name }}</strong>
                                <small>
                                    user: {{ Auth::user()->username }}
                                </small>
                            </div>
                        </td>

                        <td>{{ Auth::user()->role }}</td>

                        <td>
                            <span class="internal">Akses Internal</span>
                        </td>

                        <td>
                            <span class="status">Aktif</span>
                        </td>

                        <td class="text-right">
                            <span class="main-account">Utama</span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <div class="user">
                                <strong>Budi Santoso</strong>
                                <small>user: petani</small>
                            </div>
                        </td>

                        <td>Petani Mandiri</td>

                        <td>
                            <select class="package-select">
                                <option>Gratis (Trial)</option>
                                <option>Premium Basic</option>
                                <option selected>Premium IoT</option>
                            </select>
                        </td>

                        <td>
                            <span class="status">Aktif</span>
                        </td>

                        <td class="text-right">
                            <button type="button" class="delete">
                                Hapus
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <div class="user">
                                <strong>Ir. Siti Aminah, M.P.</strong>
                                <small>user: penyuluh</small>
                            </div>
                        </td>

                        <td>Penyuluh Pertanian</td>

                        <td>
                            <span class="internal">Akses Internal</span>
                        </td>

                        <td>
                            <span class="status">Aktif</span>
                        </td>

                        <td class="text-right">
                            <button type="button" class="delete">
                                Hapus
                            </button>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </section>


    <!-- HALAMAN 2: HARDWARE -->
    @elseif($halaman === 'hardware')

    <section class="content-box">

        <h2>Konfigurasi Perangkat & Kalibrasi Sensor IoT</h2>

        <p class="description">
            Registrasi ID perangkat Arduino Uno + ESP8266 dan
            kalibrasi batas nilai sensor FC-28.
        </p>

        <form action="#" method="POST">
            @csrf

            <div class="form-group">

                <label for="device_id">
                    ID Perangkat Mikrokontroler
                </label>

                <input
                    type="text"
                    id="device_id"
                    name="device_id"
                    value="IOT-MIL-001"
                    placeholder="Masukkan ID perangkat"
                >

            </div>

            <div class="form-group">

                <label for="ip_address">
                    Alamat IP Lokal Modul Wi-Fi (ESP8266)
                </label>

                <input
                    type="text"
                    id="ip_address"
                    name="ip_address"
                    value="192.168.1.105"
                    placeholder="Contoh: 192.168.1.105"
                >

            </div>

            <div class="calibration">

                <div class="form-group">

                    <label for="dry_value">
                        Kalibrasi Kering (%)
                    </label>

                    <input
                        type="number"
                        id="dry_value"
                        name="dry_value"
                        value="50"
                    >

                </div>

                <div class="form-group">

                    <label for="ideal_value">
                        Kalibrasi Ideal (%)
                    </label>

                    <input
                        type="number"
                        id="ideal_value"
                        name="ideal_value"
                        value="75"
                    >

                </div>

            </div>

            <button type="submit" class="save-button">
                Simpan Konfigurasi Perangkat
            </button>

        </form>

    </section>


    <!-- HALAMAN 3: LOG DATABASE -->
    @elseif($halaman === 'log')

    <section class="content-box">

        <h2>Pemeliharaan Basis Data & Log Sistem</h2>

        <p class="description">
            Cadangkan seluruh data pendataan petani, log sensor,
            dan reset data simulasi sistem.
        </p>

        <div class="database-info">

            <div class="database-row">

                <span>Status Basis Data:</span>

                <strong class="connected">
                    Terhubung (LocalStorage Sync Aktif)
                </strong>

            </div>

            <div class="database-row">

                <span>Versi Aplikasi:</span>

                <strong class="version">
                    Petani Cerdas v2.2 (RPL SMKN 1 Kawali)
                </strong>

            </div>

        </div>

        <div class="database-actions">

            <button type="button" class="backup-button">
                ↓ &nbsp; Unduh Backup Database (.SQL)
            </button>

            <button
                type="button"
                class="reset-button"
                onclick="alert('Fitur reset belum dihubungkan ke database.')"
            >
                ↻ &nbsp; Reset Seluruh Data Simulasi
            </button>

        </div>

    </section>

    @endif

</main>


<!-- FOOTER -->
<footer class="footer">

    <span>
        © 2026 Petani Cerdas. Sistem Informasi Pertanian Presisi berbasis IoT.
    </span>

    <span>
        Dokumentasi API &nbsp; · &nbsp; Bantuan
    </span>

</footer>

</body>
</html>
