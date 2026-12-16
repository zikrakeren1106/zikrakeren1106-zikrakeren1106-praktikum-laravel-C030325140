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

    <div x-data="newsDirectory(@js($articles), @js($categories))">
        <!-- Filter & Search Bar -->
        <section class="py-gutter-lg bg-light-surface-container-lowest border-b border-light-outline-variant">
            <div class="max-w-7xl mx-auto px-page-margin flex flex-col md:flex-row items-stretch md:items-center justify-between gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter kategori berita">
                    <button type="button"
                            @click="setCategory('all')"
                            :class="active === 'all' ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container-low'"
                            class="px-4 py-2 rounded font-label text-label-md transition-colors duration-state-change">
                        Semua
                    </button>

                    @foreach ($categories as $category)
                        <button type="button"
                                @click="setCategory('{{ $category }}')"
                                :class="active === '{{ $category }}' ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container-low'"
                                class="px-4 py-2 rounded font-label text-label-md transition-colors duration-state-change">
                            {{ $category }}
                        </button>
                    @endforeach
                </div>

                <label class="relative flex items-center w-full md:w-80">
                    <span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3.5">search</span>
                    <input id="news-search"
                           type="search"
                           x-model="query"
                           placeholder="Cari judul berita..."
                           aria-label="Cari judul berita"
                           class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                </label>
            </div>
        </section>

        <!-- News Grid -->
        <section class="py-section bg-light-surface">
            <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($articles as $article)
                        <div x-show="filteredSlugs.includes('{{ $article['slug'] }}')" class="h-full">
                            <x-news-card :article="$article" heading-tag="h2" />
                        </div>
                    @endforeach
                </div>

                <div x-show="filtered.length === 0" x-cloak class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-section flex flex-col items-center gap-gutter-sm text-center">
                    <span class="material-symbols-outlined text-display-md text-light-outline" aria-hidden="true">search_off</span>
                    <h2 class="font-headline text-headline-sm text-light-primary">Berita tidak ditemukan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                </div>

                <!-- Pagination -->
                <nav aria-label="Paginasi Berita" class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md pt-gutter-md border-t border-light-outline-variant">
                    <span class="font-body text-body-md text-light-on-surface-variant tabular-nums" aria-live="polite">
                        Menampilkan <span class="font-semibold text-light-primary" x-text="filtered.length">{{ count($articles) }}</span> dari {{ count($articles) }} berita
                    </span>
                    <div class="flex items-center gap-gutter-xs">
                        <button type="button" disabled aria-disabled="true" class="px-3.5 py-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant font-label text-label-md opacity-60 cursor-not-allowed">Sebelumnya</button>
                        <button type="button" aria-current="page" class="px-3.5 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md tabular-nums">1</button>
                        <button type="button" disabled aria-disabled="true" class="px-3.5 py-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant font-label text-label-md opacity-60 cursor-not-allowed">Berikutnya</button>
                    </div>
                </nav>
            </div>
        </section>
    </div>
@endsection
