<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Petani Cerdas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-slate-800">
    @include('partials.navbar')
    <main class="mx-auto w-full max-w-7xl flex-1 space-y-6 px-4 py-6 sm:px-8">
        @include('partials.hero')
        @yield('content')
    </main>
    @include('partials.footer')
</body>
</html>
