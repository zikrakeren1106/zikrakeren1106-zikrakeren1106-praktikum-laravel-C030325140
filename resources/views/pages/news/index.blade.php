@extends('layouts.public')

@section('title', 'Berita & Siaran Pers — Politeknik Negeri Banjarmasin')
@section('meta_description', 'Berita dan siaran pers resmi Politeknik Negeri Banjarmasin: kegiatan akademik, kerja sama industri, riset terapan, dan prestasi mahasiswa.')

@section('content')
    <x-page-header
        :title="$header['title']"
        :subtitle="$header['subtitle']"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita Kampus'],
        ]"
    />

    <!-- Filter & Search Bar -->
    <section class="py-gutter-lg bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col md:flex-row items-stretch md:items-center justify-between gap-gutter-md">
            <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter kategori berita">
                <a href="{{ route('news.index', array_filter(['q' => $search !== '' ? $search : null])) }}"
                   @if ($activeCategory === '' || $activeCategory === 'all') aria-current="page" @endif
                   class="px-4 py-2 rounded font-label text-label-md transition-colors duration-state-change {{ $activeCategory === '' || $activeCategory === 'all' ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container-low' }}">
                    Semua
                </a>

                @foreach ($categories as $category)
                    <a href="{{ route('news.index', array_filter(['category' => $category, 'q' => $search !== '' ? $search : null])) }}"
                       @if ($activeCategory === $category) aria-current="page" @endif
                       class="px-4 py-2 rounded font-label text-label-md transition-colors duration-state-change {{ $activeCategory === $category ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container-low' }}">
                        {{ $category }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('news.index') }}" class="flex items-center gap-gutter-sm w-full md:w-auto">
                @if ($activeCategory !== '' && $activeCategory !== 'all')
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                @endif
                <label class="relative flex items-center flex-1 md:w-80">
                    <span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3.5">search</span>
                    <input id="news-search"
                           type="search"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Cari judul berita..."
                           aria-label="Cari judul berita"
                           class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                </label>
                <button type="submit" class="rounded bg-light-primary px-4 py-2 font-label text-label-md text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">Cari</button>
            </form>
        </div>
    </section>

    <!-- News Grid -->
    <section class="py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
            @if ($articles->isEmpty())
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-section flex flex-col items-center gap-gutter-sm text-center">
                    <span class="material-symbols-outlined text-display-md text-light-outline" aria-hidden="true">search_off</span>
                    <h2 class="font-headline text-headline-sm text-light-primary">Berita tidak ditemukan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($articles as $article)
                        <x-news-card :article="$article" heading-tag="h2" />
                    @endforeach
                </div>
            @endif

            <!-- Pagination -->
            <nav aria-label="Paginasi Berita" class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md pt-gutter-md border-t border-light-outline-variant">
                <span class="font-body text-body-md text-light-on-surface-variant tabular-nums" aria-live="polite">
                    Menampilkan <span class="font-semibold text-light-primary">{{ $articles->firstItem() ?? 0 }}–{{ $articles->lastItem() ?? 0 }}</span> dari <span class="font-semibold text-light-primary">{{ $articles->total() }}</span> berita
                </span>
                <div>
                    {{ $articles->links() }}
                </div>
            </nav>
        </div>
    </section>
@endsection
