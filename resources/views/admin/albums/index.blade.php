@extends('layouts.admin')
@section('title', 'Album')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
  <h1 class="font-display text-3xl font-extrabold">Album & foto</h1>
  <a href="{{ route('admin.albums.create') }}" class="rounded-xl bg-cobalt px-4 py-2 font-semibold text-white hover:bg-cobalt-dark">Buat album</a>
</div>
<form method="GET" class="mt-4 flex max-w-md gap-2">
  <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul album" class="flex-1 rounded-xl border border-slate-300 px-4 py-2">
  <button class="rounded-xl border border-slate-300 px-4 py-2 font-semibold">Cari</button>
</form>
<div class="mt-4 overflow-x-auto rounded-2xl bg-white ring-1 ring-slate-200">
  <table class="w-full text-left text-sm">
    <thead class="bg-slate-50 text-slate-500"><tr><th class="p-3">Album</th><th class="p-3">Kategori</th><th class="p-3">Tanggal</th><th class="p-3">Foto</th><th class="p-3">Suka</th><th class="p-3">Komentar</th><th class="p-3">Status</th><th class="p-3"></th></tr></thead>
    <tbody class="divide-y divide-slate-100">
    @forelse($albums as $a)
      <tr>
        <td class="p-3"><div class="flex items-center gap-3"><img src="{{ $a->cover_thumb_url }}" alt="" class="h-12 w-16 rounded-lg object-cover"><span class="font-semibold">{{ $a->title }}</span></div></td>
        <td class="p-3 text-slate-500">{{ $a->category?->name ?? '-' }}</td>
        <td class="p-3 text-slate-500">{{ $a->event_date?->translatedFormat('d M Y') ?? '-' }}</td>
        <td class="p-3">{{ $a->photos_count }}</td><td class="p-3">{{ $a->likes_count }}</td><td class="p-3">{{ $a->comments_count }}</td>
        <td class="p-3"><span class="rounded-md px-2 py-0.5 text-xs font-semibold {{ $a->is_published ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-600' }}">{{ $a->is_published ? 'Terbit' : 'Draft' }}</span></td>
        <td class="whitespace-nowrap p-3 text-right">
          <a href="{{ route('gallery.show', $a) }}" class="font-semibold text-slate-600 hover:text-cobalt" target="_blank">Lihat</a>
          <a href="{{ route('admin.albums.edit', $a) }}" class="ml-3 font-semibold text-cobalt">Kelola</a>
        </td>
      </tr>
    @empty
      <tr><td colspan="8" class="p-8 text-center text-slate-500">Belum ada album.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
<div class="mt-4">{{ $albums->links() }}</div>
@endsection
