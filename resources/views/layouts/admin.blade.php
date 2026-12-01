<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') | Admin {{ $setting->school_name }}</title>
    <script src="https://cdn.tailwindcss.com/3.4.17?plugins=forms"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
@php
    $navClass = fn ($pattern) => request()->routeIs($pattern) ? 'bg-blue-700 text-white' : 'text-slate-300 hover:bg-slate-800';
    $me = auth()->user();
@endphp
<div x-data="{ open: false }" class="min-h-screen md:flex">

    <div class="flex items-center justify-between bg-slate-900 px-4 py-3 text-white md:hidden">
        <span class="font-bold">Admin Galeri</span>
        <button type="button" @click="open = !open" class="rounded p-1" aria-label="Menu">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <aside :class="open ? 'block' : 'hidden'" class="w-full shrink-0 bg-slate-900 md:block md:w-64">
        <div class="hidden border-b border-slate-800 p-5 md:block">
            <div class="text-xs uppercase tracking-widest text-amber-300">Admin Panel</div>
            <div class="mt-1 font-bold text-white">{{ $setting->school_name }}</div>
        </div>
        <nav class="space-y-1 p-3 text-sm font-medium">
            <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 {{ $navClass('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.albums.index') }}" class="block rounded-lg px-3 py-2 {{ $navClass('admin.albums.*') }}">Album &amp; Foto</a>
            @if($me->isSuperAdmin())
                <a href="{{ route('admin.videos.index') }}" class="block rounded-lg px-3 py-2 {{ $navClass('admin.videos.*') }}">Video</a>
                <a href="{{ route('admin.categories.index') }}" class="block rounded-lg px-3 py-2 {{ $navClass('admin.categories.*') }}">Kategori</a>
                <a href="{{ route('admin.academic-years.index') }}" class="block rounded-lg px-3 py-2 {{ $navClass('admin.academic-years.*') }}">Tahun Ajaran</a>
                <a href="{{ route('admin.users.index') }}" class="block rounded-lg px-3 py-2 {{ $navClass('admin.users.*') }}">Pengguna</a>
                <a href="{{ route('admin.settings.edit') }}" class="block rounded-lg px-3 py-2 {{ $navClass('admin.settings.*') }}">Identitas Sekolah</a>
            @endif
            <a href="{{ route('home') }}" target="_blank" class="block rounded-lg px-3 py-2 text-slate-400 hover:bg-slate-800">Lihat Website &nearr;</a>
        </nav>
    </aside>

    <div class="min-w-0 flex-1">
        <header class="flex items-center justify-between border-b border-slate-200 bg-white px-6 py-3">
            <h1 class="text-lg font-semibold text-slate-900">@yield('title', 'Dashboard')</h1>
            <div class="flex items-center gap-4 text-sm">
                <span class="hidden text-slate-500 sm:inline">{{ $me->name }} &middot; {{ \App\Models\User::ROLES[$me->role] ?? $me->role }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">@csrf
                    <button class="rounded-lg border border-slate-300 px-3 py-1.5 text-slate-600 hover:bg-slate-50">Keluar</button>
                </form>
            </div>
        </header>

        <main class="p-6">
            @if(session('success'))
                <div class="mb-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800 ring-1 ring-emerald-200">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200">
                    <ul class="list-disc space-y-0.5 pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
