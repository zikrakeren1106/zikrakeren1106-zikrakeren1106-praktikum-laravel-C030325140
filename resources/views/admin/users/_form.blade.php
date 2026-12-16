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
        <label for="name" class="{{ $labelClass }}">Nama</label>
        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="{{ $inputClass }}">
        @error('name')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="email" class="{{ $labelClass }}">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="{{ $inputClass }}">
        @error('email')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="role" class="{{ $labelClass }}">Role</label>
        <select id="role" name="role" required class="{{ $inputClass }}">
            <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor — berita dan pengumuman</option>
            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin — seluruh modul</option>
        </select>
        @error('role')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="password" class="{{ $labelClass }}">Password @if ($method !== 'POST')<span class="font-normal text-light-on-surface-variant">(kosongkan jika tidak diubah)</span>@endif</label>
        <input id="password" name="password" type="password" autocomplete="new-password" @if ($method === 'POST') required @endif class="{{ $inputClass }}">
        <p class="mt-1 text-body-sm text-light-on-surface-variant">Minimal 8 karakter.</p>
        @error('password')<p class="mt-1 text-sm text-light-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="password_confirmation" class="{{ $labelClass }}">Konfirmasi Password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" @if ($method === 'POST') required @endif class="{{ $inputClass }}">
    </div>

    <div class="flex flex-wrap items-center gap-3 border-t border-light-outline-variant pt-4">
        <button type="submit" class="rounded-lg bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">{{ $submitLabel }}</button>
        <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change">Batal</a>
    </div>
</form>
