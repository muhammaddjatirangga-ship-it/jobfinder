@extends('layouts.app')

@section('title', 'JobFinder - Cari Pekerjaan Impianmu')

@section('content')
    @include('partials.nav')

    <section class="py-20 text-center container mx-auto px-6">
        <h1 class="text-4xl sm:text-5xl font-extrabold mb-6">Temukan Pekerjaan Impianmu</h1>
        <p class="text-slate-400 mb-10">Ribuan lowongan kerja terbaru menunggumu.</p>

        <div class="max-w-xl mx-auto">
            <form action="{{ route('jobs.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 p-2 bg-slate-900 rounded-xl border border-slate-800 shadow-lg">
                <select name="kategori" class="bg-transparent p-4 text-slate-300 outline-none w-full cursor-pointer hover:text-sky-400">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" class="bg-slate-900 text-slate-300">{{ $label }}</option>
                    @endforeach
                </select>
                <button class="bg-sky-500 hover:bg-sky-600 text-white px-8 py-3 rounded-lg font-bold transition shadow-md">Cari</button>
            </form>
        </div>
    </section>

    <main class="container mx-auto py-10 px-6">
        <h2 class="text-2xl font-bold border-l-4 border-sky-500 pl-4 mb-8">Lowongan Terbaru</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($jobs as $job)
                <article class="bg-slate-900 p-6 rounded-xl border border-slate-800 hover:border-sky-500 transition">
                    <p class="text-xs uppercase text-sky-400 font-bold mb-2">{{ $job->category_name }}</p>
                    <h3 class="font-bold text-xl mb-2">{{ $job->title }}</h3>
                    <p class="text-slate-400 text-sm mb-4">{{ $job->company }} &bull; {{ $job->location }}</p>
                    <a href="{{ route('jobs.show', $job) }}" class="block w-full text-center py-2 border border-sky-500 text-sky-500 hover:bg-sky-500 hover:text-white rounded-lg transition">Lihat Selengkapnya</a>
                </article>
            @empty
                <p class="text-slate-500 col-span-full text-center">Belum ada lowongan.</p>
            @endforelse
        </div>
    </main>

    <footer class="border-t border-slate-800 mt-20 py-8 text-center">
        <p class="text-slate-600 text-sm">&copy; 2026 JobFinder. Semua hak dilindungi.</p>
    </footer>
@endsection
