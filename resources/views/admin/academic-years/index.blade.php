@extends('layouts.admin')
@section('title', 'Tahun Ajaran')

@section('content')
@php $in = 'block w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600'; @endphp
<form method="POST" action="{{ route('admin.academic-years.store') }}" class="flex max-w-xl flex-wrap items-center gap-3">
    @csrf
    <input name="name" required maxlength="20" placeholder="Mis. 2026/2027" class="{{ $in }} flex-1">
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-blue-700"> Aktif</label>
    <button class="rounded-lg bg-blue-700 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800">Tambah</button>
</form>

<div class="mt-6 max-w-3xl divide-y divide-slate-100 rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
    @forelse($years as $year)
        <div class="flex flex-wrap items-center gap-3 p-4">
            <form method="POST" action="{{ route('admin.academic-years.update', $year) }}" class="flex flex-1 flex-wrap items-center gap-3">
                @csrf @method('PUT')
                <input name="name" value="{{ $year->name }}" required maxlength="20" class="{{ $in }} flex-1">
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-blue-700" @checked($year->is_active)> Aktif</label>
                <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white">Simpan</button>
            </form>
            <span class="text-xs text-slate-500">{{ $year->albums_count }} album</span>
            <form method="POST" action="{{ route('admin.academic-years.destroy', $year) }}" onsubmit="return confirm('Hapus tahun ajaran ini? Album terkait tidak ikut terhapus.')">
                @csrf @method('DELETE')
                <button class="text-sm text-red-600 hover:underline">Hapus</button>
            </form>
        </div>
    @empty
        <p class="p-8 text-center text-sm text-slate-500">Belum ada tahun ajaran.</p>
    @endforelse
</div>
@endsection
