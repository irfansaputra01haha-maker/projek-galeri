@extends('layouts.app')
@section('title', 'Galeri foto')
@section('description', 'Kumpulan album foto kegiatan ' . $site->school_name)

@section('content')
<section class="mx-auto max-w-6xl px-4 pt-10">
  <h1 class="font-display text-3xl font-extrabold md:text-4xl">Galeri foto</h1>
  <form method="GET" class="mt-6 grid gap-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200 md:grid-cols-[1fr_200px_160px_auto]">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul, lokasi, atau deskripsi kegiatan" class="rounded-xl border border-slate-300 px-4 py-2.5 focus:border-cobalt focus:outline-none">
    <select name="category" class="rounded-xl border border-slate-300 px-3 py-2.5">
      <option value="">Semua kategori</option>
      @foreach($categories as $c)<option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>{{ $c->name }}</option>@endforeach
    </select>
    <select name="year" class="rounded-xl border border-slate-300 px-3 py-2.5">
      <option value="">Semua tahun ajaran</option>
      @foreach($years as $y)<option value="{{ $y->id }}" @selected((int) request('year') === $y->id)>{{ $y->name }}</option>@endforeach
    </select>
    <div class="flex gap-2">
      <button class="rounded-xl bg-cobalt px-5 py-2.5 font-semibold text-white hover:bg-cobalt-dark">Cari</button>
      @if(request()->hasAny(['q','category','year']))<a href="{{ route('gallery.index') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 font-semibold">Reset</a>@endif
    </div>
  </form>

  @if($albums->isEmpty())
    <p class="mt-8 rounded-2xl bg-white p-10 text-center text-slate-500 ring-1 ring-slate-200">Tidak ada album yang cocok. Coba ubah kata kunci atau filter.</p>
  @else
    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
      @foreach($albums as $album) @include('partials.album-card', ['album' => $album]) @endforeach
    </div>
    <div class="mt-8">{{ $albums->links() }}</div>
  @endif
</section>
@endsection
