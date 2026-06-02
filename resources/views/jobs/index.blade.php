@extends('layouts.app')

@section('title', 'Lowongan - JobFinder')

@section('content')
    @include('partials.nav')

    <main class="container mx-auto py-12 px-6">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-8">
            <div>
                <h1 class="text-3xl font-extrabold">Daftar Lowongan</h1>
                <p class="text-slate-400 mt-2">Cari pekerjaan berdasarkan kategori yang tersedia.</p>
            </div>
            <form action="{{ route('jobs.index') }}" method="GET" class="flex gap-3">
                <select name="kategori" class="bg-slate-900 border border-slate-800 rounded-lg px-4 py-3 text-slate-300">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" @selected($selectedCategory === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="bg-sky-500 hover:bg-sky-600 px-5 py-3 rounded-lg font-bold">Filter</button>
            </form>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($jobs as $job)
                <article class="bg-slate-900 p-6 rounded-xl border border-slate-800 hover:border-sky-500 transition">
                    <p class="text-xs uppercase text-sky-400 font-bold mb-2">{{ $job->category_name }}</p>
                    <h2 class="font-bold text-xl mb-2">{{ $job->title }}</h2>
                    <p class="text-slate-400 text-sm">{{ $job->company }} &bull; {{ $job->location }}</p>
                    <p class="text-slate-300 mt-3">{{ $job->salary }}</p>
                    <a href="{{ route('jobs.show', $job) }}" class="mt-5 block w-full text-center py-2 border border-sky-500 text-sky-500 hover:bg-sky-500 hover:text-white rounded-lg transition">Lihat Selengkapnya</a>
                </article>
            @empty
                <p class="text-slate-500 col-span-full text-center">Lowongan belum tersedia.</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $jobs->links() }}</div>
    </main>
@endsection
