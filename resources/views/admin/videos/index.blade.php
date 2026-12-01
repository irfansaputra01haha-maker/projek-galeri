@extends('layouts.admin')
@section('title', 'Video')

@section('content')
<form method="POST" action="{{ route('admin.videos.store') }}" class="max-w-3xl rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    @csrf
    <h2 class="mb-4 font-semibold text-slate-900">Tambah Video</h2>
    @include('admin.videos._form')
    <button class="mt-5 rounded-lg bg-blue-700 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800">Tambah Video</button>
</form>

<div class="mt-6 overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
            <tr><th class="px-4 py-3">Video</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3 text-right">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($videos as $video)
                <tr>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ $video->thumbnail_url }}" alt="" loading="lazy" class="h-12 w-20 rounded object-cover">
                            <span class="font-medium text-slate-900">{{ $video->title }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">{{ $video->category?->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="{{ route('admin.videos.edit', $video) }}" class="font-medium text-blue-700 hover:underline">Ubah</a>
                        <form method="POST" action="{{ route('admin.videos.destroy', $video) }}" class="ml-3 inline" onsubmit="return confirm('Hapus video ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="px-4 py-10 text-center text-slate-500">Belum ada video.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $videos->links() }}</div>
@endsection
