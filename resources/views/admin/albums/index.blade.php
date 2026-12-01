@extends('layouts.admin')
@section('title', 'Album & Foto')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul album..." class="rounded-lg border-slate-300 text-sm">
        <select name="status" class="rounded-lg border-slate-300 text-sm">
            <option value="">Semua status</option>
            <option value="published" @selected(request('status') === 'published')>Terbit</option>
            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
        </select>
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white">Filter</button>
    </form>
    <a href="{{ route('admin.albums.create') }}" class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">+ Buat Album</a>
</div>

<div class="mt-4 overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
            <tr><th class="px-4 py-3">Album</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Foto</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Pengelola</th><th class="px-4 py-3 text-right">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($albums as $album)
                <tr>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="h-12 w-16 shrink-0 overflow-hidden rounded bg-slate-200">
                                @if($album->coverPhoto)<img src="{{ $album->coverPhoto->thumb_url }}" alt="" class="h-full w-full object-cover">@endif
                            </div>
                            <span class="font-medium text-slate-900">{{ $album->title }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">{{ $album->category->name }}</td>
                    <td class="px-4 py-3 whitespace-nowrap">{{ $album->event_date->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">{{ $album->photos_count }}</td>
                    <td class="px-4 py-3"><span class="rounded px-2 py-0.5 text-xs font-semibold {{ $album->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $album->is_published ? 'Terbit' : 'Draft' }}</span></td>
                    <td class="px-4 py-3 text-slate-500">{{ $album->user?->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="{{ route('albums.show', $album->slug) }}" target="_blank" class="text-slate-500 hover:text-blue-700">Lihat</a>
                        <a href="{{ route('admin.albums.edit', $album) }}" class="ml-3 font-medium text-blue-700 hover:underline">Kelola</a>
                        <form method="POST" action="{{ route('admin.albums.destroy', $album) }}" class="ml-3 inline" onsubmit="return confirm('Hapus album ini beserta seluruh fotonya?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">Belum ada album.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $albums->links() }}</div>
@endsection
