@extends('layouts.public')
@section('title', $album->title)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($album->description ?: 'Dokumentasi '.$album->title.' - '.$setting->school_name), 160))
@section('og_image', $album->coverPhoto?->url)

@push('head')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/css/glightbox.min.css">
@endpush

@section('content')
@php
    $shareText = urlencode($album->title.' - '.$setting->school_name.' '.url()->current());
@endphp
<div class="mx-auto max-w-7xl px-4 py-10">
    <nav class="text-sm text-slate-500">
        <a href="{{ route('home') }}" class="hover:text-blue-700">Beranda</a> /
        <a href="{{ route('albums.index') }}" class="hover:text-blue-700">Galeri</a> /
        <span class="text-slate-700">{{ $album->title }}</span>
    </nav>

    <header class="mt-4 max-w-3xl">
        <span class="text-xs font-semibold uppercase tracking-wide text-blue-700">{{ $album->category->name }}</span>
        @unless($album->is_published)<span class="ml-2 rounded bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">DRAFT (hanya pengelola)</span>@endunless
        <h1 class="mt-1 text-3xl font-bold text-slate-900">{{ $album->title }}</h1>
        <dl class="mt-3 flex flex-wrap gap-x-6 gap-y-1 text-sm text-slate-600">
            <div><dt class="inline font-medium">Tanggal:</dt> <dd class="inline">{{ $album->event_date->translatedFormat('d F Y') }}</dd></div>
            @if($album->location)<div><dt class="inline font-medium">Lokasi:</dt> <dd class="inline">{{ $album->location }}</dd></div>@endif
            @if($album->photographer)<div><dt class="inline font-medium">Dokumentasi:</dt> <dd class="inline">{{ $album->photographer }}</dd></div>@endif
            @if($album->academicYear)<div><dt class="inline font-medium">Tahun ajaran:</dt> <dd class="inline">{{ $album->academicYear->name }}</dd></div>@endif
        </dl>
        @if($album->description)
            <p class="mt-4 whitespace-pre-line leading-relaxed text-slate-700">{{ $album->description }}</p>
        @endif
        @if(count($album->tag_list))
            <div class="mt-3 flex flex-wrap gap-2">
                @foreach($album->tag_list as $tag)
                    <a href="{{ route('albums.index', ['q' => $tag]) }}" class="rounded-full bg-slate-200 px-3 py-1 text-xs text-slate-600 hover:bg-blue-100">#{{ $tag }}</a>
                @endforeach
            </div>
        @endif

        <div class="mt-5 flex flex-wrap items-center gap-2 text-sm" x-data="{ copied: false }">
            <span class="font-medium text-slate-600">Bagikan:</span>
            <a href="https://wa.me/?text={{ $shareText }}" target="_blank" rel="noopener" class="rounded-full bg-emerald-600 px-4 py-1.5 font-medium text-white hover:bg-emerald-700">WhatsApp</a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="rounded-full bg-blue-600 px-4 py-1.5 font-medium text-white hover:bg-blue-700">Facebook</a>
            <button type="button" class="rounded-full bg-slate-800 px-4 py-1.5 font-medium text-white hover:bg-slate-900"
                    @click="navigator.clipboard.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000)">
                <span x-show="!copied">Salin tautan (Instagram)</span><span x-show="copied" x-cloak>Tautan tersalin &#10003;</span>
            </button>
        </div>
    </header>

    @if($photos->isEmpty())
        <p class="mt-10 rounded-2xl bg-white p-10 text-center text-slate-500 ring-1 ring-slate-200">Album ini belum memiliki foto.</p>
    @else
        <div class="mt-8 grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-4">
            @foreach($photos as $photo)
                <div class="group relative overflow-hidden rounded-xl bg-slate-200">
                    <a href="{{ $photo->url }}" class="glightbox block aspect-[4/3]" data-gallery="album"
                       data-title="{{ $album->title }}" data-description="{{ $photo->caption }}">
                        <img src="{{ $photo->thumb_url }}" loading="lazy"
                             alt="{{ $photo->caption ?: $album->title.' - foto '.$loop->iteration }}"
                             class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    </a>
                    @if($setting->allow_download)
                        <a href="{{ $photo->url }}" download title="Unduh foto"
                           class="absolute bottom-2 right-2 rounded-full bg-white/90 px-2.5 py-1 text-xs font-medium text-slate-700 opacity-0 shadow transition hover:bg-white group-hover:opacity-100 max-md:opacity-100">Unduh</a>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if($related->isNotEmpty())
        <section class="mt-14">
            <h2 class="text-xl font-bold text-slate-900">Album Terkait</h2>
            <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($related as $rel)
                    @include('partials.album-card', ['album' => $rel])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/js/glightbox.min.js"></script>
    <script>GLightbox({ selector: '.glightbox', loop: true, touchNavigation: true });</script>
@endpush
