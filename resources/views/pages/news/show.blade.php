@extends('layouts.public')

@section('title', $article['title'] . ' — Politeknik Negeri Banjarmasin')
@section('meta_description', $article['excerpt'])

@section('content')
    <div class="py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <!-- Article Main (8 cols) -->
            <article class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
                <div class="flex flex-wrap items-center justify-between gap-gutter-sm pb-gutter-md border-b border-light-outline-variant">
                    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-body text-body-sm text-light-on-surface-variant">
                        <a href="{{ route('home') }}" class="hover:text-light-primary transition-colors duration-state-change">Beranda</a>
                        <span aria-hidden="true">/</span>
                        <a href="{{ route('news.index') }}" class="hover:text-light-primary transition-colors duration-state-change">Berita</a>
                        <span aria-hidden="true">/</span>
                        <span class="text-light-primary">{{ $article['category'] }}</span>
                    </nav>
                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_back</span>
                        Kembali ke Daftar Berita
                    </a>
                </div>

                <header class="flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <span class="px-3 py-1 rounded-full bg-gold-bright text-on-gold-bright font-label text-label-md">{{ $article['category'] }}</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">Diterbitkan {{ $article['date_long'] }}</span>
                    </div>

                    <h1 class="font-headline text-display-md-mobile sm:text-display-md text-light-primary text-balance">{{ $article['title'] }}</h1>

                    <div class="flex flex-wrap items-center justify-between gap-gutter-md text-light-on-surface-variant">
                        <div class="flex items-center gap-gutter-sm">
                            <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">edit_note</span>
                            <span class="font-body text-body-md">Oleh: {{ $article['author'] }}</span>
                        </div>
                        <span class="font-body text-body-sm tabular-nums">Dibaca {{ $article['views'] }} kali</span>
                    </div>
                </header>

                <figure class="flex flex-col gap-gutter-xs">
                    <img src="{{ $article['image'] }}"
                         alt="{{ $article['image_alt'] }}"
                         class="w-full h-64 sm:h-96 object-cover rounded-lg border border-light-outline-variant">
                    @if (filled($article['caption']))
                        <figcaption class="font-body text-body-sm text-light-on-surface-variant">{{ $article['caption'] }}</figcaption>
                    @endif
                </figure>

                <div class="flex flex-col gap-gutter-md max-w-prose">
                    @foreach ($article['content'] as $block)
                        @if ($block['type'] === 'quote')
                            <blockquote class="p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant">
                                <p class="font-body text-body-lg text-light-primary text-pretty">&ldquo;{{ $block['text'] }}&rdquo;</p>
                            </blockquote>
                        @else
                            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $block['text'] }}</p>
                        @endif
                    @endforeach
                </div>

                <footer class="pt-gutter-lg border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                    <div class="flex flex-wrap items-center gap-gutter-xs">
                        <span class="font-label text-label-md text-light-on-surface-variant mr-1">Topik:</span>
                        @foreach ($article['topics'] as $topic)
                            <span class="px-3 py-1 rounded bg-light-surface-container-low font-label text-label-md text-light-primary">{{ $topic }}</span>
                        @endforeach
                    </div>

                    <div x-data="{ copied: false }" class="flex items-center gap-gutter-sm">
                        <button type="button"
                                @click="if (navigator.clipboard) { navigator.clipboard.writeText(window.location.href).catch(() => {}); copied = true; setTimeout(() => copied = false, 2000); }"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low font-label text-label-md transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-title-sm" aria-hidden="true" x-text="copied ? 'check' : 'share'">share</span>
                            <span x-text="copied ? 'Tautan Tersalin' : 'Bagikan Berita'">Bagikan Berita</span>
                        </button>
                    </div>
                </footer>
            </article>

            <!-- Sidebar (4 cols) -->
            <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-sm text-light-primary pb-gutter-sm border-b border-light-outline-variant">Berita Terkait</h2>

                    <div class="flex flex-col gap-gutter-md">
                        @forelse ($related as $item)
                            <a href="{{ route('news.show', $item['slug']) }}" class="group flex gap-gutter-md items-start">
                                <img src="{{ $item['image'] }}"
                                     alt="{{ $item['image_alt'] }}"
                                     class="w-20 h-20 rounded object-cover shrink-0"
                                     loading="lazy">
                                <div class="flex flex-col gap-1">
                                    <span class="font-body text-body-sm text-light-secondary tabular-nums">{{ $item['date_short'] }}</span>
                                    <h3 class="font-title text-title-sm text-light-on-surface group-hover:text-light-primary transition-colors duration-state-change text-balance">{{ $item['title'] }}</h3>
                                </div>
                            </a>
                        @empty
                            <p class="font-body text-body-sm text-light-on-surface-variant">Belum ada berita terkait.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-light-primary text-light-on-primary rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-sm text-gold-bright">{{ $summary['title'] }}</h2>
                    <p class="font-body text-body-md text-light-on-primary-container">{{ $summary['description'] }}</p>
                    <a href="{{ route('study-programs.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded bg-gold-bright text-on-gold-bright font-label text-label-lg hover:bg-light-secondary hover:text-light-on-secondary transition-colors duration-state-change">
                        Lihat Program Studi
                    </a>
                </div>
            </aside>
        </div>
    </div>
@endsection
