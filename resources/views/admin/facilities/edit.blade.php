@extends('layouts.admin')

@section('title', 'Edit Fasilitas - Politeknik Negeri Banjarmasin')

@section('content')
    <div class="flex flex-col gap-6">
        <h1 class="font-headline text-2xl sm:text-3xl text-light-primary">Edit Fasilitas</h1>
        @include('admin.facilities._form', [
            'action' => route('admin.facilities.update', $facility),
            'method' => 'PUT',
            'submitLabel' => 'Perbarui Fasilitas',
        ])
    </div>
@endsection
