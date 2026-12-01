@php
    $in = 'mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600';
    $a = $album ?? null;
@endphp
<div class="grid gap-4 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="text-sm font-medium">Judul Album *</label>
        <input name="title" value="{{ old('title', $a?->title) }}" required maxlength="150" class="{{ $in }}" placeholder="Contoh: Upacara HUT RI 2026">
    </div>
    <div>
        <label class="text-sm font-medium">Kategori *</label>
        <select name="category_id" required class="{{ $in }}">
            <option value="">Pilih kategori</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $a?->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-sm font-medium">Tahun Ajaran</label>
        <select name="academic_year_id" class="{{ $in }}">
            <option value="">-</option>
            @foreach($years as $y)
                <option value="{{ $y->id }}" @selected(old('academic_year_id', $a?->academic_year_id ?? ($defaultYear ?? null)) == $y->id)>{{ $y->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-sm font-medium">Tanggal Kegiatan *</label>
        <input type="date" name="event_date" value="{{ old('event_date', $a?->event_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required class="{{ $in }}">
    </div>
    <div>
        <label class="text-sm font-medium">Lokasi</label>
        <input name="location" value="{{ old('location', $a?->location) }}" maxlength="150" class="{{ $in }}">
    </div>
    <div>
        <label class="text-sm font-medium">Fotografer / Tim Dokumentasi</label>
        <input name="photographer" value="{{ old('photographer', $a?->photographer) }}" maxlength="150" class="{{ $in }}">
    </div>
    <div>
        <label class="text-sm font-medium">Tag <span class="font-normal text-slate-400">(pisahkan dengan koma)</span></label>
        <input name="tags" value="{{ old('tags', $a?->tags) }}" maxlength="255" class="{{ $in }}" placeholder="upacara, hut ri, osis">
    </div>
    <div class="md:col-span-2">
        <label class="text-sm font-medium">Deskripsi</label>
        <textarea name="description" rows="4" class="{{ $in }}">{{ old('description', $a?->description) }}</textarea>
    </div>
    <label class="flex items-center gap-2 text-sm md:col-span-2">
        <input type="checkbox" name="is_published" value="1" class="rounded border-slate-300 text-blue-700" @checked(old('is_published', $a?->is_published ?? false))>
        Terbitkan album (tampil di website publik)
    </label>
</div>
