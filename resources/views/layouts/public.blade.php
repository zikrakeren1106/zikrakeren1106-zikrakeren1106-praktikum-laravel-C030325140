<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Politeknik Negeri Banjarmasin')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Politeknik Negeri Banjarmasin — pusat informasi institusi, program studi, fasilitas, berita, dan pengumuman kampus.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alata&family=Instrument+Sans:wght@400;500;600;700&family=Spline+Sans+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body min-h-screen flex flex-col antialiased">
    <x-navbar />

    <main class="flex-1">
        @yield('content')
    </main>

    <x-footer />
</body>
</html>
