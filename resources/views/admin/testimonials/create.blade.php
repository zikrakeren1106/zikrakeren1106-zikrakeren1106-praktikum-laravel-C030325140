@extends('layouts.admin')

@section('title', 'Tambah Testimoni - Politeknik Negeri Banjarmasin')

@section('content')
    <div class="flex flex-col gap-6">
        <h1 class="font-headline text-2xl sm:text-3xl text-light-primary">Tambah Testimoni</h1>
        @include('admin.testimonials._form', [
            'action' => route('admin.testimonials.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Testimoni',
        ])
    </div>
@endsection
