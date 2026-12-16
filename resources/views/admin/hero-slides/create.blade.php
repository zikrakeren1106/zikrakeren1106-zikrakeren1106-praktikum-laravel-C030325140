@extends('layouts.admin')

@section('title', 'Tambah Hero Slider - Politeknik Negeri Banjarmasin')

@section('content')
    <div class="flex flex-col gap-6">
        <h1 class="font-headline text-2xl sm:text-3xl text-light-primary">Tambah Hero Slider</h1>
        @include('admin.hero-slides._form', [
            'action' => route('admin.hero-slides.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Slide',
        ])
    </div>
@endsection
