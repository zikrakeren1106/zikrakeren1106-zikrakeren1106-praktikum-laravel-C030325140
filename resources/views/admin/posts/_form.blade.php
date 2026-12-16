@php
    $inputClass = 'mt-1 block w-full rounded-lg border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary';
    $labelClass = 'block font-label text-label-md text-light-on-surface';
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="flex flex-col gap-5 rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="title" class="{{ $labelClass }}">Judul</label>
        <input id="title" name="title" type="text" value="{{ old('title', $post->title) }}" required class="{{ $inputClass }}">
        @error('title')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="slug" class="{{ $labelClass }}">Slug <span class="font-normal text-light-on-surface-variant">(opsional)</span></label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $post->slug) }}" class="{{ $inputClass }}">
        <p class="mt-1 text-body-sm text-light-on-surface-variant">Kosongkan untuk dibuat otomatis dari judul. Slug harus unik.</p>
        @error('slug')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="category" class="{{ $labelClass }}">Kategori</label>
        <input id="category" name="category" type="text" list="post-categories" value="{{ old('category', $post->category ?? $defaultCategory) }}" class="{{ $inputClass }}">
        <datalist id="post-categories">
            <option value="Akademik"></option>
            <option value="Kerja Sama"></option>
            <option value="Kemahasiswaan"></option>
            <option value="Kegiatan"></option>
            <option value="Prestasi"></option>
            <option value="Pengumuman"></option>
        </datalist>
        @error('category')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="excerpt" class="{{ $labelClass }}">Ringkasan</label>
        <textarea id="excerpt" name="excerpt" rows="3" class="{{ $inputClass }}">{{ old('excerpt', $post->excerpt) }}</textarea>
        @error('excerpt')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="content" class="{{ $labelClass }}">Isi</label>
        <textarea id="content" name="content" rows="10" required class="{{ $inputClass }}">{{ old('content', $post->content) }}</textarea>
        <p class="mt-1 text-body-sm text-light-on-surface-variant">Pisahkan paragraf dengan baris kosong. Awali baris dengan <code>&gt;</code> untuk kutipan.</p>
        @error('content')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="published_at" class="{{ $labelClass }}">Tanggal Terbit</label>
        <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}" class="{{ $inputClass }}">
        <p class="mt-1 text-body-sm text-light-on-surface-variant">Kosongkan atau isi waktu mendatang agar konten tidak tampil di halaman publik.</p>
        @error('published_at')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="image" class="{{ $labelClass }}">Gambar</label>
        @if (filled($post->image))
            <div class="mt-2">
                <img src="{{ \App\Support\MediaStorage::url($post->image) }}" alt="Gambar saat ini" class="h-32 rounded-lg border border-light-outline-variant object-cover">
            </div>
        @endif
        <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/*" class="mt-2 block w-full text-body-sm text-light-on-surface-variant">
        <p class="mt-1 text-body-sm text-light-on-surface-variant">Format JPG, JPEG, PNG, atau WEBP, maksimal 2 MB.</p>
        @error('image')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div class="flex flex-wrap items-center gap-3 border-t border-light-outline-variant pt-4">
        <button type="submit" class="rounded-lg bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">{{ $submitLabel }}</button>
        <a href="{{ route($routePrefix . '.index') }}" class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change">Batal</a>
    </div>
</form>
