@extends('layouts.public')
@section('title', 'Galeri Video')
@section('meta_description', 'Video dokumentasi kegiatan '.$setting->school_name.'.')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10" x-data="{ id: null, title: '' }" @keydown.escape.window="id = null">
    <h1 class="text-3xl font-bold text-slate-900">Galeri Video</h1>
    <p class="mt-1 text-slate-500">Video dimuat dari YouTube, sehingga tidak membebani server sekolah.</p>

    <div class="mt-5 flex flex-wrap gap-2">
        <a href="{{ route('videos.index') }}" class="rounded-full px-4 py-1.5 text-xs font-medium ring-1 ring-slate-200 {{ request('kategori') ? 'bg-white text-slate-600' : 'bg-blue-700 text-white' }}">Semua</a>
        @foreach($categories as $c)
            <a href="{{ route('videos.index', ['kategori' => $c->slug]) }}" class="rounded-full px-4 py-1.5 text-xs font-medium ring-1 ring-slate-200 {{ request('kategori') === $c->slug ? 'bg-blue-700 text-white' : 'bg-white text-slate-600 hover:bg-slate-100' }}">{{ $c->name }}</a>
        @endforeach
    </div>

    @if($videos->isEmpty())
        <p class="mt-8 rounded-2xl bg-white p-10 text-center text-slate-500 ring-1 ring-slate-200">Belum ada video.</p>
    @else
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($videos as $video)
                <button type="button" @click="id = '{{ $video->youtube_id }}'; title = @js($video->title)"
                        class="group overflow-hidden rounded-2xl bg-white text-left shadow-sm ring-1 ring-slate-200">
                    <div class="relative aspect-video bg-slate-200">
                        <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" loading="lazy" class="h-full w-full object-cover">
                        <span class="absolute inset-0 grid place-items-center bg-black/20 transition group-hover:bg-black/40">
                            <span class="grid h-12 w-12 place-items-center rounded-full bg-white/90 text-blue-700">&#9654;</span>
                        </span>
                    </div>
                    <div class="p-4">
                        @if($video->category)<span class="text-xs font-semibold uppercase tracking-wide text-blue-700">{{ $video->category->name }}</span>@endif
                        <h3 class="mt-1 font-semibold text-slate-900">{{ $video->title }}</h3>
                        @if($video->description)<p class="mt-1 line-clamp-2 text-sm text-slate-500">{{ $video->description }}</p>@endif
                    </div>
                </button>
            @endforeach
        </div>
        <div class="mt-8">{{ $videos->links() }}</div>
    @endif

    <div x-show="id" x-cloak class="fixed inset-0 z-50 grid place-items-center bg-black/80 p-4" @click.self="id = null">
        <div class="w-full max-w-4xl">
            <div class="mb-2 flex items-center justify-between text-white">
                <h2 class="font-semibold" x-text="title"></h2>
                <button type="button" class="text-2xl leading-none" @click="id = null" aria-label="Tutup">&times;</button>
            </div>
            <div class="aspect-video overflow-hidden rounded-xl bg-black">
                <template x-if="id">
                    <iframe class="h-full w-full" :src="'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0'"
                            title="Video" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection
