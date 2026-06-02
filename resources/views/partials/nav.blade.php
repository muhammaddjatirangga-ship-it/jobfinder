<header class="border-b border-slate-800">
    <div class="container mx-auto px-6 py-4 flex flex-wrap gap-4 justify-between items-center">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-sky-400">JobFinder</a>
        <nav class="flex gap-6 items-center text-sm sm:text-base">
            <a href="{{ route('home') }}" class="hover:text-sky-400 transition">Beranda</a>
            <a href="{{ route('jobs.index') }}" class="hover:text-sky-400 transition">Lowongan</a>
        </nav>
        <div class="flex gap-3 items-center">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-sky-400 hover:text-sky-300">Dashboard Admin</a>
                @else
                    <a href="{{ route('user.dashboard') }}" class="text-sm font-semibold hover:text-sky-400">Dashboard Saya</a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="bg-red-500 hover:bg-red-600 px-5 py-2 rounded-full text-sm font-semibold transition">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="bg-sky-500 hover:bg-sky-600 px-5 py-2 rounded-full text-sm font-semibold transition">Login</a>
            @endauth
        </div>
    </div>
</header>
