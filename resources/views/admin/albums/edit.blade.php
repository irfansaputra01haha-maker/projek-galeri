@extends('layouts.admin')
@section('title', 'Kelola Album')

@section('content')
@php $in = 'block w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600'; @endphp

<form method="POST" action="{{ route('admin.albums.update', $album) }}" class="max-w-4xl rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    @csrf @method('PUT')
    @include('admin.albums._form')
    <div class="mt-6 flex flex-wrap gap-3">
        <button class="rounded-lg bg-blue-700 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800">Simpan Perubahan</button>
        <a href="{{ route('albums.show', $album->slug) }}" target="_blank" class="rounded-lg border border-slate-300 px-5 py-2 text-sm text-slate-600">Lihat di Website</a>
        <a href="{{ route('admin.albums.index') }}" class="rounded-lg px-5 py-2 text-sm text-slate-500">Kembali</a>
    </div>
</form>

<section class="mt-8 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    <h2 class="text-lg font-semibold text-slate-900">Foto Album <span class="text-sm font-normal text-slate-500">({{ $photos->count() }})</span></h2>

    <div id="dropzone" class="mt-4 cursor-pointer rounded-xl border-2 border-dashed border-slate-300 p-8 text-center transition hover:border-blue-500">
        <input type="file" id="fileInput" multiple accept="image/jpeg,image/png,image/webp" class="hidden">
        <p class="text-sm text-slate-600"><span class="font-semibold text-blue-700">Seret &amp; lepas</span> foto ke sini, atau klik untuk memilih banyak file sekaligus.</p>
        <p class="mt-1 text-xs text-slate-400">JPG, PNG, WEBP &middot; maks. 5 MB per foto &middot; otomatis dikompres &amp; dibuatkan thumbnail</p>
    </div>
    <ul id="queue" class="mt-3 space-y-1 text-sm"></ul>

    @if($photos->isEmpty())
        <p class="mt-6 text-center text-sm text-slate-500">Belum ada foto.</p>
    @else
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($photos as $photo)
                <div class="overflow-hidden rounded-xl ring-1 ring-slate-200">
                    <div class="relative aspect-[4/3] bg-slate-100">
                        <img src="{{ $photo->thumb_url }}" alt="{{ $photo->caption ?: $album->title }}" loading="lazy" class="h-full w-full object-cover">
                        @if($album->cover_photo_id == $photo->id)
                            <span class="absolute left-2 top-2 rounded bg-amber-400 px-2 py-0.5 text-xs font-semibold text-slate-900">Sampul</span>
                        @endif
                    </div>
                    <div class="space-y-2 p-3">
                        <form method="POST" action="{{ route('admin.photos.update', $photo) }}" class="flex gap-2">
                            @csrf @method('PATCH')
                            <input name="caption" value="{{ $photo->caption }}" maxlength="255" placeholder="Keterangan foto" class="{{ $in }} min-w-0 flex-1">
                            <input name="sort_order" type="number" min="0" value="{{ $photo->sort_order }}" title="Urutan" class="{{ $in }} w-16">
                            <button class="rounded-lg bg-slate-800 px-3 text-xs font-medium text-white">Simpan</button>
                        </form>
                        <div class="flex items-center justify-between text-xs">
                            @if($album->cover_photo_id != $photo->id)
                                <form method="POST" action="{{ route('admin.photos.cover', $photo) }}">@csrf
                                    <button class="text-blue-700 hover:underline">Jadikan sampul</button>
                                </form>
                            @else
                                <span class="text-slate-400">Sampul album</span>
                            @endif
                            <form method="POST" action="{{ route('admin.photos.destroy', $photo) }}" onsubmit="return confirm('Hapus foto ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection

@push('scripts')
<script>
(() => {
    const url = @json(route('admin.albums.photos.store', $album));
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const zone = document.getElementById('dropzone');
    const input = document.getElementById('fileInput');
    const queue = document.getElementById('queue');
    const MAX = 5 * 1024 * 1024;
    let busy = false;

    zone.addEventListener('click', () => input.click());
    input.addEventListener('change', () => { upload([...input.files]); input.value = ''; });
    ['dragenter', 'dragover'].forEach(e => zone.addEventListener(e, ev => { ev.preventDefault(); zone.classList.add('border-blue-500', 'bg-blue-50'); }));
    ['dragleave', 'drop'].forEach(e => zone.addEventListener(e, ev => { ev.preventDefault(); zone.classList.remove('border-blue-500', 'bg-blue-50'); }));
    zone.addEventListener('drop', ev => upload([...ev.dataTransfer.files]));

    async function upload(files) {
        if (busy) return;
        files = files.filter(f => /^image\/(jpeg|png|webp)$/.test(f.type));
        if (!files.length) return;
        busy = true;
        let okCount = 0;

        for (const file of files) {
            const li = document.createElement('li');
            li.className = 'flex justify-between rounded-lg bg-slate-50 px-3 py-1.5';
            li.innerHTML = '<span class="truncate"></span><span class="ml-3 shrink-0 text-slate-500">Mengunggah...</span>';
            li.firstChild.textContent = file.name;
            queue.appendChild(li);
            const status = li.lastChild;

            if (file.size > MAX) { status.textContent = 'Gagal: lebih dari 5 MB'; status.className = 'ml-3 shrink-0 text-red-600'; continue; }

            try {
                const fd = new FormData();
                fd.append('photo', file);
                const res = await fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }, body: fd });
                if (res.ok) { okCount++; status.textContent = 'Selesai'; status.className = 'ml-3 shrink-0 text-emerald-600'; }
                else {
                    const j = await res.json().catch(() => ({}));
                    status.textContent = 'Gagal: ' + (j.errors?.photo?.[0] || j.message || res.status);
                    status.className = 'ml-3 shrink-0 text-red-600';
                }
            } catch (e) { status.textContent = 'Gagal: koneksi terputus'; status.className = 'ml-3 shrink-0 text-red-600'; }
        }

        busy = false;
        if (okCount) setTimeout(() => location.reload(), 900);
    }
})();
</script>
@endpush
