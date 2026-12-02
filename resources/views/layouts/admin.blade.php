<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Dashboard') | Admin {{ $site->school_name }}</title>
@include('partials.head-assets')
</head>
<body class="bg-mist font-sans text-ink antialiased">
@php
$links = [
  ['admin.dashboard', 'Dashboard', 'admin.dashboard', false],
  ['admin.albums.index', 'Album & foto', 'admin.albums.*', false],
  ['admin.videos.index', 'Video', 'admin.videos.*', false],
  ['admin.comments.index', 'Komentar', 'admin.comments.*', false],
  ['admin.categories.index', 'Kategori', 'admin.categories.*', true],
  ['admin.academic-years.index', 'Tahun ajaran', 'admin.academic-years.*', true],
  ['admin.settings.edit', 'Identitas sekolah', 'admin.settings.*', true],
  ['admin.users.index', 'Pengguna', 'admin.users.*', true],
];
@endphp
<div class="md:flex">
  <aside class="bg-ink p-4 text-slate-300 md:min-h-screen md:w-60 md:shrink-0">
    <a href="{{ route('home') }}" class="mb-4 block font-display text-lg font-extrabold text-white">{{ $site->school_name }}</a>
    <nav class="flex flex-wrap gap-1 md:flex-col">
      @foreach($links as [$route, $label, $pattern, $superOnly])
        @continue($superOnly && ! auth()->user()->isSuperAdmin())
        <a href="{{ route($route) }}" class="rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs($pattern) ? 'bg-white/10 text-signal' : 'hover:bg-white/5' }}">{{ $label }}</a>
      @endforeach
    </nav>
    <div class="mt-4">@include('partials.theme-toggle', ['class' => 'rounded-lg border border-slate-600 p-2 text-slate-300 hover:border-signal hover:text-signal'])</div>
    <form method="POST" action="{{ route('logout') }}" class="mt-4">@csrf
      <p class="mb-2 text-xs text-slate-400">{{ auth()->user()->name }} ({{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Operator' }})</p>
      <button class="rounded-lg border border-slate-600 px-3 py-1.5 text-sm font-semibold hover:border-signal hover:text-signal">Keluar</button>
    </form>
  </aside>

  <main class="min-w-0 flex-1 p-4 md:p-8">
    @if(session('success'))<div class="mb-4 rounded-xl bg-green-100 px-4 py-3 text-sm font-semibold text-green-800">{{ session('success') }}</div>@endif
    @if($errors->any())
      <div class="mb-4 rounded-xl bg-red-100 px-4 py-3 text-sm text-red-800">
        <p class="font-semibold">Periksa kembali isian Anda:</p>
        <ul class="mt-1 list-inside list-disc">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif
    @yield('content')
  </main>
</div>
</body>
</html>
