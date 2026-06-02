@extends('layouts.app')

@section('title', $job->title.' - JobFinder')

@section('content')
    <main class="container mx-auto px-6 py-12">
        <a href="{{ route('home') }}" class="text-sky-400 hover:text-white mb-6 inline-block">&larr; Kembali ke Beranda</a>

        <div class="max-w-3xl bg-slate-900 p-8 rounded-2xl border border-slate-800">
            <p class="text-xs uppercase text-sky-400 font-bold mb-2">{{ $job->category_name }}</p>
            <h1 class="text-3xl font-bold mb-2">{{ $job->title }}</h1>
            <p class="text-sky-400 text-lg mb-6">{{ $job->company }}</p>

            <div class="grid sm:grid-cols-3 gap-4 mb-8 text-sm">
                <div class="bg-slate-800 p-4 rounded-lg"><span class="text-slate-400 block">Lokasi</span><span class="font-semibold">{{ $job->location }}</span></div>
                <div class="bg-slate-800 p-4 rounded-lg"><span class="text-slate-400 block">Tipe</span><span class="font-semibold">{{ $job->type }}</span></div>
                <div class="bg-slate-800 p-4 rounded-lg"><span class="text-slate-400 block">Gaji</span><span class="font-semibold">{{ $job->salary }}</span></div>
            </div>

            <h2 class="text-xl font-bold mb-4">Deskripsi Pekerjaan</h2>
            <div class="text-slate-300 leading-relaxed mb-8 whitespace-pre-line">{{ $job->description }}</div>

            @auth
                @if($alreadyApplied)
                    <div class="bg-emerald-950 border border-emerald-800 text-emerald-300 p-4 rounded-lg text-center">Kamu sudah melamar lowongan ini.</div>
                @elseif(auth()->user()->isAdmin())
                    <div class="bg-slate-800 p-4 rounded-lg border border-slate-700 text-center text-slate-400">Admin tidak perlu mengirim lamaran.</div>
                @else
                    <form action="{{ route('jobs.apply', $job) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                            <label class="block text-sm text-slate-400 mb-2 font-medium">Upload Resume (PDF/DOC/DOCX)</label>
                            <input type="file" name="resume" accept=".pdf,.doc,.docx" class="w-full text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-sky-600 file:text-white hover:file:bg-sky-500" required>
                            @error('resume')<p class="text-red-400 text-sm mt-2">{{ $message }}</p>@enderror
                        </div>
                        <button class="w-full bg-sky-600 hover:bg-sky-500 py-4 rounded-xl font-bold text-white transition">Lamar Sekarang</button>
                    </form>
                @endif
            @else
                <div class="bg-slate-800 p-4 rounded-lg border border-slate-700 text-center">
                    <p class="text-slate-400 mb-4">Anda harus login untuk melamar pekerjaan ini.</p>
                    <a href="{{ route('login') }}" class="inline-block bg-sky-500 px-8 py-2 rounded-lg font-bold hover:bg-sky-600 transition">Login Sekarang</a>
                </div>
            @endauth
        </div>
    </main>
@endsection
