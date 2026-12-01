@extends('layouts.admin')
@section('title', 'Buat Album')

@section('content')
<form method="POST" action="{{ route('admin.albums.store') }}" class="max-w-3xl rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    @csrf
    @include('admin.albums._form')
    <div class="mt-6 flex gap-3">
        <button class="rounded-lg bg-blue-700 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800">Simpan &amp; Unggah Foto</button>
        <a href="{{ route('admin.albums.index') }}" class="rounded-lg border border-slate-300 px-5 py-2 text-sm text-slate-600">Batal</a>
    </div>
</form>
@endsection
