@extends('layouts.public')

@section('title', 'Beranda — Politeknik Negeri Banjarmasin')
@section('meta_description', 'Portal resmi Politeknik Negeri Banjarmasin — pendidikan tinggi vokasi D3 dan Sarjana Terapan dengan kurikulum berbasis proyek dan kemitraan industri.')

@section('content')
    @php
        $defaultSlide = [
            'badge' => '',
            'title' => 'Politeknik Negeri Banjarmasin',
            'description' => '',
            'image' => asset('images/hero_campus.jpg'),
            'image_alt' => 'Gedung Utama Politeknik Negeri Banjarmasin',
        ];
        $heroSlidesForJs = count($heroSlides) > 0 ? array_values($heroSlides) : [$defaultSlide];
        $firstSlide = $heroSlidesForJs[0];
    @endphp

    <!-- Hero Slider -->
    <section aria-label="Sorotan Utama" class="relative bg-light-primary text-light-on-primary overflow-hidden" x-data="heroSlider(@js($heroSlidesForJs))">
        <div class="max-w-7xl mx-auto px-page-margin py-section-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-6 flex flex-col gap-gutter-lg z-10">
                <div class="inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-light-primary-container border border-gold-bright">
                    <span class="w-2 h-2 rounded-full bg-gold-bright" aria-hidden="true"></span>
                    <span class="font-label text-label-md text-gold-bright" x-text="slide.badge">{{ $firstSlide['badge'] }}</span>
                </div>

                <h1 class="font-headline text-display-lg-mobile sm:text-display-lg text-light-on-primary text-balance" x-text="slide.title">
                    {{ $firstSlide['title'] }}
                </h1>

                <p class="font-body text-body-lg text-light-on-primary-container max-w-prose text-pretty" x-text="slide.description">
                    {{ $firstSlide['description'] }}
                </p>

                <div class="flex flex-wrap items-center gap-gutter-md">
                    <a href="{{ route('study-programs.index') }}" data-component-id="button-accent" data-component-type="button" data-component-variant="accent" class="inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded bg-gold-bright text-on-gold-bright hover:bg-light-secondary hover:text-light-on-secondary transition-colors duration-state-change ease-state-change">
                        <span class="font-label text-label-lg">Jelajahi Program Studi</span>
                    </a>
                    <a href="{{ route('news.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded border border-light-on-primary-container text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                        <span class="font-label text-label-lg">Baca Berita Kampus</span>
                    </a>
                </div>

                <!-- Slider Controls -->
                <div class="flex items-center gap-gutter-md pt-gutter-sm">
                    <button type="button" @click="prev()" aria-label="Slide sebelumnya" class="w-9 h-9 rounded border border-light-on-primary-container flex items-center justify-center text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                    </button>
                    <div class="flex items-center gap-2" role="tablist" aria-label="Pilih slide">
                        <template x-for="(item, index) in slides" :key="index">
                            <button type="button"
                                    role="tab"
                                    @click="go(index)"
                                    :aria-label="'Slide ' + (index + 1)"
                                    :aria-selected="current === index ? 'true' : 'false'"
                                    class="h-2 rounded-full transition-all duration-state-change"
                                    :class="current === index ? 'w-8 bg-gold-bright' : 'w-2.5 bg-light-primary-container hover:bg-gold-bright'"></button>
                        </template>
                    </div>
                    <button type="button" @click="next()" aria-label="Slide berikutnya" class="w-9 h-9 rounded border border-light-on-primary-container flex items-center justify-center text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                    </button>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-xl overflow-hidden border border-light-primary-container bg-light-primary-container">
                    <img :src="slide.image"
                         :alt="slide.image_alt"
                         src="{{ $firstSlide['image'] }}"
                         alt="{{ $firstSlide['image_alt'] }}"
                         class="w-full h-64 sm:h-96 object-cover">
                </div>
            </div>
        </div>

        <!-- Quick Stats Bar -->
        <div class="bg-light-primary-container border-t border-light-primary">
            <div class="max-w-7xl mx-auto px-page-margin py-gutter-lg grid grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
                @foreach ($stats as $stat)
                    <div class="flex flex-col">
                        <span class="font-headline text-headline-md text-gold-bright tabular-nums">{{ $stat['value'] }}</span>
                        <span class="font-body text-body-sm text-light-on-primary-container">{{ $stat['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Sambutan Pimpinan -->
    <section id="sambutan" class="py-section-lg bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-4">
                <div class="rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                    <img src="{{ $welcome['image'] }}"
                         alt="{{ $welcome['image_alt'] }}"
                         class="w-full h-80 sm:h-96 object-cover object-top"
                         loading="lazy">
                </div>
            </div>
            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">{{ $welcome['eyebrow'] }}</span>
                <h2 class="font-headline text-display-md-mobile sm:text-display-md text-light-primary text-balance">{{ $welcome['title'] }}</h2>

                @foreach ($welcome['paragraphs'] as $paragraph)
                    <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty first-of-type:text-body-lg last-of-type:text-body-md">{{ $paragraph }}</p>
                @endforeach

                <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
                    <div>
                        <p class="font-title text-title-lg text-light-primary">{{ $welcome['name'] }}</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $welcome['role'] }}</p>
                    </div>
                    <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $welcome['nip'] }}</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Berita & Pengumuman -->
    <section id="pengumuman" class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <!-- Berita Terbaru (8 cols) -->
            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Kabar Kampus</span>
                        <h2 class="font-headline text-headline-lg text-light-primary">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('news.index') }}" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                        <span class="font-label text-label-lg">Lihat Semua Berita</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                    @foreach ($latestNews as $article)
                        <x-news-card :article="$article" />
                    @endforeach
                </div>
            </div>

            <!-- Pengumuman Resmi (4 cols) -->
            <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                <div class="flex items-center justify-between">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Informasi Penting</span>
                        <h2 class="font-headline text-headline-lg text-light-primary">Pengumuman</h2>
                    </div>
                    <span role="status" class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full bg-gold-bright text-on-gold-bright tabular-nums">
                        <span class="font-label text-label-md">{{ count($announcements) }}</span>
                    </span>
                </div>

                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg divide-y divide-light-outline-variant">
                    @foreach ($announcements as $announcement)
                        <a href="{{ route('news.show', $announcement['slug']) }}" class="block p-gutter-md hover:bg-light-surface-container-low transition-colors duration-state-change">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="font-mono text-mono-md text-light-secondary tabular-nums">{{ $announcement['date'] }}</span>
                                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">arrow_outward</span>
                            </div>
                            <h3 class="font-title text-title-sm text-light-on-surface text-balance">{{ $announcement['title'] }}</h3>
                        </a>
                    @endforeach
                </div>
            </aside>
        </div>
    </section>

    <!-- Program Studi -->
    <section id="program-studi" class="py-section-lg bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Pendidikan Vokasi</span>
                    <h2 class="font-headline text-headline-lg text-light-primary text-balance">Jurusan &amp; Program Studi Unggulan</h2>
                </div>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-md text-pretty">
                    Lima jurusan terakreditasi dengan kurikulum 60% praktik laboratorium dan bengkel industri.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($departments as $department)
                    <article data-component-id="card-interactive-2" data-component-type="card" data-component-variant="interactive-2" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-light-primary transition-colors duration-state-change">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="w-10 h-10 rounded bg-light-surface-container flex items-center justify-center text-light-primary">
                                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $department['icon'] }}</span>
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-md">{{ $department['accreditation'] }}</span>
                            </div>
                            <h3 class="font-title text-title-lg text-light-primary">{{ $department['name'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $department['description'] }}</p>
                        </div>
                        <a href="{{ route('study-programs.index') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                            Lihat Kurikulum
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Fasilitas & Testimoni -->
    <section id="fasilitas" class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <!-- Fasilitas -->
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">{{ $facilityHighlight['eyebrow'] }}</span>
                    <h2 class="font-headline text-headline-lg text-light-primary text-balance">{{ $facilityHighlight['title'] }}</h2>
                </div>

                <div class="rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                    <img src="{{ $facilityHighlight['image'] }}"
                         alt="{{ $facilityHighlight['image_alt'] }}"
                         class="w-full h-64 sm:h-72 object-cover"
                         loading="lazy">
                    <div class="p-gutter-lg grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
                        @foreach ($facilityHighlight['items'] as $item)
                            <div class="flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">{{ $item['icon'] }}</span>
                                <div>
                                    <p class="font-title text-title-sm text-light-on-surface">{{ $item['title'] }}</p>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $item['subtitle'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="px-gutter-lg pb-gutter-lg">
                        <a href="{{ route('facilities.index') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                            Lihat Semua Fasilitas
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Testimoni -->
            <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">{{ $testimonial['eyebrow'] }}</span>
                    <h2 class="font-headline text-headline-lg text-light-primary">{{ $testimonial['title'] }}</h2>
                </div>

                <article class="bg-light-primary text-light-on-primary rounded-xl p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
                    <span class="material-symbols-outlined text-display-md text-gold-bright" aria-hidden="true">format_quote</span>
                    <p class="font-body text-body-lg text-light-on-primary text-pretty">&ldquo;{{ $testimonial['quote'] }}&rdquo;</p>
                    <div class="flex items-center gap-gutter-md pt-gutter-md border-t border-light-primary-container">
                        <img src="{{ $testimonial['image'] }}"
                             alt="{{ $testimonial['image_alt'] }}"
                             class="w-12 h-12 rounded-full object-cover border-2 border-gold-bright"
                             loading="lazy">
                        <div>
                            <p class="font-title text-title-md text-light-on-primary">{{ $testimonial['name'] }}</p>
                            <p class="font-body text-body-sm text-light-on-primary-container">{{ $testimonial['role'] }}</p>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection
