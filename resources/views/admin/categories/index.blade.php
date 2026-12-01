@extends('layouts.admin')
@section('title', 'Kategori')

@section('content')
@php $in = 'block w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600'; @endphp
<form method="POST" action="{{ route('admin.categories.store') }}" class="flex max-w-xl gap-2">
    @csrf
    <input name="name" required maxlength="80" placeholder="Nama kategori baru (mis. Pramuka)" class="{{ $in }}">
    <button class="shrink-0 rounded-lg bg-blue-700 px-5 text-sm font-semibold text-white hover:bg-blue-800">Tambah</button>
</form>

<div class="mt-6 max-w-3xl divide-y divide-slate-100 rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
    @forelse($categories as $category)
        <div class="flex flex-wrap items-center gap-3 p-4">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="flex flex-1 gap-2">
                @csrf @method('PUT')
                <input name="name" value="{{ $category->name }}" required maxlength="80" class="{{ $in }}">
                <button class="shrink-0 rounded-lg bg-slate-800 px-4 text-sm font-medium text-white">Simpan</button>
            </form>
            <span class="text-xs text-slate-500">{{ $category->albums_count }} album &middot; {{ $category->videos_count }} video</span>
            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                @csrf @method('DELETE')
                <button class="text-sm text-red-600 hover:underline">Hapus</button>
            </form>
        </div>
    @empty
        <p class="p-8 text-center text-sm text-slate-500">Belum ada kategori.</p>
    @endforelse
</div>
@endsection
