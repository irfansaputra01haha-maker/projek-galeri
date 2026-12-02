<a href="{{ route('gallery.show', $album) }}" class="group block overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200 transition hover:ring-cobalt">
  <div class="aspect-[4/3] overflow-hidden bg-slate-100">
    <img loading="lazy" src="{{ $album->cover_thumb_url }}" alt="Sampul album {{ $album->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
  </div>
  <div class="p-4">
    @if($album->category)<span class="rounded-md bg-cobalt-soft px-2 py-0.5 text-xs font-semibold text-cobalt">{{ $album->category->name }}</span>@endif
    <h3 class="mt-2 font-display text-lg font-extrabold leading-snug">{{ $album->title }}</h3>
    <p class="mt-1 text-sm text-slate-500">{{ $album->event_date?->translatedFormat('d F Y') ?? 'Tanggal belum diisi' }} &middot; {{ $album->photos_count ?? $album->photos->count() }} foto</p>
    <p class="mt-1 text-xs text-slate-500">{{ $album->likes_count ?? 0 }} suka &middot; {{ $album->comments_count ?? 0 }} komentar</p>
  </div>
</a>
