@extends('layouts.public')
@section('title', 'Galeri Foto')
@section('meta_description', 'Kumpulan album foto kegiatan '.$setting->school_name.': akademik, olahraga, seni, ekstrakurikuler, dan lainnya.')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10">
    <h1 class="text-3xl font-bold text-slate-900">Galeri Foto</h1>
    <p class="mt-1 text-slate-500">Telusuri dokumentasi kegiatan sekolah berdasarkan kategori dan tahun ajaran.</p>

    <form method="GET" class="mt-6 grid gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200 md:grid-cols-5">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul, tag, atau deskripsi..." class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 md:col-span-2">
        <select name="kategori" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua kategori</option>
            @foreach($categories as $c)
                <option value="{{ $c->slug }}" @selected(request('kategori') === $c->slug)>{{ $c->name }}</option>
            @endforeach
        </select>
        <select name="tahun" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua tahun ajaran</option>
            @foreach($years as $y)
                <option value="{{ $y->id }}" @selected(request('tahun') == $y->id)>{{ $y->name }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button class="flex-1 rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">Cari</button>
            @if(request()->hasAny(['q', 'kategori', 'tahun']))
                <a href="{{ route('albums.index') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    @if($albums->isEmpty())
        <p class="mt-8 rounded-2xl bg-white p-10 text-center text-slate-500 ring-1 ring-slate-200">Tidak ada album yang cocok dengan pencarian.</p>
    @else
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($albums as $album)
                @include('partials.album-card', ['album' => $album])
            @endforeach
        </div>
        <div class="mt-8">{{ $albums->links() }}</div>
    @endif
</div>
@endsection
