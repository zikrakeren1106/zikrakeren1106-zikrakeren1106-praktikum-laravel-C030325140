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
        <label for="name" class="{{ $labelClass }}">Nama Fasilitas</label>
        <input id="name" name="name" type="text" value="{{ old('name', $facility->name) }}" required class="{{ $inputClass }}">
        @error('name')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="category" class="{{ $labelClass }}">Kategori</label>
            <input id="category" name="category" type="text" value="{{ old('category', $facility->category) }}" class="{{ $inputClass }}">
            @error('category')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="icon" class="{{ $labelClass }}">Ikon Material Symbols</label>
            <input id="icon" name="icon" type="text" value="{{ old('icon', $facility->icon) }}" class="{{ $inputClass }}">
            @error('icon')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="description" class="{{ $labelClass }}">Deskripsi</label>
        <textarea id="description" name="description" rows="4" class="{{ $inputClass }}">{{ old('description', $facility->description) }}</textarea>
        @error('description')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="points" class="{{ $labelClass }}">Poin Fasilitas</label>
        <textarea id="points" name="points" rows="4" class="{{ $inputClass }}">{{ old('points', implode("\n", is_array($facility->points) ? $facility->points : [])) }}</textarea>
        <p class="mt-1 text-body-sm text-light-on-surface-variant">Tulis satu poin per baris.</p>
        @error('points')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="image" class="{{ $labelClass }}">Gambar</label>
        @if (filled($facility->image))
            <div class="mt-2">
                <img src="{{ \App\Support\MediaStorage::url($facility->image) }}" alt="Gambar saat ini" class="h-32 rounded-lg border border-light-outline-variant object-cover">
            </div>
        @endif
        <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/*" class="mt-2 block w-full text-body-sm text-light-on-surface-variant">
        <p class="mt-1 text-body-sm text-light-on-surface-variant">Format JPG, JPEG, PNG, atau WEBP, maksimal 2 MB.</p>
        @error('image')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="sort_order" class="{{ $labelClass }}">Urutan</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $facility->sort_order ?? 0) }}" class="{{ $inputClass }}">
            @error('sort_order')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-end">
            <input type="hidden" name="is_active" value="0">
            <label class="inline-flex items-center gap-2 font-label text-label-md text-light-on-surface">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $facility->is_active ?? true)) class="rounded border-light-outline-variant text-light-primary">
                Aktif
            </label>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3 border-t border-light-outline-variant pt-4">
        <button type="submit" class="rounded-lg bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">{{ $submitLabel }}</button>
        <a href="{{ route('admin.facilities.index') }}" class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change">Batal</a>
    </div>
</form>
