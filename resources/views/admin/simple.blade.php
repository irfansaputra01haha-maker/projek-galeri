@extends('layouts.admin')
@section('title', $title)
@section('content')
<h1 class="font-display text-3xl font-extrabold">{{ $title }}</h1>
<form method="POST" action="{{ route($base . '.store') }}" class="mt-6 flex max-w-xl gap-2">
  @csrf
  <input name="name" required placeholder="Tambah {{ strtolower($title) }} baru" class="flex-1 rounded-xl border border-slate-300 px-4 py-2.5">
  <button class="rounded-xl bg-cobalt px-5 py-2.5 font-semibold text-white hover:bg-cobalt-dark">Tambah</button>
</form>
<div class="mt-6 max-w-xl divide-y divide-slate-100 rounded-2xl bg-white ring-1 ring-slate-200">
  @forelse($items as $item)
    <div class="flex items-center gap-2 p-3">
      <form method="POST" action="{{ route($base . '.update', $item) }}" class="flex flex-1 gap-2">
        @csrf @method('PUT')
        <input name="name" value="{{ $item->name }}" required class="flex-1 rounded-lg border border-slate-200 px-3 py-1.5">
        <button class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-semibold hover:border-cobalt">Simpan</button>
      </form>
      <span class="w-20 text-xs text-slate-500">{{ $item->albums_count }} {{ $countLabel }}</span>
      <form method="POST" action="{{ route($base . '.destroy', $item) }}" onsubmit="return confirm('Hapus {{ $item->name }}? Album terkait tidak ikut terhapus.')">
        @csrf @method('DELETE')
        <button class="rounded-lg px-3 py-1.5 text-sm font-semibold text-red-600 hover:bg-red-50">Hapus</button>
      </form>
    </div>
  @empty
    <p class="p-6 text-center text-slate-500">Belum ada data.</p>
  @endforelse
</div>
@endsection
