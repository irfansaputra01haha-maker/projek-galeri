@extends('layouts.app')
@section('title', 'Galeri video')

@section('content')
<section class="mx-auto max-w-6xl px-4 pt-10">
  <h1 class="font-display text-3xl font-extrabold md:text-4xl">Galeri video</h1>
  <div class="mt-5 flex flex-wrap gap-2">
    <a href="{{ route('videos.index') }}" class="rounded-full px-4 py-2 text-sm font-semibold ring-1 {{ request('category') ? 'bg-white ring-slate-200' : 'bg-ink text-white ring-ink' }}">Semua</a>
    @foreach($categories as $c)
      <a href="{{ route('videos.index', ['category' => $c->slug]) }}" class="rounded-full px-4 py-2 text-sm font-semibold ring-1 {{ request('category') === $c->slug ? 'bg-ink text-white ring-ink' : 'bg-white ring-slate-200' }}">{{ $c->name }}</a>
    @endforeach
  </div>
  @if($videos->isEmpty())
    <p class="mt-8 rounded-2xl bg-white p-10 text-center text-slate-500 ring-1 ring-slate-200">Belum ada video untuk ditampilkan.</p>
  @else
    <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
      @foreach($videos as $video) @include('partials.video-card', ['video' => $video]) @endforeach
    </div>
    <div class="mt-8">{{ $videos->links() }}</div>
  @endif
</section>
@endsection
