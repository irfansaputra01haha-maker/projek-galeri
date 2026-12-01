@php
    $in = 'mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600';
    $v = $video ?? null;
@endphp
<div class="grid gap-4 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="text-sm font-medium">Judul Video *</label>
        <input name="title" value="{{ old('title', $v?->title) }}" required maxlength="150" class="{{ $in }}">
    </div>
    <div class="md:col-span-2">
        <label class="text-sm font-medium">Tautan YouTube *</label>
        <input type="url" name="youtube_url" value="{{ old('youtube_url', $v?->youtube_url) }}" required class="{{ $in }}" placeholder="https://www.youtube.com/watch?v=...">
    </div>
    <div>
        <label class="text-sm font-medium">Kategori</label>
        <select name="category_id" class="{{ $in }}">
            <option value="">-</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $v?->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="text-sm font-medium">Deskripsi</label>
        <textarea name="description" rows="3" class="{{ $in }}">{{ old('description', $v?->description) }}</textarea>
    </div>
</div>
