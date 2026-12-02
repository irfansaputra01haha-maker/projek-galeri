@extends('layouts.admin')
@section('title', 'Video')
@section('content')
@php $inp = 'mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5'; @endphp
<h1 class="font-display text-3xl font-extrabold">Video</h1>
<form method="POST" action="{{ route('admin.videos.store') }}" class="mt-6 grid gap-3 rounded-2xl bg-white p-5 ring-1 ring-slate-200 md:grid-cols-2">
  @csrf
  <div><label class="text-sm font-semibold">Judul video</label><input name="title" required value="{{ old('title') }}" class="{{ $inp }}"></div>
  <div><label class="text-sm font-semibold">Tautan YouTube</label><input name="youtube_url" required value="{{ old('youtube_url') }}" placeholder="https://www.youtube.com/watch?v=..." class="{{ $inp }}"></div>
  <div><label class="text-sm font-semibold">Kategori</label>
    <select name="category_id" class="{{ $inp }}"><option value="">Tanpa kategori</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
  <div><label class="text-sm font-semibold">Deskripsi singkat</label><input name="description" value="{{ old('description') }}" class="{{ $inp }}"></div>
  <div class="md:col-span-2"><button class="rounded-xl bg-cobalt px-6 py-2.5 font-semibold text-white hover:bg-cobalt-dark">Tambah video</button></div>
</form>
<div class="mt-6 overflow-x-auto rounded-2xl bg-white ring-1 ring-slate-200">
  <table class="w-full text-left text-sm"><tbody class="divide-y divide-slate-100">
  @forelse($videos as $v)
    <tr>
      <td class="p-3"><div class="flex items-center gap-3"><img src="{{ $v->thumbnail_url }}" alt="" class="h-12 w-20 rounded-lg object-cover"><span class="font-semibold">{{ $v->title }}</span></div></td>
      <td class="p-3 text-slate-500">{{ $v->category?->name ?? '-' }}</td>
      <td class="whitespace-nowrap p-3 text-right">
        <a href="{{ route('admin.videos.edit', $v) }}" class="font-semibold text-cobalt">Ubah</a>
        <form method="POST" action="{{ route('admin.videos.destroy', $v) }}" class="ml-3 inline" onsubmit="return confirm('Hapus video ini?')">@csrf @method('DELETE')<button class="font-semibold text-red-600">Hapus</button></form>
      </td>
    </tr>
  @empty
    <tr><td class="p-8 text-center text-slate-500">Belum ada video.</td></tr>
  @endforelse
  </tbody></table>
</div>
<div class="mt-4">{{ $videos->links() }}</div>
@endsection
