<a href="{{ route('albums.show', $album->slug) }}" class="group block overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg">
    <div class="aspect-[4/3] overflow-hidden bg-slate-100">
        @if($album->coverPhoto)
            <img src="{{ $album->coverPhoto->thumb_url }}" alt="{{ $album->title }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="flex h-full items-center justify-center text-sm text-slate-400">Belum ada foto</div>
        @endif
    </div>
    <div class="p-4">
        <span class="text-xs font-semibold uppercase tracking-wide text-blue-700">{{ $album->category->name }}</span>
        @unless($album->is_published)<span class="ml-2 rounded bg-amber-100 px-1.5 py-0.5 text-[10px] font-semibold text-amber-800">DRAFT</span>@endunless
        <h3 class="mt-1 line-clamp-2 font-semibold text-slate-900">{{ $album->title }}</h3>
        <p class="mt-2 text-xs text-slate-500">{{ $album->event_date->translatedFormat('d F Y') }} &middot; {{ $album->photos_count }} foto</p>
    </div>
</a>
