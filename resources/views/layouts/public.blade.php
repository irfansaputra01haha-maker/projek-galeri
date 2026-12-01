<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $desc = trim($__env->yieldContent('meta_description')) ?: 'Galeri foto dan video kegiatan '.$setting->school_name.'.';
        $og = trim($__env->yieldContent('og_image')) ?: $setting->logo_url;
    @endphp
    <title>@yield('title', 'Beranda') | {{ $setting->school_name }}</title>
    <meta name="description" content="{{ $desc }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ $setting->school_name }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Beranda') | {{ $setting->school_name }}">
    <meta property="og:description" content="{{ $desc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($og)<meta property="og:image" content="{{ $og }}">@endif
    @if($setting->logo_url)<link rel="icon" href="{{ $setting->logo_url }}">@endif
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>[x-cloak]{display:none!important}</style>
    @stack('head')
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800 antialiased">

<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur" x-data="{ open: false }">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            @if($setting->logo_url)
                <img src="{{ $setting->logo_url }}" alt="Logo {{ $setting->school_name }}" class="h-10 w-10 object-contain">
            @else
                <span class="grid h-10 w-10 place-items-center rounded-full bg-blue-700 text-sm font-bold text-white">DG</span>
            @endif
            <span class="leading-tight">
                <span class="block text-sm font-bold text-slate-900">{{ $setting->school_name }}</span>
                <span class="block text-xs text-slate-500">Galeri Sekolah</span>
            </span>
        </a>

        <nav class="hidden items-center gap-7 text-sm font-medium md:flex">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-700' }}">Beranda</a>
            <a href="{{ route('albums.index') }}" class="{{ request()->routeIs('albums.*') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-700' }}">Galeri Foto</a>
            <a href="{{ route('videos.index') }}" class="{{ request()->routeIs('videos.*') ? 'text-blue-700' : 'text-slate-600 hover:text-blue-700' }}">Galeri Video</a>
            <a href="{{ route('admin.login') }}" class="rounded-full border border-slate-300 px-4 py-1.5 text-slate-600 hover:border-blue-700 hover:text-blue-700">Admin</a>
        </nav>

        <button type="button" class="rounded-lg p-2 text-slate-600 md:hidden" @click="open = !open" aria-label="Buka menu">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>
    <nav x-show="open" x-cloak class="space-y-1 border-t border-slate-200 px-4 py-3 text-sm font-medium md:hidden">
        <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-100">Beranda</a>
        <a href="{{ route('albums.index') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-100">Galeri Foto</a>
        <a href="{{ route('videos.index') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-100">Galeri Video</a>
        <a href="{{ route('admin.login') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-100">Admin</a>
    </nav>
</header>

<main class="flex-1">
    @yield('content')
</main>

<footer class="mt-16 bg-slate-900 text-slate-300">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 md:grid-cols-3">
        <div>
            <h3 class="font-bold text-white">{{ $setting->school_name }}</h3>
            <p class="mt-2 text-sm text-slate-400">{{ $setting->tagline }}</p>
        </div>
        <div class="text-sm">
            <h4 class="font-semibold text-white">Kontak</h4>
            <ul class="mt-2 space-y-1 text-slate-400">
                @if($setting->address)<li>{{ $setting->address }}</li>@endif
                @if($setting->phone)<li>Telp: {{ $setting->phone }}</li>@endif
                @if($setting->email)<li>{{ $setting->email }}</li>@endif
            </ul>
        </div>
        <div class="text-sm">
            <h4 class="font-semibold text-white">Ikuti Kami</h4>
            <ul class="mt-2 space-y-1 text-slate-400">
                @if($setting->instagram)<li><a class="hover:text-white" href="{{ $setting->instagram }}" target="_blank" rel="noopener">Instagram</a></li>@endif
                @if($setting->facebook)<li><a class="hover:text-white" href="{{ $setting->facebook }}" target="_blank" rel="noopener">Facebook</a></li>@endif
                @if($setting->youtube)<li><a class="hover:text-white" href="{{ $setting->youtube }}" target="_blank" rel="noopener">YouTube</a></li>@endif
            </ul>
        </div>
    </div>
    <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} {{ $setting->school_name }}. Hak cipta dilindungi.
    </div>
</footer>

@stack('scripts')
</body>
</html>
