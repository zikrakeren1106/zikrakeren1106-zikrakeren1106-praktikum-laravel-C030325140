@extends('layouts.admin')

@section('title', 'Edit Testimoni - Politeknik Negeri Banjarmasin')

@section('content')
    <div class="flex flex-col gap-6">
        <h1 class="font-headline text-2xl sm:text-3xl text-light-primary">Edit Testimoni</h1>
        @include('admin.testimonials._form', [
            'action' => route('admin.testimonials.update', $testimonial),
            'method' => 'PUT',
            'submitLabel' => 'Perbarui Testimoni',
        ])
    </div>
@endsection
