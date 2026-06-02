@extends('layouts.app')

@section('title', 'Register - JobFinder')

@section('content')
    <main class="min-h-screen flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-8">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-sky-400">JobFinder</a>
            <h1 class="text-3xl font-extrabold mt-8">Buat Akun</h1>
            <p class="text-slate-400 mt-2">Daftar sebagai pelamar kerja.</p>

            <form action="{{ route('register.store') }}" method="POST" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label class="text-sm text-slate-400">Nama</label>
                    <input name="name" value="{{ old('name') }}" class="mt-2 w-full bg-slate-950 border border-slate-800 rounded-lg px-4 py-3 outline-none focus:border-sky-500" required>
                    @error('name')<p class="text-red-400 text-sm mt-2">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-sm text-slate-400">Email</label>
                    <input name="email" type="email" value="{{ old('email') }}" class="mt-2 w-full bg-slate-950 border border-slate-800 rounded-lg px-4 py-3 outline-none focus:border-sky-500" required>
                    @error('email')<p class="text-red-400 text-sm mt-2">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-sm text-slate-400">Password</label>
                    <input name="password" type="password" class="mt-2 w-full bg-slate-950 border border-slate-800 rounded-lg px-4 py-3 outline-none focus:border-sky-500" required>
                    @error('password')<p class="text-red-400 text-sm mt-2">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-sm text-slate-400">Konfirmasi Password</label>
                    <input name="password_confirmation" type="password" class="mt-2 w-full bg-slate-950 border border-slate-800 rounded-lg px-4 py-3 outline-none focus:border-sky-500" required>
                </div>
                <button class="w-full bg-sky-500 hover:bg-sky-600 py-3 rounded-lg font-bold">Daftar</button>
            </form>

            <p class="text-slate-400 text-sm mt-6">Sudah punya akun? <a href="{{ route('login') }}" class="text-sky-400 hover:text-sky-300">Login</a></p>
        </div>
    </main>
@endsection
