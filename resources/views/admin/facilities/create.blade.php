@extends('layouts.admin')

@section('title', 'Tambah Fasilitas - Politeknik Negeri Banjarmasin')

@section('content')
    <div class="flex flex-col gap-6">
        <h1 class="font-headline text-2xl sm:text-3xl text-light-primary">Tambah Fasilitas</h1>
        @include('admin.facilities._form', [
            'action' => route('admin.facilities.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Fasilitas',
        ])
    </div>
@endsection
