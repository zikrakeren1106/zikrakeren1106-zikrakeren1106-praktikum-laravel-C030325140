@extends('layouts.public')

@section('title', 'Program Studi — Politeknik Negeri Banjarmasin')
@section('meta_description', 'Daftar program studi Diploma Tiga dan Sarjana Terapan di Politeknik Negeri Banjarmasin.')

@section('content')
    <x-page-header
        :title="$header['title']"
        :subtitle="$header['subtitle']"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Program Studi'],
        ]"
    />

    <section class="py-section bg-light-surface" x-data="studyProgramFilter(@js($programs), @js($degrees))">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">{{ $header['eyebrow'] }}</span>
                    <h2 class="font-headline text-headline-lg text-light-primary">Pilihan Jenjang &amp; Program Studi</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant" aria-live="polite">
                        Menampilkan <span class="font-semibold text-light-primary tabular-nums" x-text="filtered.length">{{ count($programs) }}</span> program studi
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter jenjang program studi">
                    <template x-for="degree in degrees" :key="degree.value">
                        <button type="button"
                                @click="active = degree.value"
                                :aria-pressed="active === degree.value ? 'true' : 'false'"
                                class="px-4 py-2 rounded font-label text-label-md transition-colors duration-state-change"
                                :class="active === degree.value ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container-low'">
                            <span x-text="degree.label"></span>
                            <span class="ml-1 tabular-nums opacity-70" x-text="'(' + countFor(degree.value) + ')'"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($programs as $program)
                    <div x-show="active === 'all' || active === '{{ $program['degree'] }}'" class="h-full">
                        <article data-component-id="card-interactive-2" data-component-type="card" data-component-variant="interactive-2" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-light-primary transition-colors duration-state-change">
                            <div class="flex flex-col gap-gutter-sm">
                                <div class="flex items-center justify-between gap-gutter-sm">
                                    <span class="w-10 h-10 rounded bg-light-surface-container flex items-center justify-center text-light-primary">
                                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $program['icon'] }}</span>
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-md">{{ $program['accreditation'] }}</span>
                                </div>

                                <div class="flex flex-wrap items-center gap-gutter-sm">
                                    <span class="px-2 py-0.5 rounded bg-light-surface-container-low font-mono text-mono-md text-light-primary">{{ $program['code'] }}</span>
                                    <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">{{ $program['degree_label'] }}</span>
                                </div>

                                <h3 class="font-title text-title-lg text-light-primary text-balance">{{ $program['name'] }}</h3>
                                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $program['department'] }}</p>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $program['description'] }}</p>
                            </div>

                            <div class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                                <span class="font-body text-body-sm text-light-on-surface-variant">Jenjang {{ $program['degree'] }}</span>
                                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">school</span>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
