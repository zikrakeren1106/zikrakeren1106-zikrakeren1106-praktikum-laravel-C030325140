@extends('layouts.admin')

@section('title', 'Visi & Misi - Politeknik Negeri Banjarmasin')

@section('content')
    @php
        $inputClass = 'mt-1 block w-full rounded-lg border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary';
        $labelClass = 'block font-label text-label-md text-light-on-surface';
    @endphp

    <div class="flex flex-col gap-6">
        <div>
            <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Konten Publik</span>
            <h1 class="mt-1 font-headline text-2xl sm:text-3xl text-light-primary">Visi &amp; Misi</h1>
        </div>

        <form method="POST" action="{{ route('admin.vision-mission.update') }}" class="flex flex-col gap-5 rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-6">
            @csrf
            @method('PUT')

            <div>
                <label for="eyebrow" class="{{ $labelClass }}">Eyebrow</label>
                <input id="eyebrow" name="eyebrow" type="text" value="{{ old('eyebrow', $vision['eyebrow']) }}" class="{{ $inputClass }}">
                @error('eyebrow')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="heading" class="{{ $labelClass }}">Judul</label>
                <input id="heading" name="heading" type="text" value="{{ old('heading', $vision['heading']) }}" required class="{{ $inputClass }}">
                @error('heading')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="content" class="{{ $labelClass }}">Visi</label>
                <textarea id="content" name="content" rows="5" required class="{{ $inputClass }}">{{ old('content', $vision['content']) }}</textarea>
                @error('content')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="missions" class="{{ $labelClass }}">Misi</label>
                <textarea id="missions" name="missions" rows="9" class="{{ $inputClass }}">{{ old('missions', $vision['missions_text']) }}</textarea>
                <p class="mt-1 text-body-sm text-light-on-surface-variant">Tulis satu misi per baris.</p>
                @error('missions')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <input type="hidden" name="is_published" value="0">
                <label class="inline-flex items-center gap-2 font-label text-label-md text-light-on-surface">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $vision['is_published'] ?? true)) class="rounded border-light-outline-variant text-light-primary">
                    Tampilkan di halaman publik
                </label>
            </div>

            <div class="flex flex-wrap items-center gap-3 border-t border-light-outline-variant pt-4">
                <button type="submit" class="rounded-lg bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">Simpan Visi &amp; Misi</button>
            </div>
        </form>
    </div>
@endsection
