
<!DOCTYPE html>
<html lang="id" style="overflow-y: scroll;">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - Petani Cerdas</title>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: #f8fafc;
    color: #1e293b;
    font-size: 14px;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    -webkit-font-smoothing: antialiased;
}

/* NAVBAR (Konsisten dengan Petani & Penyuluh) */
.navbar {
    width: 100%;
    background: #ffffff;
    border-bottom: 1px solid #e2e8f0;
    position: sticky;
    top: 0;
    z-index: 30;
}

.navbar-inner {
    max-width: 80rem;
    margin: 0 auto;
    padding: 0 32px;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
    text-decoration: none;
    min-width: 0;
}

.brand-logo {
    width: 40px;
    height: 40px;
    object-fit: contain;
    display: block;
    flex-shrink: 0;
}

.brand-text {
    min-width: 0;
}

.brand-title {
    display: flex;
    align-items: center;
    gap: 4px;
    letter-spacing: -0.025em;
    line-height: 1.5;
}

.brand-petani {
    font-weight: 700;
    color: #0f172a;
    font-size: 16px;
}

.brand-cerdas {
    font-weight: 700;
    color: #059669;
    font-size: 16px;
}

.brand-text span.brand-subtitle {
    display: block;
    color: #64748b;
    font-size: 11px;
    margin-top: -2px;
    line-height: 1.4;
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 4px;
}

.nav-menu a {
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    color: #475569;
    font-size: 12px;
    font-weight: 600;
    padding: 8px 12px;
    border-radius: 8px;
    white-space: nowrap;
    transition: color 0.15s ease, background-color 0.15s ease;
}

.nav-menu a svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
}

.nav-menu a:hover {
    background: #f8fafc;
    color: #0f172a;
}

.nav-menu a.active {
    background: #ecfdf5;
    color: #047857;
}

.mobile-nav {
    display: none;
    border-top: 1px solid #f1f5f9;
    padding: 8px 16px;
    background: rgba(248, 250, 252, 0.7);
    font-size: 11px;
    overflow-x: auto;
    gap: 4px;
    align-items: center;
    justify-content: space-around;
}

.mobile-nav a {
    padding: 4px 8px;
    border-radius: 6px;
    white-space: nowrap;
    text-decoration: none;
    color: #475569;
    font-weight: 500;
}

.mobile-nav a.active {
    background: #d1fae5;
    color: #047857;
    font-weight: 600;
}

/* ADMIN */
.admin {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}

.notif-btn {
    position: relative;
    padding: 8px;
    color: #64748b;
    background: transparent;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: color 0.15s ease, background-color 0.15s ease;
}

.notif-btn:hover {
    color: #334155;
    background: #f1f5f9;
}

.notif-dot {
    position: absolute;
    top: 6px;
    right: 6px;
    width: 8px;
    height: 8px;
    border-radius: 9999px;
    background: #10b981;
}

.admin-profile {
    display: flex;
    align-items: center;
    gap: 10px;
    padding-left: 10px;
    border-left: 1px solid #e2e8f0;
}

.admin-avatar {
    width: 36px;
    height: 36px;
    border: 1px solid #6ee7b7;
    background: #d1fae5;
    color: #065f46;
    border-radius: 9999px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    flex-shrink: 0;
}

.admin-info {
    display: flex;
    flex-direction: column;
    text-align: left;
}

.admin-info strong {
    font-size: 12px;
    font-weight: 700;
    color: #1e293b;
    line-height: 1.25;
}

.admin-info .role-badge {
    display: inline-block;
    width: fit-content;
    margin-top: 2px;
    padding: 2px 6px;
    border-radius: 4px;
    background: #ecfdf5;
    color: #047857;
    font-size: 10px;
    font-weight: 600;
    line-height: 1.2;
}

/* TOMBOL KELUAR */
.logout {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #dc2626;
    border: 1px solid #fecaca;
    border-radius: 8px;
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 600;
    margin-left: 4px;
    background: #fef2f2;
    cursor: pointer;
    font-family: inherit;
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    transition: all 0.15s ease;
}

.logout:hover {
    background: #dc2626;
    color: #ffffff;
    border-color: #dc2626;
}

.logout:active {
    background: #b91c1c;
    color: #ffffff;
    border-color: #b91c1c;
}

.logout:focus-visible {
    outline: 2px solid #ef4444;
    outline-offset: 2px;
}

/* CONTAINER */
.container {
    width: 100%;
    max-width: 80rem;
    margin: 0 auto;
    padding: 24px 32px;
    flex: 1;
}

/* HERO (Konsisten dengan Petani & Penyuluh) */
@keyframes pulseDot {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.hero {
    width: 100%;
    position: relative;
    overflow: hidden;
    border-radius: 16px;
    background: linear-gradient(to right, #0F8A3C, #16A34A);
    color: #ffffff;
    padding: 32px;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
}

.hero-watermark {
    position: absolute;
    right: 24px;
    top: 50%;
    transform: translateY(-50%);
    width: 176px;
    height: 176px;
    color: rgba(255, 255, 255, 0.1);
    pointer-events: none;
}

.hero-inner {
    position: relative;
    z-index: 10;
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}

.hero-content {
    max-width: 42rem;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
}

.access-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 9999px;
    padding: 4px 12px;
    font-size: 12px;
    font-weight: 500;
    color: #ffffff;
}

.hero h1 {
    font-size: 30px;
    line-height: 1.2;
    font-weight: 700;
    letter-spacing: -0.025em;
    color: #ffffff;
    margin: 0;
}

.hero p {
    font-size: 14px;
    line-height: 1.625;
    color: #ecfdf5;
    margin: 0;
}

.iot-status {
    align-self: center;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 12px 16px;
    border-radius: 12px;
    flex-shrink: 0;
}

.iot-status-label {
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #d1fae5;
    font-weight: 600;
    margin: 0;
}

.iot-status-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 4px;
}

.iot-pulse-dot {
    width: 10px;
    height: 10px;
    border-radius: 9999px;
    background: #6ee7b7;
    animation: pulseDot 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    flex-shrink: 0;
}

.iot-status strong {
    font-size: 14px;
    font-weight: 600;
    color: #ffffff;
    white-space: nowrap;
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

.status.inactive {
    background: #fee2e2;
    color: #dc2626;
}

.alert-banner {
    padding: 12px 16px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.alert-success {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
}

.alert-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #b91c1c;
}

.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.5);
    backdrop-filter: blur(2px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 18px;
    z-index: 999;
}

.modal-overlay.active {
    display: flex;
}

.modal-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 15px;
    width: 100%;
    max-width: 480px;
    max-height: 92vh;
    overflow-y: auto;
    padding: 26px 28px;
    box-shadow: 0 22px 45px -12px rgba(15, 23, 42, 0.2);
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 18px;
}

.modal-header h3 {
    font-size: 17px;
    font-weight: 700;
    color: #26364b;
    margin-bottom: 4px;
}

.modal-header p {
    font-size: 12px;
    color: #8492a2;
    line-height: 1.5;
}

.modal-close {
    border: none;
    background: #f1f5f9;
    color: #53647a;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    font-size: 18px;
    line-height: 1;
    cursor: pointer;
    flex-shrink: 0;
}

.modal-close:hover {
    background: #e2e8f0;
    color: #26364b;
}

.form-group select {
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

.form-group select:focus {
    border-color: #12a653;
    box-shadow: 0 0 0 3px #12a65315;
}

.form-row-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.password-wrapper {
    position: relative;
}

.password-wrapper input {
    padding-right: 42px;
}

.toggle-password-btn {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    color: #64748b;
    cursor: pointer;
    padding: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.toggle-password-btn:hover {
    color: #12a653;
}

.field-hint {
    display: block;
    font-size: 11px;
    color: #8492a2;
    margin-top: 5px;
}

.modal-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 22px;
}

.cancel-button {
    height: 42px;
    padding: 0 18px;
    border: 1px solid #dce5ee;
    border-radius: 7px;
    background: #ffffff;
    color: #53647a;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.cancel-button:hover {
    background: #f8fafc;
}

.modal-actions .save-button {
    width: auto;
    height: 42px;
    padding: 0 20px;
}

@media (max-width: 520px) {
    .form-row-2 {
        grid-template-columns: 1fr;
        gap: 0;
    }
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
    width: 100%;
    max-width: 80rem;
    margin: 40px auto 0;
    padding: 16px 32px;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #64748b;
    font-size: 12px;
}

/* RESPONSIVE */
@media (max-width: 1023px) {
    .navbar-inner {
        padding: 0 24px;
    }

    .nav-menu {
        display: none;
    }

    .mobile-nav {
        display: flex;
    }

    .container {
        padding: 24px;
    }

    .footer {
        padding: 16px 24px;
    }
}

@media (max-width: 767px) {
    .hero-inner {
        flex-direction: column;
        align-items: flex-start;
    }

    .iot-status {
        align-self: flex-start;
    }
}

@media (max-width: 639px) {
    .navbar-inner {
        padding: 0 16px;
    }

    .admin-info {
        display: none;
    }

    .brand {
        gap: 8px;
    }

    .brand-logo {
        width: 34px;
        height: 34px;
    }

    .brand-petani,
    .brand-cerdas {
        font-size: 14px;
    }

    .brand-text span.brand-subtitle {
        font-size: 10px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 155px;
    }

    .admin {
        gap: 6px;
    }

    .notif-btn {
        padding: 6px;
    }

    .admin-profile {
        padding-left: 8px;
        gap: 6px;
    }

    .admin-avatar {
        width: 32px;
        height: 32px;
        font-size: 11px;
    }

    .logout {
        padding: 6px 10px;
        margin-left: 2px;
        font-size: 11px;
    }

    .container {
        padding: 16px;
    }

    .hero {
        padding: 24px;
    }

    .hero-watermark {
        display: none;
    }

    .hero h1 {
        font-size: 24px;
    }

    .hero p {
        font-size: 14px;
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

    .add-button {
        width: 100%;
    }

    .database-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
    }

    .footer {
        flex-direction: column;
        gap: 8px;
        padding: 16px;
        margin-top: 28px;
        text-align: center;
    }
}
</style>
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
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Log &amp; Database
            </a>
        </nav>

        <div class="admin">
            <button type="button" class="notif-btn" title="Notifikasi">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span class="notif-dot"></span>
            </button>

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
        <a href="?halaman=log" class="{{ $halaman === 'log' ? 'active' : '' }}">Log &amp; Database</a>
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
                    <strong>Arduino Uno + ESP8266</strong>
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

        <div class="management-header">

            <div>
                <h2>Manajemen Akun Pengguna & Verifikasi Langganan</h2>

                <p>
                    Kelola hak akses akun Petani, Penyuluh Pertanian,
                    serta atur paket langganan aktif petani.
                </p>
            </div>

            <button type="button" class="add-button" onclick="openAddAccountModal()">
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
                    @php
                        $daftarPengguna = $users ?? \App\Models\User::orderBy('id')->get();
                    @endphp

                    @forelse($daftarPengguna as $user)
                        @php
                            $roleLabel = match ($user->role) {
                                'admin' => 'admin',
                                'penyuluh' => 'Penyuluh Pertanian',
                                default => 'Petani Mandiri',
                            };
                        @endphp
                        <tr>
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


<!-- MODAL TAMBAH AKUN BARU -->
<div
    id="addAccountModal"
    class="modal-overlay {{ $errors->any() ? 'active' : '' }}"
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

        @if($errors->any())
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
        © 2026 Petani Cerdas. Sistem Informasi Pertanian Presisi berbasis IoT.
    </span>

    <span>
        Dokumentasi API &nbsp; · &nbsp; Bantuan
    </span>

</footer>

<script>
    function openAddAccountModal() {
        const modal = document.getElementById('addAccountModal');
        if (!modal) return;
        modal.classList.add('active');
        togglePlanField();
        const nameInput = document.getElementById('account_name');
        if (nameInput) nameInput.focus();
    }

    function closeAddAccountModal() {
        const modal = document.getElementById('addAccountModal');
        if (!modal) return;
        modal.classList.remove('active');
    }

    function closeModalOnBackdrop(event) {
        if (event.target.id === 'addAccountModal') {
            closeAddAccountModal();
        }
    }

    function togglePlanField() {
        const roleSelect = document.getElementById('account_role');
        const planGroup = document.getElementById('planFieldGroup');
        const planSelect = document.getElementById('account_plan');
        const internalNote = document.getElementById('internalAccessNote');

        if (!roleSelect || !planGroup || !planSelect || !internalNote) return;

        const isPetani = roleSelect.value === 'petani';
        planGroup.style.display = isPetani ? 'block' : 'none';
        planSelect.disabled = !isPetani;
        internalNote.style.display = isPetani ? 'none' : 'block';
    }

    function toggleAdminPassword(inputId, button) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const eyeOpen = button.querySelector('.eye-open');
        const eyeClosed = button.querySelector('.eye-closed');

        if (input.type === 'password') {
            input.type = 'text';
            eyeOpen.style.display = 'none';
            eyeClosed.style.display = 'block';
        } else {
            input.type = 'password';
            eyeOpen.style.display = 'block';
            eyeClosed.style.display = 'none';
        }
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeAddAccountModal();
        }
    });

    togglePlanField();

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });
</script>

</body>
</html>
