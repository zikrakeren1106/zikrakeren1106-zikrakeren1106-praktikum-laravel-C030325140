@extends('layouts.admin')

@section('title', 'Tambah ' . $label . ' - Politeknik Negeri Banjarmasin')

@section('content')
    <div class="flex flex-col gap-6">
        <div>
            <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Konten Publik</span>
            <h1 class="mt-1 font-headline text-2xl sm:text-3xl text-light-primary">Tambah {{ $label }}</h1>
        </div>

        @include('admin.posts._form', [
            'action' => route($routePrefix . '.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan ' . $label,
        ])
    </div>
@endsection
