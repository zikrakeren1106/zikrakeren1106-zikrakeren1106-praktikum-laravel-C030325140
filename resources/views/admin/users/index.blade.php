@extends('layouts.admin')

@section('title', 'Manajemen Pengguna - Politeknik Negeri Banjarmasin')

@section('content')
    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Administrasi</span>
                <h1 class="mt-1 font-headline text-2xl sm:text-3xl text-light-primary">Manajemen Pengguna</h1>
            </div>
        </div>

        <div class="overflow-x-auto rounded-xl border border-light-outline-variant bg-light-surface-container-lowest">
            <table class="min-w-full divide-y divide-light-outline-variant text-sm">
                <thead class="bg-light-surface-container-low text-left text-xs uppercase tracking-wider text-light-on-surface-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-semibold">Nama</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Email</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-4 py-3 font-medium text-light-on-surface">{{ $user->name }}</td>
                            <td class="px-4 py-3 text-light-on-surface-variant">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full bg-light-surface-container px-2.5 py-0.5 text-xs font-semibold text-light-primary">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-6 text-center text-light-on-surface-variant">Belum ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </div>
@endsection
