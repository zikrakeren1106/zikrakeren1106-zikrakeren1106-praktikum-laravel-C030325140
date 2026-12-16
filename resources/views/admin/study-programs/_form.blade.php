@php
    $inputClass = 'mt-1 block w-full rounded-lg border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary';
    $labelClass = 'block font-label text-label-md text-light-on-surface';
@endphp

<form method="POST" action="{{ $action }}" class="flex flex-col gap-5 rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="code" class="{{ $labelClass }}">Kode</label>
            <input id="code" name="code" type="text" value="{{ old('code', $program->code) }}" required class="{{ $inputClass }}">
            @error('code')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="degree" class="{{ $labelClass }}">Jenjang</label>
            <select id="degree" name="degree" required class="{{ $inputClass }}">
                <option value="D3" @selected(old('degree', $program->degree) === 'D3')>D3 — Diploma Tiga</option>
                <option value="D4" @selected(old('degree', $program->degree) === 'D4')>D4 — Sarjana Terapan</option>
            </select>
            @error('degree')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="name" class="{{ $labelClass }}">Nama Program Studi</label>
        <input id="name" name="name" type="text" value="{{ old('name', $program->name) }}" required class="{{ $inputClass }}">
        @error('name')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="department" class="{{ $labelClass }}">Jurusan</label>
        <input id="department" name="department" type="text" value="{{ old('department', $program->department) }}" required class="{{ $inputClass }}">
        @error('department')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="accreditation" class="{{ $labelClass }}">Akreditasi</label>
            <input id="accreditation" name="accreditation" type="text" value="{{ old('accreditation', $program->accreditation) }}" class="{{ $inputClass }}">
            @error('accreditation')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="icon" class="{{ $labelClass }}">Ikon Material Symbols</label>
            <input id="icon" name="icon" type="text" value="{{ old('icon', $program->icon) }}" class="{{ $inputClass }}">
            @error('icon')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="description" class="{{ $labelClass }}">Deskripsi</label>
        <textarea id="description" name="description" rows="4" class="{{ $inputClass }}">{{ old('description', $program->description) }}</textarea>
        @error('description')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="sort_order" class="{{ $labelClass }}">Urutan</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $program->sort_order ?? 0) }}" class="{{ $inputClass }}">
            @error('sort_order')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-end">
            <input type="hidden" name="is_active" value="0">
            <label class="inline-flex items-center gap-2 font-label text-label-md text-light-on-surface">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $program->is_active ?? true)) class="rounded border-light-outline-variant text-light-primary">
                Aktif
            </label>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3 border-t border-light-outline-variant pt-4">
        <button type="submit" class="rounded-lg bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">{{ $submitLabel }}</button>
        <a href="{{ route('admin.study-programs.index') }}" class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change">Batal</a>
    </div>
</form>
