@extends('layouts.admin')
@section('title', 'Kelola album')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
  <h1 class="font-display text-3xl font-extrabold">{{ $album->title }}</h1>
  <form method="POST" action="{{ route('admin.albums.destroy', $album) }}" onsubmit="return confirm('Hapus album beserta semua fotonya?')">
    @csrf @method('DELETE')<button class="rounded-xl px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">Hapus album</button>
  </form>
</div>
@include('admin.albums._form', ['action' => route('admin.albums.update', $album)])

<h2 class="mb-3 mt-10 font-display text-2xl font-extrabold">Unggah foto</h2>
<form method="POST" action="{{ route('admin.albums.photos.store', $album) }}" enctype="multipart/form-data"
      x-data="{ count: 0, over: false, busy: false, drop(e) { this.over = false; this.$refs.input.files = e.dataTransfer.files; this.count = e.dataTransfer.files.length } }"
      @submit="busy = true">
  @csrf
  <label @dragover.prevent="over = true" @dragleave.prevent="over = false" @drop.prevent="drop($event)"
         :class="over ? 'border-cobalt bg-cobalt-soft' : 'border-slate-300 bg-white'"
         class="flex cursor-pointer flex-col items-center rounded-2xl border-2 border-dashed p-10 text-center">
    <input x-ref="input" type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" class="hidden" @change="count = $event.target.files.length">
    <span class="font-semibold">Seret foto ke sini, atau klik untuk memilih</span>
    <span class="mt-1 text-sm text-slate-500">JPG, PNG, atau WebP, maksimal 5 MB per foto. Foto dikompres dan dibuatkan thumbnail otomatis.</span>
    <span x-show="count" x-cloak class="mt-3 font-semibold text-cobalt" x-text="count + ' foto dipilih'"></span>
  </label>
  <button x-show="count" x-cloak :disabled="busy" class="mt-3 rounded-xl bg-cobalt px-6 py-2.5 font-semibold text-white disabled:opacity-60" x-text="busy ? 'Mengunggah, mohon tunggu...' : 'Unggah sekarang'"></button>
</form>

<h2 class="mb-3 mt-10 font-display text-2xl font-extrabold">Foto dalam album ({{ $album->photos->count() }})</h2>
@if($album->photos->isEmpty())
  <p class="rounded-2xl bg-white p-8 text-center text-slate-500 ring-1 ring-slate-200">Belum ada foto. Unggah foto pertama di atas.</p>
@else
  <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
    @foreach($album->photos as $photo)
      <div class="overflow-hidden rounded-2xl bg-white ring-1 {{ $album->cover_image === $photo->file_path ? 'ring-signal ring-2' : 'ring-slate-200' }}">
        <img loading="lazy" src="{{ $photo->thumb_url }}" alt="" class="aspect-[4/3] w-full object-cover">
        <div class="space-y-2 p-3">
          <form method="POST" action="{{ route('admin.photos.update', $photo) }}" class="flex gap-1">
            @csrf @method('PATCH')
            <input name="caption" value="{{ $photo->caption }}" placeholder="Keterangan foto" class="min-w-0 flex-1 rounded-lg border border-slate-200 px-2 py-1 text-sm">
            <button class="rounded-lg border border-slate-300 px-2 text-sm font-semibold">Simpan</button>
          </form>
          <div class="flex items-center justify-between text-sm font-semibold">
            @if($album->cover_image === $photo->file_path)
              <span class="text-amber-600">Sampul album</span>
            @else
              <form method="POST" action="{{ route('admin.photos.cover', $photo) }}">@csrf<button class="text-cobalt">Jadikan sampul</button></form>
            @endif
            <form method="POST" action="{{ route('admin.photos.destroy', $photo) }}" onsubmit="return confirm('Hapus foto ini?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@endif
@endsection
