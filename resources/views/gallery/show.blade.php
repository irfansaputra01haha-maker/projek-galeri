@extends('layouts.app')
@section('title', $album->title)
@section('description', \Illuminate\Support\Str::limit(strip_tags($album->description ?: 'Album foto ' . $album->title . ' - ' . $site->school_name), 155))
@section('og_image', $album->cover_url)

@section('content')
@php $shareUrl = urlencode(url()->current()); $shareText = urlencode($album->title . ' - ' . $site->school_name); @endphp
<section class="mx-auto max-w-6xl px-4 pt-10">
  <nav class="text-sm text-slate-500"><a href="{{ route('gallery.index') }}" class="hover:text-cobalt">Galeri foto</a> / <span>{{ $album->title }}</span></nav>
  @if(! $album->is_published)<p class="mt-3 rounded-lg bg-signal/30 px-3 py-2 text-sm font-semibold">Draft: album ini belum terlihat oleh pengunjung.</p>@endif

  <div class="mt-4 grid gap-8 md:grid-cols-[1fr_300px]">
    <div>
      @if($album->category)<span class="rounded-md bg-cobalt-soft px-2 py-0.5 text-xs font-semibold text-cobalt">{{ $album->category->name }}</span>@endif
      <h1 class="mt-2 font-display text-3xl font-extrabold leading-tight md:text-5xl">{{ $album->title }}</h1>
      @if($album->description)<p class="mt-4 max-w-2xl whitespace-pre-line text-lg leading-relaxed text-slate-700">{{ $album->description }}</p>@endif
    </div>
    <aside class="h-fit rounded-2xl bg-white p-5 text-sm ring-1 ring-slate-200">
      <dl class="space-y-3">
        <div><dt class="text-slate-500">Tanggal</dt><dd class="font-semibold">{{ $album->event_date?->translatedFormat('l, d F Y') ?? '-' }}</dd></div>
        @if($album->location)<div><dt class="text-slate-500">Lokasi</dt><dd class="font-semibold">{{ $album->location }}</dd></div>@endif
        @if($album->academicYear)<div><dt class="text-slate-500">Tahun ajaran</dt><dd class="font-semibold">{{ $album->academicYear->name }}</dd></div>@endif
        @if($album->photographer)<div><dt class="text-slate-500">Dokumentasi</dt><dd class="font-semibold">{{ $album->photographer }}</dd></div>@endif
      </dl>
      <div class="mt-5 border-t border-slate-200 pt-4" x-data="{ copied: false }">
        <p class="mb-2 text-slate-500">Bagikan album</p>
        <div class="flex flex-wrap gap-2 font-semibold">
          <a target="_blank" rel="noopener" href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" class="rounded-lg bg-green-600 px-3 py-1.5 text-white">WhatsApp</a>
          <a target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" class="rounded-lg bg-blue-700 px-3 py-1.5 text-white">Facebook</a>
          <button type="button" @click="navigator.clipboard.writeText('{{ url()->current() }}'); copied = true; setTimeout(() => copied = false, 2000)" class="rounded-lg border border-slate-300 px-3 py-1.5" x-text="copied ? 'Tautan disalin' : 'Salin tautan'"></button>
        </div>
        <p class="mt-2 text-xs text-slate-500">Untuk Instagram, salin tautan lalu tempel di story atau bio.</p>
      </div>
    </aside>
  </div>


  {{-- Tombol suka --}}
  <div class="mt-6" x-data="{
      liked: {{ $liked ? 'true' : 'false' }}, count: {{ $likesCount }}, busy: false,
      async toggle() {
        if (this.busy) return;
        this.busy = true;
        try {
          const r = await fetch('{{ route('gallery.like', $album) }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' }
          });
          const d = await r.json();
          this.liked = d.liked; this.count = d.count;
        } catch (e) {}
        this.busy = false;
      } }">
    <button type="button" @click="toggle()" :aria-pressed="liked"
            :class="liked ? 'border-pink-500 bg-pink-50 text-pink-600' : 'border-slate-300 bg-white text-slate-700 hover:border-pink-400'"
            class="inline-flex items-center gap-2 rounded-full border px-5 py-2.5 font-semibold transition">
      <svg class="h-5 w-5" viewBox="0 0 24 24" :fill="liked ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.3 6.3a4.5 4.5 0 016.4 0L12 7.6l1.3-1.3a4.5 4.5 0 016.4 6.4L12 20.4 4.3 12.7a4.5 4.5 0 010-6.4z"/></svg>
      <span x-text="liked ? 'Disukai' : 'Suka'"></span>
      <span class="text-sm opacity-70" x-text="count"></span>
    </button>
  </div>

  @if($album->photos->isEmpty())
    <p class="mt-10 rounded-2xl bg-white p-10 text-center text-slate-500 ring-1 ring-slate-200">Foto untuk album ini belum diunggah.</p>
  @else
    <div class="mt-10 columns-2 gap-3 md:columns-3 lg:columns-4">
      @foreach($album->photos as $photo)
        @php $desc = e($photo->caption) . '<br><a href="' . $photo->url . '" download style="text-decoration:underline">Unduh foto</a>'; @endphp
        <a href="{{ $photo->url }}" class="glightbox mb-3 block break-inside-avoid overflow-hidden rounded-xl bg-slate-200" data-gallery="album" data-description="{{ $desc }}">
          <img loading="lazy" src="{{ $photo->thumb_url }}" alt="{{ $photo->caption ?: $album->title }}" class="w-full transition duration-300 hover:scale-[1.03]">
        </a>
      @endforeach
    </div>
  @endif

  {{-- Komentar --}}
  <section id="komentar" class="mt-14 max-w-3xl">
    <h2 class="font-display text-2xl font-extrabold">Komentar ({{ $comments->count() }})</h2>

    @if(session('comment_sent'))<p class="mt-3 rounded-xl bg-green-100 px-4 py-3 text-sm font-semibold text-green-800">{{ session('comment_sent') }}</p>@endif

    <form method="POST" action="{{ route('gallery.comments.store', $album) }}" class="mt-4 space-y-3 rounded-2xl bg-white p-5 ring-1 ring-slate-200">
      @csrf
      <input type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
      <div>
        <label for="c-name" class="text-sm font-semibold">Nama</label>
        <input id="c-name" name="name" value="{{ old('name') }}" required maxlength="60" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 focus:border-cobalt focus:outline-none">
        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="c-body" class="text-sm font-semibold">Komentar</label>
        <textarea id="c-body" name="body" rows="3" required maxlength="1000" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 focus:border-cobalt focus:outline-none">{{ old('body') }}</textarea>
        @error('body')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        @error('website')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
      </div>
      <button class="rounded-xl bg-cobalt px-5 py-2.5 font-semibold text-white hover:bg-cobalt-dark">Kirim komentar</button>
    </form>

    <div class="mt-6 space-y-3">
      @forelse($comments as $c)
        <article class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
          <div class="flex items-center justify-between gap-3">
            <p class="font-semibold">{{ $c->name }}</p>
            <time class="text-xs text-slate-500" datetime="{{ $c->created_at->toIso8601String() }}">{{ $c->created_at->diffForHumans() }}</time>
          </div>
          <p class="mt-1 whitespace-pre-line text-slate-700">{{ $c->body }}</p>
        </article>
      @empty
        <p class="rounded-2xl bg-white p-6 text-center text-slate-500 ring-1 ring-slate-200">Belum ada komentar. Jadilah yang pertama.</p>
      @endforelse
    </div>
  </section>
</section>

@if($related->isNotEmpty())
<section class="mx-auto mt-16 max-w-6xl px-4">
  <h2 class="font-display text-2xl font-extrabold">Album lain yang mungkin Anda suka</h2>
  <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    @foreach($related as $relatedAlbum) @include('partials.album-card', ['album' => $relatedAlbum]) @endforeach
  </div>
</section>
@endif
@endsection

@push('scripts')
<script>GLightbox({ selector: '.glightbox', loop: true, touchNavigation: true });</script>
@endpush
