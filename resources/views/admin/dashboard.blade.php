<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
</head>
<body>
    <h1>Dashboard Administrator</h1>
    <p>Halo, <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->username }})</p>
    <p>Role: {{ Auth::user()->role }}</p>

    <hr>
    <!-- Area Konten Frontend Admin (Kelola User & Paket Langganan) -->
    <p><em>[Area konten dashboard admin - siap didesain oleh tim Frontend]</em></p>
    <hr>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Keluar (Logout)</button>
    </form>
</body>
</html>