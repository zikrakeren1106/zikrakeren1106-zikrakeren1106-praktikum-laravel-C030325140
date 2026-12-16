@extends('layouts.admin')

@section('title', 'Sambutan - Politeknik Negeri Banjarmasin')

@section('content')
    @php
        $inputClass = 'mt-1 block w-full rounded-lg border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary';
        $labelClass = 'block font-label text-label-md text-light-on-surface';
    @endphp

    <div class="flex flex-col gap-6">
        <div>
            <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Konten Publik</span>
            <h1 class="mt-1 font-headline text-2xl sm:text-3xl text-light-primary">Sambutan Pimpinan</h1>
        </div>

        <form method="POST" action="{{ route('admin.sambutan.update') }}" enctype="multipart/form-data" class="flex flex-col gap-5 rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-6">
            @csrf
            @method('PUT')

            <div>
                <label for="eyebrow" class="{{ $labelClass }}">Eyebrow</label>
                <input id="eyebrow" name="eyebrow" type="text" value="{{ old('eyebrow', $sambutan['eyebrow']) }}" class="{{ $inputClass }}">
                @error('eyebrow')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="heading" class="{{ $labelClass }}">Judul</label>
                <input id="heading" name="heading" type="text" value="{{ old('heading', $sambutan['heading']) }}" required class="{{ $inputClass }}">
                @error('heading')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="{{ $labelClass }}">Nama</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $sambutan['name']) }}" required class="{{ $inputClass }}">
                    @error('name')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="role" class="{{ $labelClass }}">Jabatan</label>
                    <input id="role" name="role" type="text" value="{{ old('role', $sambutan['role']) }}" class="{{ $inputClass }}">
                    @error('role')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label for="nip" class="{{ $labelClass }}">NIP</label>
                <input id="nip" name="nip" type="text" value="{{ old('nip', $sambutan['nip']) }}" class="{{ $inputClass }}">
                @error('nip')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="content" class="{{ $labelClass }}">Isi Sambutan</label>
                <textarea id="content" name="content" rows="8" required class="{{ $inputClass }}">{{ old('content', $sambutan['content']) }}</textarea>
                <p class="mt-1 text-body-sm text-light-on-surface-variant">Pisahkan paragraf dengan baris kosong.</p>
                @error('content')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="image" class="{{ $labelClass }}">Foto</label>
                @if (filled($sambutan['image']))
                    <div class="mt-2">
                        <img src="{{ $sambutan['image_url'] }}" alt="Foto saat ini" class="h-32 rounded-lg border border-light-outline-variant object-cover">
                    </div>
                @endif
                <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/*" class="mt-2 block w-full text-body-sm text-light-on-surface-variant">
                <p class="mt-1 text-body-sm text-light-on-surface-variant">Format JPG, JPEG, PNG, atau WEBP, maksimal 2 MB.</p>
                @error('image')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <input type="hidden" name="is_published" value="0">
                <label class="inline-flex items-center gap-2 font-label text-label-md text-light-on-surface">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $sambutan['is_published'] ?? true)) class="rounded border-light-outline-variant text-light-primary">
                    Tampilkan di halaman publik
                </label>
            </div>

            <div class="flex flex-wrap items-center gap-3 border-t border-light-outline-variant pt-4">
                <button type="submit" class="rounded-lg bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">Simpan Sambutan</button>
            </div>
        </form>
    </div>
@endsection
