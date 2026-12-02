@extends('layouts.admin')
@section('title', 'Ubah video')
@section('content')
@php $inp = 'mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5'; @endphp
<h1 class="mb-6 font-display text-3xl font-extrabold">Ubah video</h1>
<form method="POST" action="{{ route('admin.videos.update', $video) }}" class="grid max-w-2xl gap-3 rounded-2xl bg-white p-5 ring-1 ring-slate-200">
  @csrf @method('PUT')
  <div><label class="text-sm font-semibold">Judul video</label><input name="title" required value="{{ old('title', $video->title) }}" class="{{ $inp }}"></div>
  <div><label class="text-sm font-semibold">Tautan YouTube</label><input name="youtube_url" required value="{{ old('youtube_url', $video->youtube_url) }}" class="{{ $inp }}"></div>
  <div><label class="text-sm font-semibold">Kategori</label>
    <select name="category_id" class="{{ $inp }}"><option value="">Tanpa kategori</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $video->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
  <div><label class="text-sm font-semibold">Deskripsi</label><textarea name="description" rows="3" class="{{ $inp }}">{{ old('description', $video->description) }}</textarea></div>
  <div><button class="rounded-xl bg-cobalt px-6 py-2.5 font-semibold text-white hover:bg-cobalt-dark">Simpan video</button></div>
</form>
@endsection
