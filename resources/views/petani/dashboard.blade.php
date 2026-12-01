<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Petani</title>
</head>
<body>
    <h1>Dashboard Petani</h1>
    <p>Halo, <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->username }})</p>
    <p>Role: {{ Auth::user()->role }} | Paket Langganan: {{ strtoupper(Auth::user()->plan) }}</p>

    <hr>
    <!-- Area Konten Frontend Petani (Sensor IoT, Kontrol Pompa, Jadwal Tani) -->
    <p><em>[Area konten dashboard petani - siap didesain oleh tim Frontend]</em></p>
    <hr>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Keluar (Logout)</button>
    </form>
</body>
</html>