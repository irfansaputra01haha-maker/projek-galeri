<div class="overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200" x-data="{ play: false }">
  <div class="relative aspect-video bg-ink">
    @if($video->embed_url)
      <template x-if="play"><iframe class="absolute inset-0 h-full w-full" src="{{ $video->embed_url }}?autoplay=1" title="{{ $video->title }}" loading="lazy" allow="accelerometer; autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe></template>
      <button x-show="!play" @click="play = true" class="group absolute inset-0 w-full" aria-label="Putar video {{ $video->title }}">
        <img loading="lazy" src="{{ $video->thumbnail_url }}" alt="" class="h-full w-full object-cover opacity-90 transition group-hover:opacity-100">
        <span class="absolute left-1/2 top-1/2 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-signal text-ink shadow-lg">
          <svg class="ml-1 h-6 w-6" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
        </span>
      </button>
    @endif
  </div>
  <div class="p-4">
    @if($video->category)<span class="rounded-md bg-cobalt-soft px-2 py-0.5 text-xs font-semibold text-cobalt">{{ $video->category->name }}</span>@endif
    <h3 class="mt-2 font-display text-lg font-extrabold leading-snug">{{ $video->title }}</h3>
    @if($video->description)<p class="mt-1 line-clamp-2 text-sm text-slate-500">{{ $video->description }}</p>@endif
  </div>
</div>
