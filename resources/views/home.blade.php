@extends('layouts.public')
@section('title', 'Beranda')

@section('content')
<section class="relative isolate overflow-hidden bg-slate-900 text-white">
    @if($setting->banner_url)
        <img src="{{ $setting->banner_url }}" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover opacity-40">
    @endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-br from-blue-900/90 via-blue-800/70 to-slate-900/80"></div>
    <div class="mx-auto max-w-7xl px-4 pb-28 pt-20 sm:pt-28">
        <p class="text-sm font-semibold uppercase tracking-widest text-amber-300">Galeri Kegiatan</p>
        <h1 class="mt-3 max-w-3xl text-4xl font-extrabold leading-tight sm:text-5xl">{{ $setting->school_name }}</h1>
        <p class="mt-4 max-w-2xl text-lg text-blue-100">{{ $setting->tagline }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('albums.index') }}" class="rounded-full bg-amber-400 px-6 py-3 text-sm font-semibold text-slate-900 hover:bg-amber-300">Jelajahi Galeri</a>
            <a href="{{ route('videos.index') }}" class="rounded-full border border-white/40 px-6 py-3 text-sm font-semibold hover:bg-white/10">Lihat Video</a>
        </div>
    </div>
</section>

<section class="mx-auto -mt-12 max-w-7xl px-4">
    <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
        @foreach($stats as $label => $value)
            <div class="rounded-2xl bg-white p-5 text-center shadow-md ring-1 ring-slate-200">
                <div class="text-3xl font-extrabold text-blue-700">{{ number_format($value, 0, ',', '.') }}</div>
                <div class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-500">{{ $label }}</div>
            </div>
        @endforeach
    </div>
</section>

<section class="mx-auto mt-14 max-w-7xl px-4">
    <div class="flex items-end justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Album Terbaru</h2>
            <p class="text-sm text-slate-500">Kegiatan terkini di {{ $setting->school_name }}</p>
        </div>
        <a href="{{ route('albums.index') }}" class="text-sm font-semibold text-blue-700 hover:underline">Lihat semua &rarr;</a>
    </div>

    <div class="mt-4 flex flex-wrap gap-2">
        @foreach($categories as $cat)
            <a href="{{ route('albums.index', ['kategori' => $cat->slug]) }}" class="rounded-full bg-white px-4 py-1.5 text-xs font-medium text-slate-600 ring-1 ring-slate-200 hover:bg-blue-700 hover:text-white">{{ $cat->name }}</a>
        @endforeach
    </div>

    @if($latestAlbums->isEmpty())
        <p class="mt-8 rounded-2xl bg-white p-10 text-center text-slate-500 ring-1 ring-slate-200">Belum ada album yang diterbitkan.</p>
    @else
        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($latestAlbums as $album)
                @include('partials.album-card', ['album' => $album])
            @endforeach
        </div>
    @endif
</section>

@if($videos->isNotEmpty())
<section class="mx-auto mt-14 max-w-7xl px-4">
    <div class="flex items-end justify-between">
        <h2 class="text-2xl font-bold text-slate-900">Video Kegiatan</h2>
        <a href="{{ route('videos.index') }}" class="text-sm font-semibold text-blue-700 hover:underline">Semua video &rarr;</a>
    </div>
    <div class="mt-6 grid gap-6 md:grid-cols-3">
        @foreach($videos as $video)
            <a href="{{ route('videos.index') }}" class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                <div class="relative aspect-video bg-slate-200">
                    <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" loading="lazy" class="h-full w-full object-cover">
                    <span class="absolute inset-0 grid place-items-center bg-black/20 transition group-hover:bg-black/40">
                        <span class="grid h-12 w-12 place-items-center rounded-full bg-white/90 text-blue-700">&#9654;</span>
                    </span>
                </div>
                <h3 class="p-4 text-sm font-semibold text-slate-900">{{ $video->title }}</h3>
            </a>
        @endforeach
    </div>
</section>
@endif
@endsection
