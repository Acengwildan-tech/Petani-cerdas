<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Petani Cerdas</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-petani-cerdas.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f8fafc;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* KONTAINER UTAMA 2 KOLOM */
        .auth-container {
            width: 100%;
            max-width: 980px;
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 45px -15px rgba(15, 23, 42, 0.08);
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            overflow: hidden;
        }

        /* PANEL KIRI: VISUAL & INFORMASI SISTEM */
        .info-panel {
            background: linear-gradient(155deg, #064e3b 0%, #047857 55%, #059669 100%);
            color: #ffffff;
            padding: 40px 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .info-panel::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            top: -80px;
            right: -80px;
            pointer-events: none;
        }

        .info-panel::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            bottom: -70px;
            left: -60px;
            pointer-events: none;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #d1fae5;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 600;
            width: fit-content;
            padding: 6px 12px;
            border-radius: 99px;
            background: rgba(255, 255, 255, 0.12);
            transition: background 0.2s;
            position: relative;
            z-index: 2;
        }

        .back-home:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }

        .info-content {
            margin: 32px 0;
            position: relative;
            z-index: 2;
        }

        .badge-iot {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.22);
            padding: 6px 12px;
            border-radius: 99px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .badge-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #6ee7b7;
        }

        .info-content h2 {
            font-size: 1.75rem;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 12px;
            letter-spacing: -0.02em;
        }

        .info-content p {
            font-size: 0.9rem;
            line-height: 1.6;
            color: #ecfdf5;
            opacity: 0.92;
            margin-bottom: 26px;
        }

        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(255, 255, 255, 0.14);
            padding: 12px 14px;
            border-radius: 14px;
        }

        .feature-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .feature-icon svg {
            width: 17px;
            height: 17px;
            stroke: #ffffff;
            fill: none;
            stroke-width: 2;
        }

        .feature-text h4 {
            font-size: 0.85rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 2px;
        }

        .feature-text span {
            font-size: 0.76rem;
            color: #d1fae5;
            display: block;
            line-height: 1.4;
        }

        .info-footer {
            font-size: 0.75rem;
            color: #a7f3d0;
            position: relative;
            z-index: 2;
        }

        /* PANEL KANAN: FORM LOGIN */
        .login-panel {
            padding: 42px 38px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .brand-header img {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            object-fit: contain;
            border: 1px solid #e2e8f0;
            padding: 3px;
            background: #ffffff;
        }

        .brand-header h1 {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
        }

        .brand-header h1 span {
            color: #059669;
        }

        .brand-header p {
            font-size: 0.76rem;
            color: #64748b;
            margin-top: 2px;
        }

        .welcome-text {
            margin-bottom: 22px;
        }

        .welcome-text h3 {
            font-size: 1.2rem;
            font-weight: 700;
            color: #0f172a;
        }

        .welcome-text p {
            font-size: 0.84rem;
            color: #64748b;
            margin-top: 4px;
        }

        .alert {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 11px 14px;
            border-radius: 12px;
            font-size: 0.84rem;
            margin-bottom: 18px;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 0.84rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 7px;
        }

        .input-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-box > svg {
            position: absolute;
            left: 14px;
            width: 18px;
            height: 18px;
            stroke: #64748b;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            pointer-events: none;
        }

        .input-box input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            font-size: 0.9rem;
            color: #0f172a;
            background: #f8fafc;
            outline: none;
            transition: all 0.2s;
        }

        .input-box input:focus {
            background: #ffffff;
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
        }

        .toggle-password-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 4px;
            cursor: pointer;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
        }

        .toggle-password-btn:hover {
            color: #059669;
        }

        .toggle-password-btn svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .login-button {
            width: 100%;
            margin-top: 6px;
            padding: 13px 18px;
            background: #059669;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 0.92rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 8px 20px -6px rgba(5, 150, 105, 0.45);
            transition: background 0.2s, transform 0.1s;
        }

        .login-button:hover {
            background: #047857;
        }

        .login-button:active {
            transform: scale(0.99);
        }

        .login-button svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .register {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #f1f5f9;
            text-align: center;
            font-size: 0.85rem;
            color: #64748b;
        }

        .register a {
            color: #059669;
            font-weight: 700;
            text-decoration: none;
            margin-left: 4px;
        }

        .register a:hover {
            text-decoration: underline;
        }

        /* RESPONSIVE LAPTOP & MOBILE */
        @media (max-width: 960px) {
            .info-panel,
            .login-panel {
                padding: 34px 28px;
            }
        }

        @media (max-width: 820px) {
            .auth-container {
                grid-template-columns: 1fr;
                max-width: 460px;
            }
            .info-panel {
                display: none;
            }
            .login-panel {
                padding: 32px 24px;
            }
            .mobile-back-home {
                display: inline-flex;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 14px;
            }
            .auth-container {
                border-radius: 18px;
            }
            .login-panel {
                padding: 24px 18px;
            }
            .modal-card {
                padding: 22px 18px;
                border-radius: 18px;
            }
        }

        .mobile-back-home {
            display: none;
            align-items: center;
            gap: 6px;
            color: #047857;
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .mobile-back-home:hover {
            text-decoration: underline;
        }

        /* GAYA MODAL POP-UP REGISTER */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(8, 28, 21, 0.65);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 999;
            padding: 16px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-card {
            background: #ffffff;
            width: 100%;
            max-width: 440px;
            max-height: 92vh;
            overflow-y: auto;
            border-radius: 22px;
            padding: 28px 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            animation: popIn 0.2s ease-out;
        }

        @keyframes popIn {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .modal-header h2 {
            font-size: 1.2rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }

        .modal-header p {
            font-size: 0.8rem;
            color: #64748b;
            margin-top: 3px;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            line-height: 1;
            color: #64748b;
            cursor: pointer;
            padding: 2px 6px;
            border-radius: 8px;
        }

        .modal-close:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .modal-group {
            margin-bottom: 16px;
            text-align: left;
        }

        .modal-group label {
            display: block;
            font-size: 0.84rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 7px;
        }

        .modal-submit {
            width: 100%;
            margin-top: 8px;
            padding: 13px;
            background: #059669;
            color: #ffffff;
            font-size: 0.92rem;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 8px 20px -6px rgba(5, 150, 105, 0.45);
            transition: background 0.2s, transform 0.1s;
        }

        .modal-submit:hover {
            background: #047857;
        }

        .modal-submit:active {
            transform: scale(0.99);
        }

        .modal-alert {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 0.84rem;
            margin-bottom: 16px;
            text-align: left;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="auth-container">

    <!-- PANEL KIRI: RINGKASAN FITUR & VISUAL -->
    <div class="info-panel">
        <a href="{{ url('/') }}" class="back-home">
            &larr; Kembali ke Beranda
        </a>

        <div class="info-content">
            <div class="badge-iot">
                <span class="badge-dot"></span>
                ESP8266
            </div>

            <h2>Kendalikan Lahan Pertanian Secara Presisi</h2>
            <p>
                Masuk ke ruang kerja digital untuk memantau kelembapan tanah, mengatur penyiraman otomatis, dan menerima anjuran penyuluh lapangan.
            </p>

            <div class="feature-list">
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <div class="feature-text">
                        <h4>Monitoring Kelembapan Real-Time</h4>
                        <span>Target kelembapan ideal 75%–80% terpantau langsung dari lahan.</span>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                        </svg>
                    </div>
                    <div class="feature-text">
                        <h4>Kontrol Penyiraman 2 Jalur</h4>
                        <span>Selang air bersih otomatis/manual serta selang pestisida aman.</span>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div class="feature-text">
                        <h4>Pendampingan Penyuluh</h4>
                        <span>Rekomendasi pemupukan dan penanganan hama terintegrasi.</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="info-footer">
            &copy; {{ date('Y') }} Petani Cerdas &mdash; Sistem Informasi Pertanian Presisi
        </div>
    </div>

    <!-- PANEL KANAN: FORM LOGIN (EMAIL & PASSWORD) -->
    <div class="login-panel">
        <a href="{{ url('/') }}" class="mobile-back-home">&larr; Kembali ke Beranda</a>
        <div class="brand-header">
            <img src="{{ asset('images/logo-petani-cerdas.png') }}" alt="Logo Petani Cerdas">
            <div>
                <h1>PETANI <span>CERDAS</span></h1>
                <p>Portal Akses Petani, Penyuluh &amp; Admin</p>
            </div>
        </div>

        <div class="welcome-text">
            <h3>Selamat Datang Kembali</h3>
            <p>Silakan masuk menggunakan email dan password yang sudah terdaftar.</p>
        </div>

        <!-- PESAN ERROR LOGIN -->
        @if(session('error'))
            <div class="alert">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any() && session('form_type') !== 'register')
            <div class="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- FORM LOGIN -->
        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <!-- EMAIL -->
            <div class="form-group">
                <label>Email</label>
                <div class="input-box">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="m3 7 9 6 9-6"/>
                    </svg>
                    <input
                        type="email"
                        name="email"
                        placeholder="Masukkan alamat email..."
                        value="{{ session('form_type') !== 'register' ? old('email') : '' }}"
                        required
                    >
                </div>
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
                <label>Password</label>
                <div class="input-box">
                    <svg viewBox="0 0 24 24">
                        <rect x="5" y="10" width="14" height="11" rx="2"/>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                    </svg>
                    <input
                        type="password"
                        id="loginPassword"
                        name="password"
                        placeholder="Masukkan password..."
                        style="padding-right: 40px;"
                        required
                    >
                    <button type="button" class="toggle-password-btn" onclick="togglePassword('loginPassword', this)" aria-label="Lihat Password">
                        <svg class="eye-open" viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg class="eye-closed" viewBox="0 0 24 24" style="display: none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- TOMBOL LOGIN -->
            <button type="submit" class="login-button">
                <svg viewBox="0 0 24 24">
                    <path d="M10 17l5-5-5-5"/>
                    <path d="M15 12H3"/>
                    <path d="M13 4h6a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-6"/>
                </svg>
                Masuk ke Sistem
            </button>
        </form>

        <!-- TOMBOL BUKA POP-UP REGISTER -->
        <div class="register">
            Belum punya akun?
            <a href="javascript:void(0)" onclick="openRegisterModal()">Daftar Petani Baru</a>
        </div>
    </div>

</div>

<!-- MODAL POP-UP DAFTAR AKUN PETANI BARU (USERNAME, EMAIL, PASSWORD) -->
<div id="registerModal" class="modal-overlay {{ session('form_type') === 'register' && $errors->any() ? 'active' : '' }}" onclick="closeModalOnBackdrop(event)">
    <div class="modal-card">
        <div class="modal-header">
            <div>
                <h2>Daftar Akun Petani Baru</h2>
                <p>Lengkapi username, email, dan password Anda.</p>
            </div>
            <button type="button" class="modal-close" onclick="closeRegisterModal()">&times;</button>
        </div>

        @if (session('form_type') === 'register' && $errors->any())
            <div class="modal-alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <!-- 1. USERNAME -->
            <div class="modal-group">
                <label>Username</label>
                <div class="input-box">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/>
                        <path d="M4 21c0-4 3.5-7 8-7s8 3 8 7"/>
                    </svg>
                    <input
                        type="text"
                        name="username"
                        placeholder="Contoh: Dedi Mulyadi"
                        value="{{ session('form_type') === 'register' ? old('username') : '' }}"
                        required
                    >
                </div>
            </div>

            <!-- 2. EMAIL -->
            <div class="modal-group">
                <label>Email</label>
                <div class="input-box">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="m3 7 9 6 9-6"/>
                    </svg>
                    <input
                        type="email"
                        name="email"
                        placeholder="Contoh: dedi@petanicerdas.id"
                        value="{{ session('form_type') === 'register' ? old('email') : '' }}"
                        required
                    >
                </div>
            </div>

            <!-- 3. PASSWORD -->
            <div class="modal-group">
                <label>Password</label>
                <div class="input-box">
                    <svg viewBox="0 0 24 24">
                        <rect x="5" y="10" width="14" height="11" rx="2"/>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                    </svg>
                    <input
                        type="password"
                        id="registerPassword"
                        name="password"
                        placeholder="Buat password (min. 4 karakter)..."
                        style="padding-right: 40px;"
                        required
                    >
                    <button type="button" class="toggle-password-btn" onclick="togglePassword('registerPassword', this)" aria-label="Lihat Password">
                        <svg class="eye-open" viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg class="eye-closed" viewBox="0 0 24 24" style="display: none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="modal-submit">
                Daftar &amp; Masuk (Paket Gratis)
            </button>
        </form>
    </div>
</div>

<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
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

    function openRegisterModal() {
        document.getElementById('registerModal').classList.add('active');
    }

    function closeRegisterModal() {
        document.getElementById('registerModal').classList.remove('active');
    }

    function closeModalOnBackdrop(event) {
        if (event.target.id === 'registerModal') {
            closeRegisterModal();
        }
    }

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });

    (function () {
        const navEntries = performance.getEntriesByType ? performance.getEntriesByType('navigation') : [];
        if (navEntries.length > 0 && navEntries[0].type === 'back_forward') {
            window.history.pushState(null, '', window.location.href);
        }
    })();
</script>

</body>
</html>