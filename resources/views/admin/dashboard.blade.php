@extends('layouts.admin')

@section('title', 'Dashboard Admin - Politeknik Negeri Banjarmasin')

@section('content')
    <div class="flex flex-col gap-6">
        <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-6">
            <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Dashboard</span>
            <h1 class="mt-1 font-headline text-2xl sm:text-3xl text-light-primary">Selamat datang, {{ $user->name }}</h1>
            <p class="mt-2 text-body-md text-light-on-surface-variant">
                Anda masuk sebagai <span class="font-semibold text-light-on-surface">{{ ucfirst($user->role) }}</span>.
            </p>
        </section>

        @if ($user->isAdmin())
            <section class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('admin.users.index') }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-6 hover:border-light-primary transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-headline-md text-light-primary" aria-hidden="true">group</span>
                    <h2 class="mt-3 font-title text-title-lg text-light-primary">Manajemen Pengguna</h2>
                    <p class="mt-1 text-body-sm text-light-on-surface-variant">Lihat daftar akun admin dan editor portal.</p>
                </a>
            </section>
        @else
            <section class="rounded-xl border border-light-outline-variant bg-light-surface-container-low p-6">
                <p class="text-body-md text-light-on-surface">
                    Sebagai Editor, akses Anda terbatas pada pengelolaan berita dan pengumuman.
                </p>
            </section>
        @endif
    </div>
@endsection
