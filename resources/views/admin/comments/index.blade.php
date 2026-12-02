@extends('layouts.admin')
@section('title', 'Komentar')
@section('content')
<h1 class="font-display text-3xl font-extrabold">Komentar</h1>
<p class="mt-1 text-sm text-slate-500">Sembunyikan komentar yang tidak pantas atau hapus permanen.</p>
<div class="mt-6 space-y-3">
  @forelse($comments as $c)
    <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200 {{ $c->is_approved ? '' : 'opacity-60' }}">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <p class="font-semibold">{{ $c->name }} <span class="font-normal text-slate-500">di</span>
          @if($c->album)<a href="{{ route('gallery.show', $c->album) }}#komentar" target="_blank" class="text-cobalt hover:underline">{{ $c->album->title }}</a>@endif</p>
        <span class="text-xs text-slate-500">{{ $c->created_at->translatedFormat('d M Y H:i') }}</span>
      </div>
      <p class="mt-2 whitespace-pre-line text-slate-700">{{ $c->body }}</p>
      <div class="mt-3 flex gap-4 text-sm font-semibold">
        <form method="POST" action="{{ route('admin.comments.toggle', $c) }}">@csrf @method('PATCH')<button class="text-cobalt">{{ $c->is_approved ? 'Sembunyikan' : 'Tampilkan' }}</button></form>
        <form method="POST" action="{{ route('admin.comments.destroy', $c) }}" onsubmit="return confirm('Hapus komentar ini?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form>
        @unless($c->is_approved)<span class="text-slate-500">Disembunyikan</span>@endunless
      </div>
    </div>
  @empty
    <p class="rounded-2xl bg-white p-8 text-center text-slate-500 ring-1 ring-slate-200">Belum ada komentar dari pengunjung.</p>
  @endforelse
</div>
<div class="mt-4">{{ $comments->links() }}</div>
@endsection
