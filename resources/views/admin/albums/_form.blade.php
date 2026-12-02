@php $inp = 'mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 focus:border-cobalt focus:outline-none'; @endphp
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="grid gap-4 rounded-2xl bg-white p-5 ring-1 ring-slate-200 md:grid-cols-2">
  @csrf
  @if($album->exists) @method('PUT') @endif
  <div class="md:col-span-2"><label class="text-sm font-semibold">Judul kegiatan</label>
    <input name="title" value="{{ old('title', $album->title) }}" required class="{{ $inp }}" placeholder="Contoh: Upacara HUT RI 2026"></div>
  <div><label class="text-sm font-semibold">Kategori</label>
    <select name="category_id" class="{{ $inp }}"><option value="">Tanpa kategori</option>
      @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $album->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
    </select></div>
  <div><label class="text-sm font-semibold">Tahun ajaran</label>
    <select name="academic_year_id" class="{{ $inp }}"><option value="">-</option>
      @foreach($years as $y)<option value="{{ $y->id }}" @selected(old('academic_year_id', $album->academic_year_id) == $y->id)>{{ $y->name }}</option>@endforeach
    </select></div>
  <div><label class="text-sm font-semibold">Tanggal kegiatan</label>
    <input type="date" name="event_date" value="{{ old('event_date', $album->event_date?->format('Y-m-d')) }}" class="{{ $inp }}"></div>
  <div><label class="text-sm font-semibold">Lokasi</label>
    <input name="location" value="{{ old('location', $album->location) }}" class="{{ $inp }}"></div>
  <div class="md:col-span-2"><label class="text-sm font-semibold">Fotografer / tim dokumentasi</label>
    <input name="photographer" value="{{ old('photographer', $album->photographer) }}" class="{{ $inp }}"></div>
  <div class="md:col-span-2"><label class="text-sm font-semibold">Deskripsi</label>
    <textarea name="description" rows="4" class="{{ $inp }}">{{ old('description', $album->description) }}</textarea></div>
  @unless($album->exists)
  <div class="md:col-span-2" x-data="{ count: 0, over: false, drop(e) { this.over = false; this.$refs.input.files = e.dataTransfer.files; this.count = e.dataTransfer.files.length } }">
    <label class="text-sm font-semibold">Foto album (boleh pilih banyak sekaligus)</label>
    <label @dragover.prevent="over = true" @dragleave.prevent="over = false" @drop.prevent="drop($event)"
           :class="over ? 'border-cobalt bg-cobalt-soft' : 'border-slate-300'"
           class="mt-1 flex cursor-pointer flex-col items-center rounded-2xl border-2 border-dashed p-8 text-center">
      <input x-ref="input" type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" class="hidden" @change="count = $event.target.files.length">
      <span class="font-semibold">Seret foto ke sini, atau klik untuk memilih</span>
      <span class="mt-1 text-sm text-slate-500">JPG, PNG, atau WebP, maksimal 5 MB per foto. Bisa juga ditambah nanti.</span>
      <span x-show="count" x-cloak class="mt-3 font-semibold text-cobalt" x-text="count + ' foto dipilih'"></span>
    </label>
  </div>
  @endunless
  <label class="flex items-center gap-2 text-sm font-semibold md:col-span-2">
    <input type="checkbox" name="is_published" value="1" class="rounded" @checked(old('is_published', $album->is_published))> Terbitkan album (terlihat oleh pengunjung)</label>
  <div class="md:col-span-2"><button class="rounded-xl bg-cobalt px-6 py-2.5 font-semibold text-white hover:bg-cobalt-dark">Simpan album</button></div>
</form>
