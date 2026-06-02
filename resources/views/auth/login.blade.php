@extends('layouts.app')

@section('title', 'Login - JobFinder')

@section('content')
    <main class="min-h-screen flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-8">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-sky-400">JobFinder</a>
            <h1 class="text-3xl font-extrabold mt-8">Login</h1>
            <p class="text-slate-400 mt-2">Masuk untuk melamar atau mengelola lowongan.</p>

            <form action="{{ route('login.store') }}" method="POST" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label class="text-sm text-slate-400">Email</label>
                    <input name="email" type="email" value="{{ old('email') }}" class="mt-2 w-full bg-slate-950 border border-slate-800 rounded-lg px-4 py-3 outline-none focus:border-sky-500" required>
                    @error('email')<p class="text-red-400 text-sm mt-2">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-sm text-slate-400">Password</label>
                    <input name="password" type="password" class="mt-2 w-full bg-slate-950 border border-slate-800 rounded-lg px-4 py-3 outline-none focus:border-sky-500" required>
                </div>
                <button class="w-full bg-sky-500 hover:bg-sky-600 py-3 rounded-lg font-bold">Login</button>
            </form>

            <p class="text-slate-400 text-sm mt-6">Belum punya akun? <a href="{{ route('register') }}" class="text-sky-400 hover:text-sky-300">Daftar</a></p>
            <p class="text-slate-500 text-xs mt-4">Demo admin: admin@jobfinder.test / password</p>
        </div>
    </main>
@endsection
