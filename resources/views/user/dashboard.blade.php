@extends('layouts.app')

@section('title', 'Dashboard Saya - JobFinder')

@section('content')
    <main class="min-h-screen p-6 sm:p-8">
        <div class="max-w-5xl mx-auto">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-2xl font-bold text-sky-400">Riwayat Lamaran Saya</h1>
                <a href="{{ route('home') }}" class="text-sm text-slate-400 hover:text-white">&larr; Kembali ke Beranda</a>
            </div>

            @if(session('status'))
                <div class="mb-6 bg-emerald-950 border border-emerald-800 text-emerald-300 px-4 py-3 rounded-lg">{{ session('status') }}</div>
            @endif

            <div class="bg-slate-900 rounded-xl border border-slate-800 overflow-x-auto">
                <table class="w-full text-left min-w-[640px]">
                    <thead class="bg-slate-800">
                        <tr class="text-slate-400 text-sm">
                            <th class="px-6 py-4">Lowongan</th>
                            <th class="px-6 py-4">Perusahaan</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($applications as $application)
                            <tr>
                                <td class="px-6 py-4 font-medium">{{ $application->job->title }}</td>
                                <td class="px-6 py-4 text-slate-400">{{ $application->job->company }}</td>
                                <td class="px-6 py-4 text-slate-400">{{ $application->applied_at->format('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold @class([
                                        'bg-yellow-950 text-yellow-300' => $application->status === 'pending',
                                        'bg-emerald-950 text-emerald-300' => $application->status === 'accepted',
                                        'bg-red-950 text-red-300' => $application->status === 'rejected',
                                    ])">{{ ucfirst($application->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-8 text-center text-slate-500">Belum ada lamaran yang dikirim.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection
