@extends('layouts.admin')
@section('content')
<h1 class="font-display text-3xl font-extrabold">Dashboard</h1>
<div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-3 xl:grid-cols-6">
  @foreach($counts as $label => $n)
    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200"><p class="font-display text-3xl font-extrabold text-cobalt">{{ $n }}</p><p class="text-sm text-slate-500">{{ $label }}</p></div>
  @endforeach
</div>
<div class="mt-8 flex items-center justify-between">
  <h2 class="font-display text-xl font-extrabold">Album terakhir</h2>
  <a href="{{ route('admin.albums.create') }}" class="rounded-xl bg-cobalt px-4 py-2 text-sm font-semibold text-white hover:bg-cobalt-dark">Buat album</a>
</div>
<div class="mt-4 overflow-x-auto rounded-2xl bg-white ring-1 ring-slate-200">
  <table class="w-full text-left text-sm">
    <tbody class="divide-y divide-slate-100">
    @forelse($latest as $a)
      <tr><td class="p-3 font-semibold"><a class="hover:text-cobalt" href="{{ route('admin.albums.edit', $a) }}">{{ $a->title }}</a></td>
          <td class="p-3 text-slate-500">{{ $a->category?->name ?? '-' }}</td>
          <td class="p-3 text-slate-500">{{ $a->photos_count }} foto</td>
          <td class="p-3"><span class="rounded-md px-2 py-0.5 text-xs font-semibold {{ $a->is_published ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-600' }}">{{ $a->is_published ? 'Terbit' : 'Draft' }}</span></td></tr>
    @empty
      <tr><td class="p-6 text-center text-slate-500">Belum ada album. Mulai dengan membuat album pertama.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
@endsection
