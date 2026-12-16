@extends('layouts.admin')

@section('title', 'Edit Hero Slider - Politeknik Negeri Banjarmasin')

@section('content')
    <div class="flex flex-col gap-6">
        <h1 class="font-headline text-2xl sm:text-3xl text-light-primary">Edit Hero Slider</h1>
        @include('admin.hero-slides._form', [
            'action' => route('admin.hero-slides.update', $slide),
            'method' => 'PUT',
            'submitLabel' => 'Perbarui Slide',
        ])
    </div>
@endsection
