@extends('layouts.admin')

@section('title', 'Hero Slider - Politeknik Negeri Banjarmasin')

@section('content')
    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Konten Publik</span>
                <h1 class="mt-1 font-headline text-2xl sm:text-3xl text-light-primary">Manajemen Hero Slider</h1>
            </div>
            <a href="{{ route('admin.hero-slides.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                Tambah Slide
            </a>
        </div>

        <form method="GET" action="{{ route('admin.hero-slides.index') }}" class="flex flex-wrap items-center gap-3">
            <label class="relative flex-1 min-w-[200px]">
                <span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2">search</span>
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul, badge, atau deskripsi..." aria-label="Cari hero slider"
                       class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-lowest py-2 pl-10 pr-3 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </label>
            <button type="submit" class="rounded-lg bg-light-primary px-4 py-2 font-label text-label-md text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.hero-slides.index') }}" class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2 font-label text-label-md text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change">Reset</a>
            @endif
        </form>

        <div class="overflow-x-auto rounded-xl border border-light-outline-variant bg-light-surface-container-lowest">
            <table class="min-w-full divide-y divide-light-outline-variant text-sm">
                <thead class="bg-light-surface-container-low text-left text-xs uppercase tracking-wider text-light-on-surface-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-semibold">Urutan</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Judul</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($slides as $slide)
                        <tr>
                            <td class="px-4 py-3 tabular-nums text-light-on-surface-variant">{{ $slide->sort_order }}</td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-light-on-surface">{{ $slide->title }}</p>
                                <p class="mt-0.5 text-xs text-light-on-surface-variant">{{ $slide->badge }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $slide->is_active ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                                    {{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="inline-flex items-center rounded-lg border border-light-outline-variant px-3 py-1.5 font-label text-label-md text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change">Edit</a>
                                    <form method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}" onsubmit="return confirm('Hapus slide ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center rounded-lg border border-light-error-container bg-light-error-container px-3 py-1.5 font-label text-label-md text-light-on-error-container hover:opacity-90 transition-opacity duration-state-change">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-light-on-surface-variant">Belum ada hero slider.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $slides->links() }}
    </div>
@endsection
