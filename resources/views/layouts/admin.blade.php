<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Admin Politeknik Negeri Banjarmasin')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alata&family=Instrument+Sans:wght@400;500;600;700&family=Spline+Sans+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-light-surface text-light-on-surface font-body antialiased">
    <header class="bg-light-primary text-light-on-primary border-b-4 border-gold-bright">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="w-10 h-10 shrink-0 rounded bg-light-primary-container flex items-center justify-center border border-gold-bright">
                    <span class="material-symbols-outlined text-gold-bright" aria-hidden="true">school</span>
                </span>
                <span class="flex flex-col">
                    <span class="font-headline text-title-md leading-tight">Politeknik Negeri Banjarmasin</span>
                    <span class="text-body-sm text-light-on-primary-container">Portal Admin</span>
                </span>
            </a>

            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="font-label text-label-md">{{ auth()->user()->name }}</p>
                    <p class="text-body-sm text-light-on-primary-container">{{ ucfirst(auth()->user()->role) }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-light-on-primary-container px-3 py-1.5 font-label text-label-md hover:bg-light-primary-container transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-sm" aria-hidden="true">logout</span>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
        <aside class="lg:col-span-3">
            @php
                $contentLinks = [
                    ['route' => 'admin.hero-slides.index', 'pattern' => 'admin.hero-slides.*', 'label' => 'Hero Slider', 'icon' => 'view_carousel'],
                    ['route' => 'admin.sambutan.edit', 'pattern' => 'admin.sambutan.*', 'label' => 'Sambutan', 'icon' => 'record_voice_over'],
                    ['route' => 'admin.vision-mission.edit', 'pattern' => 'admin.vision-mission.*', 'label' => 'Visi & Misi', 'icon' => 'flag'],
                    ['route' => 'admin.berita.index', 'pattern' => 'admin.berita.*', 'label' => 'Berita', 'icon' => 'newspaper'],
                    ['route' => 'admin.pengumuman.index', 'pattern' => 'admin.pengumuman.*', 'label' => 'Pengumuman', 'icon' => 'campaign'],
                    ['route' => 'admin.study-programs.index', 'pattern' => 'admin.study-programs.*', 'label' => 'Program Studi', 'icon' => 'school'],
                    ['route' => 'admin.facilities.index', 'pattern' => 'admin.facilities.*', 'label' => 'Fasilitas', 'icon' => 'apartment'],
                    ['route' => 'admin.testimonials.index', 'pattern' => 'admin.testimonials.*', 'label' => 'Testimoni', 'icon' => 'format_quote'],
                    ['route' => 'admin.site-links.index', 'pattern' => 'admin.site-links.*', 'label' => 'Tautan', 'icon' => 'link'],
                    ['route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'label' => 'Manajemen Pengguna', 'icon' => 'group'],
                ];

                $editorLinks = [
                    ['route' => 'admin.berita.index', 'pattern' => 'admin.berita.*', 'label' => 'Berita', 'icon' => 'newspaper'],
                    ['route' => 'admin.pengumuman.index', 'pattern' => 'admin.pengumuman.*', 'label' => 'Pengumuman', 'icon' => 'campaign'],
                ];

                $navLinks = auth()->user()->isAdmin() ? $contentLinks : $editorLinks;
            @endphp

            <nav aria-label="Navigasi Admin" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-3 flex flex-col gap-1">
                <a href="{{ route('admin.dashboard') }}"
                   @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
                   class="inline-flex items-center gap-2 rounded-lg px-3 py-2 font-label text-label-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface hover:bg-light-surface-container-low' }}">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                    Dashboard
                </a>

                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       @if (request()->routeIs($link['pattern'])) aria-current="page" @endif
                       class="inline-flex items-center gap-2 rounded-lg px-3 py-2 font-label text-label-lg transition-colors {{ request()->routeIs($link['pattern']) ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface hover:bg-light-surface-container-low' }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $link['icon'] }}</span>
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <main class="lg:col-span-9">
            @if (session('success'))
                <div role="status" class="mb-6 rounded-xl border border-success-container bg-success-container px-4 py-3 text-body-md text-on-success-container">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="mb-6 rounded-xl border border-light-error-container bg-light-error-container px-4 py-3 text-body-md text-light-on-error-container">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-6 rounded-xl border border-light-error-container bg-light-error-container px-4 py-3 text-body-md text-light-on-error-container">
                    <p class="font-title text-title-sm">Periksa kembali isian formulir:</p>
                    <ul class="mt-2 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
