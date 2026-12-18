<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Petani Cerdas</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-petani-cerdas.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/auth.css', 'resources/js/auth.js'])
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
            <p>Silakan masuk menggunakan username atau email dan password yang sudah terdaftar.</p>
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

            <!-- USERNAME / EMAIL -->
            <div class="form-group">
                <label>Username atau Email</label>
                <div class="input-box">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="m3 7 9 6 9-6"/>
                    </svg>
                    <input
                        type="text"
                        name="email"
                        placeholder="Masukkan username atau alamat email..."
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

</body>
</html>
