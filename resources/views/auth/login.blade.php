@extends('layouts.auth')

@section('title', 'Masuk - Portal Admin Politeknik Negeri Banjarmasin')

@section('content')
    <main class="min-h-screen flex items-center justify-center px-4 py-10 bg-light-surface-container-low">
        <div class="w-full max-w-md bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-6 sm:p-8 shadow-sm">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-11 h-11 shrink-0 rounded bg-light-primary flex items-center justify-center border-2 border-gold-bright">
                    <span class="material-symbols-outlined text-gold-bright" aria-hidden="true">school</span>
                </div>
                <div>
                    <p class="font-headline text-title-md text-light-primary leading-tight">Politeknik Negeri Banjarmasin</p>
                    <p class="text-body-sm text-light-on-surface-variant">Portal Admin</p>
                </div>
            </div>

            <h1 class="font-headline text-headline-md text-light-primary">Masuk ke Portal Admin</h1>
            <p class="mt-2 text-body-md text-light-on-surface-variant">Gunakan akun admin atau editor yang terdaftar.</p>

            @if (session('status'))
                <div role="status" class="mt-6 rounded-lg border border-success-container bg-success-container px-4 py-3 text-body-sm text-on-success-container">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mt-6 rounded-lg border border-light-error-container bg-light-error-container px-4 py-3 text-body-sm text-light-on-error-container">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 flex flex-col gap-4">
                @csrf

                <div class="flex flex-col gap-1.5">
                    <label for="email" class="font-label text-label-md text-light-on-surface">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="nama@poliban.ac.id"
                        class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/60 focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20 @error('email') border-light-error @enderror"
                    >
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="password" class="font-label text-label-md text-light-on-surface">Kata Sandi</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20 @error('password') border-light-error @enderror"
                    >
                </div>

                <label class="inline-flex items-center gap-2 text-body-sm text-light-on-surface-variant">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        @checked(old('remember'))
                        class="h-4 w-4 rounded border-light-outline-variant text-light-primary focus:ring-light-primary"
                    >
                    Ingat saya
                </label>

                <button
                    type="submit"
                    class="mt-2 inline-flex w-full items-center justify-center rounded-lg bg-gold-bright px-5 py-2.5 font-label text-label-lg text-on-gold-bright hover:bg-light-secondary hover:text-light-on-secondary transition-colors duration-state-change"
                >
                    Masuk
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-light-outline-variant">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1 font-label text-label-md text-light-primary hover:text-light-secondary transition-colors">
                    <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_back</span>
                    Kembali ke Portal Publik
                </a>
            </div>
        </div>
    </main>
@endsection
