@extends('layouts.admin')

@section('title', 'Kelola Pelamar - JobFinder')

@section('content')
    <h1 class="text-3xl font-bold mb-8">Kelola Pelamar</h1>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-left min-w-[900px]">
            <thead class="bg-slate-50"><tr><th class="px-5 py-3">Pelamar</th><th class="px-5 py-3">Lowongan</th><th class="px-5 py-3">Resume</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Update</th></tr></thead>
            <tbody class="divide-y">
                @forelse($applications as $application)
                    <tr>
                        <td class="px-5 py-4">{{ $application->user->name }}<br><span class="text-sm text-slate-500">{{ $application->user->email }}</span></td>
                        <td class="px-5 py-4">{{ $application->job->title }}</td>
                        <td class="px-5 py-4"><a href="{{ route('admin.applications.download', $application) }}" class="text-sky-600 hover:underline">Download</a></td>
                        <td class="px-5 py-4">{{ ucfirst($application->status) }}</td>
                        <td class="px-5 py-4">
                            <form action="{{ route('admin.applications.update', $application) }}" method="POST" class="flex gap-2">
                                @csrf @method('PATCH')
                                <select name="status" class="border rounded px-3 py-2">
                                    @foreach(['pending', 'accepted', 'rejected'] as $status)
                                        <option value="{{ $status }}" @selected($application->status === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                                <button class="bg-sky-600 text-white px-3 py-2 rounded">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada pelamar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $applications->links() }}</div>
@endsection
