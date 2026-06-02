@extends('layouts.admin')

@section('title', 'Kelola User - JobFinder')

@section('content')
    <h1 class="text-3xl font-bold mb-8">Kelola User</h1>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-left min-w-[640px]">
            <thead class="bg-slate-50"><tr><th class="px-5 py-3">Nama</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Role</th><th class="px-5 py-3">Lamaran</th></tr></thead>
            <tbody class="divide-y">
                @forelse($users as $user)
                    <tr>
                        <td class="px-5 py-4 font-medium">{{ $user->name }}</td>
                        <td class="px-5 py-4">{{ $user->email }}</td>
                        <td class="px-5 py-4">{{ ucfirst($user->role) }}</td>
                        <td class="px-5 py-4">{{ $user->applications_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada user.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $users->links() }}</div>
@endsection
