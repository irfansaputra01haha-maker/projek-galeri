@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
    @foreach($stats as $label => $value)
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="text-3xl font-extrabold text-blue-700">{{ number_format($value, 0, ',', '.') }}</div>
            <div class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-500">{{ $label }}</div>
        </div>
    @endforeach
</div>

<div class="mt-8 flex items-center justify-between">
    <h2 class="text-lg font-semibold text-slate-900">Album Terbaru</h2>
    <a href="{{ route('admin.albums.create') }}" class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">+ Buat Album</a>
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse($recent as $album)
        <a href="{{ route('admin.albums.edit', $album) }}" class="flex gap-3 rounded-2xl bg-white p-3 shadow-sm ring-1 ring-slate-200 hover:ring-blue-400">
            <div class="h-16 w-20 shrink-0 overflow-hidden rounded-lg bg-slate-200">
                @if($album->coverPhoto)<img src="{{ $album->coverPhoto->thumb_url }}" alt="" class="h-full w-full object-cover">@endif
            </div>
            <div class="min-w-0">
                <div class="truncate text-sm font-semibold text-slate-900">{{ $album->title }}</div>
                <div class="text-xs text-slate-500">{{ $album->category->name }} &middot; {{ $album->photos_count }} foto</div>
                <span class="mt-1 inline-block rounded px-1.5 py-0.5 text-[10px] font-semibold {{ $album->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $album->is_published ? 'TERBIT' : 'DRAFT' }}</span>
            </div>
        </a>
    @empty
        <p class="col-span-full rounded-2xl bg-white p-8 text-center text-sm text-slate-500 ring-1 ring-slate-200">Belum ada album. Mulai dengan membuat album pertama.</p>
    @endforelse
</div>
@endsection
