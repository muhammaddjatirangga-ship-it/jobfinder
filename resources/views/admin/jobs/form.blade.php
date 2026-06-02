@extends('layouts.admin')

@section('title', ($job->exists ? 'Edit' : 'Tambah').' Lowongan - JobFinder')

@section('content')
    <h1 class="text-3xl font-bold mb-8">{{ $job->exists ? 'Edit' : 'Tambah' }} Lowongan</h1>

    <form action="{{ $job->exists ? route('admin.jobs.update', $job) : route('admin.jobs.store') }}" method="POST" class="bg-white rounded-lg shadow p-6 grid md:grid-cols-2 gap-5">
        @csrf
        @if($job->exists) @method('PUT') @endif

        @foreach(['title' => 'Judul', 'company' => 'Perusahaan', 'location' => 'Lokasi', 'salary' => 'Gaji'] as $name => $label)
            <div>
                <label class="text-sm text-slate-500">{{ $label }}</label>
                <input name="{{ $name }}" value="{{ old($name, $job->$name) }}" class="mt-2 w-full border rounded-lg px-4 py-3 focus:outline-none focus:border-sky-500" required>
                @error($name)<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        @endforeach

        <div>
            <label class="text-sm text-slate-500">Tipe</label>
            <select name="type" class="mt-2 w-full border rounded-lg px-4 py-3 focus:outline-none focus:border-sky-500" required>
                @foreach($types as $type)
                    <option value="{{ $type }}" @selected(old('type', $job->type) === $type)>{{ $type }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-sm text-slate-500">Kategori</label>
            <select name="category" class="mt-2 w-full border rounded-lg px-4 py-3 focus:outline-none focus:border-sky-500" required>
                @foreach($categories as $key => $label)
                    <option value="{{ $key }}" @selected(old('category', $job->category) === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="text-sm text-slate-500">Deskripsi</label>
            <textarea name="description" rows="7" class="mt-2 w-full border rounded-lg px-4 py-3 focus:outline-none focus:border-sky-500" required>{{ old('description', $job->description) }}</textarea>
            @error('description')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-2 flex gap-3">
            <button class="bg-sky-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-sky-700">Simpan</button>
            <a href="{{ route('admin.jobs.index') }}" class="px-6 py-3 rounded-lg border hover:bg-slate-50">Batal</a>
        </div>
    </form>
@endsection
