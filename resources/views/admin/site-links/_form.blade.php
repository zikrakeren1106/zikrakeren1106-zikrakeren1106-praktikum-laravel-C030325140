@php
    $inputClass = 'mt-1 block w-full rounded-lg border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary';
    $labelClass = 'block font-label text-label-md text-light-on-surface';
@endphp

<form method="POST" action="{{ $action }}" class="flex flex-col gap-5 rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="label" class="{{ $labelClass }}">Label</label>
        <input id="label" name="label" type="text" value="{{ old('label', $link->label) }}" required class="{{ $inputClass }}">
        @error('label')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="url" class="{{ $labelClass }}">URL</label>
        <input id="url" name="url" type="text" value="{{ old('url', $link->url) }}" required class="{{ $inputClass }}">
        @error('url')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="category" class="{{ $labelClass }}">Kategori</label>
            <input id="category" name="category" type="text" value="{{ old('category', $link->category) }}" class="{{ $inputClass }}">
            @error('category')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="icon" class="{{ $labelClass }}">Ikon Material Symbols</label>
            <input id="icon" name="icon" type="text" value="{{ old('icon', $link->icon) }}" class="{{ $inputClass }}">
            @error('icon')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="sort_order" class="{{ $labelClass }}">Urutan</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $link->sort_order ?? 0) }}" class="{{ $inputClass }}">
            @error('sort_order')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-end">
            <input type="hidden" name="is_active" value="0">
            <label class="inline-flex items-center gap-2 font-label text-label-md text-light-on-surface">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $link->is_active ?? true)) class="rounded border-light-outline-variant text-light-primary">
                Aktif
            </label>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3 border-t border-light-outline-variant pt-4">
        <button type="submit" class="rounded-lg bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">{{ $submitLabel }}</button>
        <a href="{{ route('admin.site-links.index') }}" class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change">Batal</a>
    </div>
</form>
