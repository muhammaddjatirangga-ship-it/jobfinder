@extends('layouts.admin')

@section('title', 'Kelola Lowongan - JobFinder')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Kelola Lowongan</h1>
        <a href="{{ route('admin.jobs.create') }}" class="bg-sky-600 text-white px-4 py-2 rounded hover:bg-sky-700">+ Tambah Lowongan</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-left min-w-[760px]">
            <thead class="bg-slate-50"><tr><th class="px-5 py-3">Judul</th><th class="px-5 py-3">Perusahaan</th><th class="px-5 py-3">Kategori</th><th class="px-5 py-3">Aksi</th></tr></thead>
            <tbody class="divide-y">
                @forelse($jobs as $job)
                    <tr>
                        <td class="px-5 py-4 font-medium">{{ $job->title }}</td>
                        <td class="px-5 py-4">{{ $job->company }}</td>
                        <td class="px-5 py-4">{{ $job->category_name }}</td>
                        <td class="px-5 py-4 flex gap-3">
                            <a href="{{ route('admin.jobs.edit', $job) }}" class="text-sky-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Hapus lowongan ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada lowongan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $jobs->links() }}</div>
@endsection
