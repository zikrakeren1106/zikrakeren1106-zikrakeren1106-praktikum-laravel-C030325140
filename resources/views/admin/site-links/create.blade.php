@extends('layouts.admin')

@section('title', 'Tambah Tautan - Politeknik Negeri Banjarmasin')

@section('content')
    <div class="flex flex-col gap-6">
        <h1 class="font-headline text-2xl sm:text-3xl text-light-primary">Tambah Tautan</h1>
        @include('admin.site-links._form', [
            'action' => route('admin.site-links.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Tautan',
        ])
    </div>
@endsection
