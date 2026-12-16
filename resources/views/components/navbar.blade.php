@php
    $navItems = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'url' => route('profile'), 'active' => request()->routeIs('profile')],
        ['label' => 'Program Studi', 'url' => route('study-programs.index'), 'active' => request()->routeIs('study-programs.*')],
        ['label' => 'Berita', 'url' => route('news.index'), 'active' => request()->routeIs('news.*')],
        ['label' => 'Pengumuman', 'url' => route('home') . '#pengumuman', 'active' => false],
        ['label' => 'Fasilitas', 'url' => route('facilities.index'), 'active' => request()->routeIs('facilities.*')],
    ];
@endphp

<!-- Top Utility Bar -->
<div class="bg-light-primary text-light-on-primary border-b border-light-primary-container">
    <div class="max-w-7xl mx-auto px-page-margin py-2 flex flex-wrap items-center justify-between gap-gutter-sm">
        <div class="hidden lg:flex items-center gap-gutter-md">
            <span class="font-body text-body-sm text-light-on-primary-container flex items-center gap-1.5">
                <span class="material-symbols-outlined text-title-sm text-gold-bright" aria-hidden="true">location_on</span>
                Jl. Brigjen H. Hasan Basri, Kayutangi, Banjarmasin
            </span>
        </div>
        <div class="flex flex-wrap items-center gap-gutter-md sm:gap-gutter-lg">
            <a href="#sistem-informasi" class="font-label text-label-md text-light-on-primary-container hover:text-gold-bright transition-colors duration-state-change">SIAKAD</a>
            <a href="#sistem-informasi" class="font-label text-label-md text-light-on-primary-container hover:text-gold-bright transition-colors duration-state-change">E-Learning</a>
            <a href="#sistem-informasi" class="font-label text-label-md text-light-on-primary-container hover:text-gold-bright transition-colors duration-state-change">SPMB 2026</a>
            <a href="#" class="font-label text-label-md text-gold-bright hover:text-light-on-primary transition-colors duration-state-change flex items-center gap-1">
                <span class="material-symbols-outlined text-title-sm" aria-hidden="true">admin_panel_settings</span>
                Admin Portal
            </a>
        </div>
    </div>
</div>

<!-- Main Navbar -->
<header class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant" x-data="{ open: false }" @keydown.escape.window="open = false">
    <div class="max-w-7xl mx-auto px-page-margin h-20 flex items-center justify-between gap-gutter-md">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-md min-w-0">
            <div class="w-10 h-10 sm:w-11 sm:h-11 shrink-0 rounded bg-light-primary flex items-center justify-center border-2 border-gold-bright">
                <span class="material-symbols-outlined text-headline-md text-gold-bright" aria-hidden="true">school</span>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-headline text-title-md sm:text-title-lg text-light-primary leading-tight truncate">Politeknik Negeri Banjarmasin</span>
                <span class="hidden sm:block font-body text-body-sm text-light-on-surface-variant">Kampus Vokasi Unggul &amp; Berdaya Saing</span>
            </div>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-lg">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}"
                   @if ($item['active']) aria-current="page" @endif
                   class="font-label text-label-lg py-1 transition-colors duration-state-change {{ $item['active'] ? 'text-light-primary border-b-2 border-gold-bright' : 'text-light-on-surface-variant hover:text-light-primary' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-gutter-sm">
            <a href="#sistem-informasi" class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded bg-gold-bright text-on-gold-bright hover:bg-light-secondary hover:text-light-on-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-bright transition-colors duration-state-change ease-state-change">
                <span class="font-label text-label-lg">Portal Akademik</span>
            </a>

            <button type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-navigation"
                    aria-label="Buka menu navigasi"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true" x-show="!open">menu</span>
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true" x-show="open" x-cloak>close</span>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div id="mobile-navigation" x-show="open" x-cloak x-transition class="lg:hidden border-t border-light-outline-variant bg-light-surface-container-lowest">
        <nav aria-label="Navigasi Mobile" class="max-w-7xl mx-auto px-page-margin py-gutter-md flex flex-col gap-1">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}"
                   @click="open = false"
                   @if ($item['active']) aria-current="page" @endif
                   class="px-3 py-2.5 rounded font-label text-label-lg transition-colors duration-state-change {{ $item['active'] ? 'bg-light-surface-container text-light-primary border-l-2 border-gold-bright' : 'text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="#sistem-informasi" @click="open = false" class="mt-gutter-sm inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded bg-gold-bright text-on-gold-bright font-label text-label-lg">
                Portal Akademik
            </a>
        </nav>
    </div>
</header>
