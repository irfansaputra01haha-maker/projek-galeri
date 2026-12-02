<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Beranda') | {{ $site->school_name }}</title>
<meta name="description" content="@yield('description', 'Galeri foto dan video kegiatan ' . $site->school_name)">
<meta property="og:site_name" content="{{ $site->school_name }}">
<meta property="og:title" content="@yield('title', 'Beranda') | {{ $site->school_name }}">
<meta property="og:description" content="@yield('description', 'Galeri foto dan video kegiatan ' . $site->school_name)">
@hasSection('og_image')<meta property="og:image" content="@yield('og_image')">@endif
@if($site->logo_url)<link rel="icon" href="{{ $site->logo_url }}">@endif
@include('partials.head-assets')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/css/glightbox.min.css">
</head>
<body class="flex min-h-screen flex-col bg-mist font-sans text-ink antialiased">
<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur" x-data="{ open: false }">
  <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
    <a href="{{ route('home') }}" class="flex items-center gap-3">
      @if($site->logo_url)<img src="{{ $site->logo_url }}" alt="Logo {{ $site->school_name }}" class="h-10 w-10 object-contain">@endif
      <span class="font-display text-lg font-extrabold leading-none">{{ $site->school_name }}</span>
    </a>
    <nav class="hidden items-center gap-1 md:flex">
      @foreach([['home','Beranda'],['gallery.index','Galeri foto'],['videos.index','Galeri video']] as [$r,$l])
        <a href="{{ route($r) }}" class="rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs($r === 'gallery.index' ? 'gallery.*' : $r) ? 'bg-cobalt-soft text-cobalt' : 'text-slate-600 hover:text-ink' }}">{{ $l }}</a>
      @endforeach
      @auth<a href="{{ route('admin.dashboard') }}" class="ml-2 rounded-lg bg-ink px-3 py-2 text-sm font-semibold text-white">Dashboard</a>@endauth
      @guest<a href="{{ route('login') }}" class="ml-2 rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold hover:border-cobalt hover:text-cobalt">Login admin</a>@endguest
    </nav>
    <div class="flex items-center gap-1">
      @include('partials.theme-toggle')
      <button class="rounded-lg p-2 md:hidden" @click="open = !open" aria-label="Buka menu">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
    </div>
  </div>
  <nav x-show="open" x-cloak class="border-t border-slate-200 px-4 py-2 md:hidden">
    <a href="{{ route('home') }}" class="block py-2 font-semibold">Beranda</a>
    <a href="{{ route('gallery.index') }}" class="block py-2 font-semibold">Galeri foto</a>
    <a href="{{ route('videos.index') }}" class="block py-2 font-semibold">Galeri video</a>
    @auth<a href="{{ route('admin.dashboard') }}" class="block py-2 font-semibold text-cobalt">Dashboard</a>@endauth
    @guest<a href="{{ route('login') }}" class="block py-2 font-semibold text-cobalt">Login admin</a>@endguest
  </nav>
</header>

<main class="flex-1">@yield('content')</main>

<footer class="mt-20 bg-ink text-slate-300">
  <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 md:grid-cols-3">
    <div>
      <p class="font-display text-xl font-extrabold text-white">{{ $site->school_name }}</p>
      @if($site->tagline)<p class="mt-2 text-sm">{{ $site->tagline }}</p>@endif
    </div>
    <div class="text-sm leading-relaxed">
      @if($site->address)<p>{{ $site->address }}</p>@endif
      @if($site->phone)<p class="mt-1">Telepon: {{ $site->phone }}</p>@endif
      @if($site->email)<p class="mt-1">Email: {{ $site->email }}</p>@endif
    </div>
    <div class="flex flex-wrap items-start gap-3 text-sm font-semibold">
      @if($site->instagram)<a class="rounded-lg border border-slate-600 px-3 py-2 hover:border-signal hover:text-signal" href="{{ $site->instagram }}" target="_blank" rel="noopener">Instagram</a>@endif
      @if($site->facebook)<a class="rounded-lg border border-slate-600 px-3 py-2 hover:border-signal hover:text-signal" href="{{ $site->facebook }}" target="_blank" rel="noopener">Facebook</a>@endif
      @if($site->youtube)<a class="rounded-lg border border-slate-600 px-3 py-2 hover:border-signal hover:text-signal" href="{{ $site->youtube }}" target="_blank" rel="noopener">YouTube</a>@endif
    </div>
  </div>
  <div class="border-t border-slate-700 py-4 text-center text-xs">&copy; {{ date('Y') }} {{ $site->school_name }}. Seluruh hak cipta dilindungi. &middot; @auth<a href="{{ route('admin.dashboard') }}" class="underline">Dashboard</a>@else<a href="{{ route('login') }}" class="underline">Login admin</a>@endauth</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/js/glightbox.min.js"></script>
@stack('scripts')
</body>
</html>
