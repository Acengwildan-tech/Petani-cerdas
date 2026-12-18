<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Petani - Petani Cerdas</title>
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
                Paket Gratis (Trial Dasar) Aktif Otomatis
            </div>

            <h2>Mulai Kelola Lahan Pertanian Digital</h2>
            <p>
                Daftarkan akun petani Anda untuk memantau kelembapan tanah secara langsung, mengatur jadwal penyiraman, dan terhubung dengan penyuluh lapangan.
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

    <!-- PANEL KANAN: FORM REGISTER (3 FIELD: USERNAME, EMAIL, PASSWORD) -->
    <div class="login-panel">
        <div class="brand-header">
            <img src="{{ asset('images/logo-petani-cerdas.png') }}" alt="Logo Petani Cerdas">
            <div>
                <h1>PETANI <span>CERDAS</span></h1>
                <p>Pendaftaran Akun Petani Baru</p>
            </div>
        </div>

        <div class="welcome-text">
            <h3>Buat Akun Petani</h3>
            <p>Lengkapi username, email, dan password Anda untuk mulai menggunakan sistem.</p>
        </div>

        <!-- PESAN ERROR VALIDASI -->
        @if ($errors->any())
            <div class="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- FORM REGISTER -->
        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <!-- 1. USERNAME -->
            <div class="form-group">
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
                        value="{{ old('username') }}"
                        required
                    >
                </div>
            </div>

            <!-- 2. EMAIL -->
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
                        placeholder="Contoh: dedi@petanicerdas.id"
                        value="{{ old('email') }}"
                        required
                    >
                </div>
            </div>

            <!-- 3. PASSWORD -->
            <div class="form-group">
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

            <!-- TOMBOL DAFTAR -->
            <button type="submit" class="login-button">
                <svg viewBox="0 0 24 24">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="8.5" cy="7" r="4"/>
                    <line x1="20" y1="8" x2="20" y2="14"/>
                    <line x1="23" y1="11" x2="17" y2="11"/>
                </svg>
                Daftar &amp; Masuk (Paket Gratis)
            </button>
        </form>

        <!-- LINK KE LOGIN -->
        <div class="register">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>

</div>

</body>
</html>
