<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Petani Cerdas</title>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">

    <style>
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
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h2 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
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
            font-size: 0.875rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .modal-group input {
            width: 100%;
            box-sizing: border-box;
            padding: 11px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            font-size: 0.95rem;
            color: #0f172a;
            outline: none;
            transition: border-color 0.2s;
        }

        .modal-group input:focus {
            border-color: #16a34a;
        }

        .modal-submit {
            width: 100%;
            margin-top: 8px;
            padding: 13px;
            background: #16a34a;
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .modal-submit:hover {
            background: #15803d;
        }

        .modal-alert {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 16px;
            text-align: left;
        }
    </style>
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

        <!-- PESAN ERROR LOGIN -->
        @if(session('error'))
            <div class="alert">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any() && !$errors->has('name') && !$errors->has('username'))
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

        <!-- DAFTAR -->
        <div class="register">
            Belum punya akun?
            <a href="javascript:void(0)" onclick="openRegisterModal()">Daftar Petani Baru</a>
        </div>

    </div>

</div>

<!-- MODAL POP-UP DAFTAR AKUN PETANI BARU -->
<div id="registerModal" class="modal-overlay {{ ($errors->has('name') || $errors->has('username')) ? 'active' : '' }}" onclick="closeModalOnBackdrop(event)">
    <div class="modal-card">
        <div class="modal-header">
            <h2>Daftar Akun Petani Baru</h2>
            <button type="button" class="modal-close" onclick="closeRegisterModal()">&times;</button>
        </div>

        @if ($errors->has('name') || $errors->has('username'))
            <div class="modal-alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="modal-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" placeholder="Contoh: Dedi Mulyadi" value="{{ old('name') }}" required>
            </div>

            <div class="modal-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Contoh: dedi_tani" value="{{ old('username') }}" required>
            </div>

            <div class="modal-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Buat password..." required>
            </div>

            <button type="submit" class="modal-submit">
                Daftar &amp; Masuk (Paket Gratis)
            </button>
        </form>
    </div>
</div>

<script>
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
</script>

</body>
</html>