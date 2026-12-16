@extends('layouts.admin')

@section('title', 'Edit Pengguna - Politeknik Negeri Banjarmasin')

@section('content')
    <div class="flex flex-col gap-6">
        <div>
            <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Administrasi</span>
            <h1 class="mt-1 font-headline text-2xl sm:text-3xl text-light-primary">Edit Pengguna</h1>
        </div>

        @include('admin.users._form', [
            'action' => route('admin.users.update', $user),
            'method' => 'PUT',
            'submitLabel' => 'Perbarui Pengguna',
        ])
    </div>
@endsection
