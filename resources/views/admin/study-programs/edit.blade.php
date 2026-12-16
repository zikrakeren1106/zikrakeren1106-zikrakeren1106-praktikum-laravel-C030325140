@extends('layouts.admin')

@section('title', 'Edit Program Studi - Politeknik Negeri Banjarmasin')

@section('content')
    <div class="flex flex-col gap-6">
        <h1 class="font-headline text-2xl sm:text-3xl text-light-primary">Edit Program Studi</h1>
        @include('admin.study-programs._form', [
            'action' => route('admin.study-programs.update', $program),
            'method' => 'PUT',
            'submitLabel' => 'Perbarui Program Studi',
        ])
    </div>
@endsection
