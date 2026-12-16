@extends('layouts.public')

@section('title', 'Profil Institusi — Politeknik Negeri Banjarmasin')
@section('meta_description', 'Profil, visi, misi, dan sambutan pimpinan Politeknik Negeri Banjarmasin.')

@section('content')
    <x-page-header
        :title="$profile['title']"
        :subtitle="$profile['subtitle']"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Profil'],
        ]"
    />

    <!-- Tentang Poliban -->
    <section class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-5">
                <div class="rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                    <img src="{{ asset($profile['about']['image']) }}"
                         alt="{{ $profile['about']['image_alt'] }}"
                         class="w-full h-80 lg:h-[420px] object-cover">
                </div>
            </div>

            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <x-section-heading
                    :eyebrow="$profile['about']['eyebrow']"
                    :title="$profile['about']['heading']"
                />

                @foreach ($profile['about']['paragraphs'] as $paragraph)
                    <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">{{ $paragraph }}</p>
                @endforeach

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-sm">
                    @foreach ($profile['about']['identity'] as $item)
                        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md">
                            <dt class="font-label text-label-md text-light-on-surface-variant uppercase tracking-wider">{{ $item['label'] }}</dt>
                            <dd class="font-title text-title-sm text-light-primary mt-1">{{ $item['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section class="py-section-lg bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
            <x-section-heading
                :eyebrow="$profile['vision']['eyebrow']"
                :title="$profile['vision']['heading']"
            />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
                <div class="lg:col-span-5 bg-light-primary text-light-on-primary rounded-xl p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-md">
                    <span class="material-symbols-outlined text-headline-md text-gold-bright" aria-hidden="true">visibility</span>
                    <h3 class="font-headline text-headline-sm text-gold-bright">Visi</h3>
                    <p class="font-body text-body-lg text-light-on-primary text-pretty">{{ $profile['vision']['vision'] }}</p>
                </div>

                <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-headline-md text-light-secondary" aria-hidden="true">flag</span>
                        <h3 class="font-headline text-headline-sm text-light-primary">Misi</h3>
                    </div>
                    <ol class="flex flex-col gap-gutter-md">
                        @foreach ($profile['vision']['missions'] as $mission)
                            <li class="flex items-start gap-gutter-md">
                                <span class="inline-flex items-center justify-center w-7 h-7 shrink-0 rounded-full bg-gold-bright text-on-gold-bright font-label text-label-md tabular-nums">{{ $loop->iteration }}</span>
                                <p class="font-body text-body-md text-light-on-surface text-pretty">{{ $mission }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik Institusi -->
    <section class="py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin grid grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
            @foreach ($profile['stats'] as $stat)
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-sm">
                    <span class="font-headline text-display-md-mobile sm:text-display-md text-light-primary tabular-nums">{{ $stat['value'] }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">{{ $stat['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Sambutan Direktur -->
    <section class="py-section-lg bg-light-surface-container-lowest border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-4">
                <div class="rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                    <img src="{{ asset($profile['director']['image']) }}"
                         alt="{{ $profile['director']['image_alt'] }}"
                         class="w-full h-80 sm:h-96 object-cover object-top"
                         loading="lazy">
                </div>
            </div>

            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">{{ $profile['director']['eyebrow'] }}</span>
                <h2 class="font-headline text-display-md-mobile sm:text-display-md text-light-primary text-balance">{{ $profile['director']['heading'] }}</h2>
                <blockquote class="border-l-4 border-gold-bright pl-gutter-md">
                    <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">&ldquo;{{ $profile['director']['quote'] }}&rdquo;</p>
                </blockquote>
                <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
                    <div>
                        <p class="font-title text-title-lg text-light-primary">{{ $profile['director']['name'] }}</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $profile['director']['role'] }}</p>
                    </div>
                    <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $profile['director']['nip'] }}</span>
                </div>
            </div>
        </div>
    </section>
@endsection
