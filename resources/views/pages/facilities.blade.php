@extends('layouts.public')

@section('title', 'Fasilitas Kampus — Politeknik Negeri Banjarmasin')
@section('meta_description', 'Sarana dan prasarana praktik, laboratorium, bengkel, perpustakaan digital, dan teaching factory Politeknik Negeri Banjarmasin.')

@section('content')
    <x-page-header
        :title="$header['title']"
        :subtitle="$header['subtitle']"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Fasilitas'],
        ]"
    />

    <!-- Fasilitas Unggulan -->
    <section class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-6">
                <div class="rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                    <img src="{{ asset($featured['image']) }}"
                         alt="{{ $featured['image_alt'] }}"
                         class="w-full h-72 sm:h-96 object-cover">
                </div>
            </div>

            <div class="lg:col-span-6 flex flex-col gap-gutter-md">
                <x-section-heading
                    :eyebrow="$featured['eyebrow']"
                    :title="$featured['title']"
                    tag="h2"
                />

                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">{{ $featured['description'] }}</p>

                <ul class="flex flex-col gap-gutter-sm">
                    @foreach ($featured['points'] as $point)
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-md text-light-on-surface">{{ $point }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="pt-gutter-sm">
                    <a href="{{ route('study-programs.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded bg-gold-bright text-on-gold-bright hover:bg-light-secondary hover:text-light-on-secondary transition-colors duration-state-change ease-state-change">
                        <span class="font-label text-label-lg">Jelajahi Program Studi</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik Fasilitas -->
    <section class="py-section bg-light-primary text-light-on-primary border-y border-light-primary-container">
        <div class="max-w-7xl mx-auto px-page-margin grid grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
            @foreach ($stats as $stat)
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-headline text-headline-md sm:text-display-md text-gold-bright tabular-nums">{{ $stat['value'] }}</span>
                    <span class="font-body text-body-sm text-light-on-primary-container">{{ $stat['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Daftar Fasilitas -->
    <section class="py-section-lg bg-light-surface-container-low">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
            <x-section-heading
                eyebrow="Sarana & Prasarana"
                title="Daftar Fasilitas Kampus"
                description="Fasilitas yang dapat dimanfaatkan mahasiswa untuk kegiatan akademik, praktik, riset terapan, dan kemahasiswaan."
            />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($facilities as $facility)
                    <article data-component-id="card-interactive-2" data-component-type="card" data-component-variant="interactive-2" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md hover:border-light-primary transition-colors duration-state-change">
                        <div class="flex items-start justify-between gap-gutter-sm">
                            <span class="w-11 h-11 rounded bg-light-surface-container flex items-center justify-center text-light-primary">
                                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $facility['icon'] }}</span>
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary font-label text-label-md">{{ $facility['category'] }}</span>
                        </div>

                        <div class="flex flex-col gap-gutter-sm">
                            <h3 class="font-title text-title-lg text-light-primary">{{ $facility['name'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $facility['description'] }}</p>
                        </div>

                        <ul class="mt-auto pt-gutter-sm border-t border-light-outline-variant flex flex-col gap-1.5">
                            @foreach ($facility['points'] as $point)
                                <li class="flex items-start gap-1.5">
                                    <span class="material-symbols-outlined text-title-sm text-light-secondary" aria-hidden="true">check</span>
                                    <span class="font-body text-body-sm text-light-on-surface">{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
