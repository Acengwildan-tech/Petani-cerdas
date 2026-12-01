<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Penyuluh</title>
</head>
<body>
    <h1>Dashboard Penyuluh Pertanian</h1>
    <p>Halo, <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->username }})</p>
    <p>Role: {{ Auth::user()->role }}</p>

    <hr>
    <!-- Area Konten Frontend Penyuluh (Rekomendasi & Edukasi Tani) -->
    <p><em>[Area konten dashboard penyuluh - siap didesain oleh tim Frontend]</em></p>
    <hr>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Keluar (Logout)</button>
    </form>
</body>
</html>