<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk | {{ $site->school_name }}</title>
@include('partials.head-assets')
</head>
<body class="flex min-h-screen items-center justify-center bg-mist px-4 font-sans text-ink">
<div class="fixed right-4 top-4">@include('partials.theme-toggle')</div>
<div class="w-full max-w-sm">
  <a href="{{ route('home') }}" class="mb-6 flex items-center justify-center gap-3">
    @if($site->logo_url)<img src="{{ $site->logo_url }}" alt="" class="h-12 w-12 object-contain">@endif
    <span class="font-display text-xl font-extrabold">{{ $site->school_name }}</span>
  </a>
  <form method="POST" action="{{ route('login') }}" class="space-y-4 rounded-2xl bg-white p-6 ring-1 ring-slate-200">
    @csrf
    <h1 class="font-display text-2xl font-extrabold">Masuk ke dashboard</h1>
    <div>
      <label for="email" class="text-sm font-semibold">Email</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 focus:border-cobalt focus:outline-none">
      @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
      <label for="password" class="text-sm font-semibold">Kata sandi</label>
      <input id="password" type="password" name="password" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 focus:border-cobalt focus:outline-none">
    </div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="rounded"> Ingat saya</label>
    <button class="w-full rounded-xl bg-cobalt py-3 font-semibold text-white hover:bg-cobalt-dark">Masuk</button>
  </form>
</div>
</body>
</html>
