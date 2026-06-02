<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin JobFinder')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen lg:flex text-slate-900">
    <aside class="lg:w-64 bg-slate-900 text-white p-6">
        <h2 class="text-xl font-bold mb-8 text-sky-400">Admin Panel</h2>
        <nav class="grid sm:flex lg:grid gap-3">
            <a href="{{ route('admin.dashboard') }}" class="block p-2 rounded hover:bg-slate-800">Dashboard</a>
            <a href="{{ route('admin.jobs.index') }}" class="block p-2 rounded hover:bg-slate-800">Kelola Lowongan</a>
            <a href="{{ route('admin.users') }}" class="block p-2 rounded hover:bg-slate-800">Kelola User</a>
            <a href="{{ route('admin.applications.index') }}" class="block p-2 rounded hover:bg-slate-800">Kelola Pelamar</a>
            <a href="{{ route('home') }}" class="block p-2 rounded text-red-300 hover:bg-slate-800">Kembali</a>
        </nav>
    </aside>
    <main class="flex-1 p-6 lg:p-8">
        @if(session('status'))
            <div class="mb-6 bg-emerald-100 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
