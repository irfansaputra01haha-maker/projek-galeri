@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
{{-- Hero: judul + mosaik sampul album terbaru --}}
<section class="bg-white">
  <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-14 md:grid-cols-2 md:py-20">
    <div>
      <h1 class="font-display text-4xl font-extrabold leading-[1.05] tracking-tight md:text-6xl">{{ $site->hero_title ?: 'Setiap kegiatan Dwiguna tersimpan di sini.' }}</h1>
      <p class="mt-5 max-w-md text-lg text-slate-600">{{ $site->hero_subtitle ?: 'Dokumentasi foto dan video kegiatan siswa, guru, dan alumni ' . $site->school_name . '.' }}</p>
      <div class="mt-8 flex flex-wrap gap-3">
        <a href="{{ route('gallery.index') }}" class="rounded-xl bg-cobalt px-5 py-3 font-semibold text-white hover:bg-cobalt-dark">Lihat semua album</a>
        <a href="{{ route('videos.index') }}" class="rounded-xl border border-slate-300 px-5 py-3 font-semibold hover:border-ink">Tonton video</a>
      </div>
    </div>
    <div class="grid grid-cols-3 grid-rows-2 gap-2">
      @php $mosaic = $albums->take(5); @endphp
      @forelse($mosaic as $i => $a)
        <a href="{{ route('gallery.show', $a) }}" class="{{ $i === 0 ? 'col-span-2 row-span-2' : '' }} group relative block overflow-hidden rounded-2xl bg-slate-200">
          <img src="{{ $a->cover_thumb_url }}" alt="{{ $a->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" style="aspect-ratio: {{ $i === 0 ? '1/1' : '4/3' }}">
        </a>
      @empty
        @if($site->hero_url)
          <img src="{{ $site->hero_url }}" alt="" class="col-span-3 row-span-2 h-full w-full rounded-2xl object-cover">
        @else
          <div class="col-span-3 row-span-2 flex aspect-[4/3] items-center justify-center rounded-2xl bg-cobalt-soft text-cobalt">Album pertama akan tampil di sini</div>
        @endif
      @endforelse
    </div>
  </div>
</section>

{{-- Statistik --}}
<section class="mx-auto -mt-6 max-w-6xl px-4">
  <dl class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl bg-slate-200 ring-1 ring-slate-200 md:grid-cols-4">
    @foreach([['Album', $stats['albums']], ['Foto', $stats['photos']], ['Video', $stats['videos']], ['Kategori kegiatan', $stats['categories']]] as [$label, $n])
      <div class="bg-white p-5"><dd class="font-display text-3xl font-extrabold text-cobalt">{{ number_format($n, 0, ',', '.') }}</dd><dt class="text-sm text-slate-500">{{ $label }}</dt></div>
    @endforeach
  </dl>
</section>

{{-- Kategori --}}
@if($categories->isNotEmpty())
<section class="mx-auto mt-14 max-w-6xl px-4">
  <h2 class="font-display text-2xl font-extrabold">Cari berdasarkan kategori</h2>
  <div class="mt-4 flex flex-wrap gap-2">
    @foreach($categories as $c)
      <a href="{{ route('gallery.index', ['category' => $c->slug]) }}" class="rounded-full bg-white px-4 py-2 text-sm font-semibold ring-1 ring-slate-200 hover:ring-cobalt">{{ $c->name }} <span class="text-slate-400">{{ $c->albums_count }}</span></a>
    @endforeach
  </div>
</section>
@endif

{{-- Album terbaru --}}
<section class="mx-auto mt-14 max-w-6xl px-4">
  <div class="flex items-end justify-between">
    <h2 class="font-display text-2xl font-extrabold">Album terbaru</h2>
    <a href="{{ route('gallery.index') }}" class="text-sm font-semibold text-cobalt hover:underline">Semua album</a>
  </div>
  @if($albums->isEmpty())
    <p class="mt-6 rounded-2xl bg-white p-8 text-center text-slate-500 ring-1 ring-slate-200">Belum ada album yang diterbitkan.</p>
  @else
    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
      @foreach($albums as $album) @include('partials.album-card', ['album' => $album]) @endforeach
    </div>
  @endif
</section>

{{-- Video terbaru --}}
@if($videos->isNotEmpty())
<section class="mx-auto mt-14 max-w-6xl px-4">
  <div class="flex items-end justify-between">
    <h2 class="font-display text-2xl font-extrabold">Video terbaru</h2>
    <a href="{{ route('videos.index') }}" class="text-sm font-semibold text-cobalt hover:underline">Semua video</a>
  </div>
  <div class="mt-6 grid gap-5 md:grid-cols-3">
    @foreach($videos as $video) @include('partials.video-card', ['video' => $video]) @endforeach
  </div>
</section>
@endif

{{-- Lokasi / Google Maps --}}
@if($site->maps_embed || $site->address)
<section class="mx-auto mt-16 max-w-6xl px-4">
  <div class="grid overflow-hidden rounded-3xl bg-white ring-1 ring-slate-200 md:grid-cols-[360px_1fr]">
    <div class="flex flex-col justify-center p-8">
      <h2 class="font-display text-2xl font-extrabold">Lokasi sekolah</h2>
      @if($site->address)<p class="mt-3 text-slate-600">{{ $site->address }}</p>@endif
      @if($site->phone)<p class="mt-2 text-sm text-slate-500">Telepon: {{ $site->phone }}</p>@endif
      @if($site->maps_link)
        <a href="{{ $site->maps_link }}" target="_blank" rel="noopener" class="mt-6 inline-block w-fit rounded-xl bg-cobalt px-5 py-3 font-semibold text-white hover:bg-cobalt-dark">Buka di Google Maps</a>
      @endif
    </div>
    @if($site->maps_embed)
      <iframe src="{{ $site->maps_embed }}" title="Peta lokasi {{ $site->school_name }}" class="h-80 w-full border-0 md:h-full md:min-h-[360px]" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    @else
      <div class="flex h-80 items-center justify-center bg-cobalt-soft text-sm text-cobalt md:h-full">Peta belum diatur</div>
    @endif
  </div>
</section>
@endif
@endsection
