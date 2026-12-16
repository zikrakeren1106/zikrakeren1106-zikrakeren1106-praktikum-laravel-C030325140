@extends('layouts.admin')

@section('title', 'Tambah Program Studi - Politeknik Negeri Banjarmasin')

@section('content')
    <div class="flex flex-col gap-6">
        <h1 class="font-headline text-2xl sm:text-3xl text-light-primary">Tambah Program Studi</h1>
        @include('admin.study-programs._form', [
            'action' => route('admin.study-programs.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Program Studi',
        ])
    </div>
@endsection
