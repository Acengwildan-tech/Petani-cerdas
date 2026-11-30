
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Petani Cerdas</title>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="login-wrapper">

    <div class="login-card">

        <!-- LOGO DAUN -->
        <div class="logo">
            <svg viewBox="0 0 24 24">
                <path d="M20 3C11 3 5 6 5 13C5 16 7 18 10 18C17 18 20 11 20 3Z"
                      fill="white"/>
                <path d="M4 21C7 15 11 11 17 8"
                      stroke="white"
                      stroke-width="1.5"
                      stroke-linecap="round"
                      fill="none"/>
            </svg>
        </div>

        <!-- JUDUL -->
        <h1>PETANI <span>CERDAS</span></h1>

        <p class="subtitle">
            Sistem Informasi Pertanian Presisi Terintegrasi IoT & Berlangganan
        </p>

        <!-- PESAN ERROR -->
        @if(session('error'))
            <div class="alert">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- FORM LOGIN -->
        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <!-- USERNAME -->
            <div class="form-group">
                <label>Username / Email</label>

                <div class="input-box">

                    <svg viewBox="0 0 24 24">
                        <path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/>
                        <path d="M4 21c0-4 3.5-7 8-7s8 3 8 7"/>
                    </svg>

                    <input
                        type="text"
                        name="email"
                        placeholder="Masukkan username..."
                        value="{{ old('email') }}"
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
                        name="password"
                        placeholder="Masukkan password..."
                        required
                    >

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

        <!-- AKSES DEMO -->
        <div class="quick-access">

            <p>Uji Coba Cepat Hak Akses Demo:</p>

            

        </div>

        <!-- DAFTAR -->
        <div class="register">
            Belum punya akun?
            <a href="{{ route('login') }}">Daftar Petani Baru</a>
        </div>

    </div>

</div>

</body>
</html>
