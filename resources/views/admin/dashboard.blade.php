@extends('layouts.admin')

@section('title', 'Dashboard Admin - JobFinder')

@section('content')
    <h1 class="text-3xl font-bold mb-8">Dashboard Overview</h1>

    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-lg shadow"><h2 class="text-slate-500">Total Lowongan</h2><p class="text-4xl font-bold text-sky-600">{{ $jobCount }}</p></div>
        <div class="bg-white p-6 rounded-lg shadow"><h2 class="text-slate-500">Total User</h2><p class="text-4xl font-bold text-sky-600">{{ $userCount }}</p></div>
        <div class="bg-white p-6 rounded-lg shadow"><h2 class="text-slate-500">Total Lamaran</h2><p class="text-4xl font-bold text-sky-600">{{ $applicationCount }}</p></div>
    </div>

    <section class="mt-10 bg-white p-6 rounded-lg shadow overflow-x-auto">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Lowongan Terkini</h2>
            <a href="{{ route('admin.jobs.create') }}" class="bg-sky-600 text-white px-4 py-2 rounded text-sm hover:bg-sky-700">+ Tambah Lowongan</a>
        </div>
        <table class="w-full text-left min-w-[560px]">
            <thead><tr class="border-b"><th class="py-2">Judul</th><th class="py-2">Kategori</th><th class="py-2">Aksi</th></tr></thead>
            <tbody>
                @forelse($latestJobs as $job)
                    <tr class="border-b last:border-b-0">
                        <td class="py-3">{{ $job->title }}</td>
                        <td class="py-3">{{ $job->category_name }}</td>
                        <td class="py-3"><a href="{{ route('admin.jobs.edit', $job) }}" class="text-sky-600 hover:underline">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-4 text-center text-slate-500">Belum ada lowongan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
