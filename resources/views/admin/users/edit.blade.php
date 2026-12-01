@extends('layouts.admin')
@section('title', 'Ubah Pengguna')

@section('content')
@php $in = 'mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600'; @endphp
<form method="POST" action="{{ route('admin.users.update', $user) }}" class="max-w-2xl rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    @csrf @method('PUT')
    <div class="grid gap-4 md:grid-cols-2">
        <div><label class="text-sm font-medium">Nama *</label><input name="name" value="{{ old('name', $user->name) }}" required class="{{ $in }}"></div>
        <div><label class="text-sm font-medium">Email *</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required class="{{ $in }}"></div>
        <div><label class="text-sm font-medium">Password baru <span class="font-normal text-slate-400">(kosongkan jika tidak diganti)</span></label><input type="password" name="password" minlength="8" class="{{ $in }}"></div>
        <div>
            <label class="text-sm font-medium">Peran *</label>
            <select name="role" class="{{ $in }}" @disabled($user->id === auth()->id())>
                @foreach(\App\Models\User::ROLES as $key => $label)<option value="{{ $key }}" @selected(old('role', $user->role) === $key)>{{ $label }}</option>@endforeach
            </select>
            @if($user->id === auth()->id())
                <input type="hidden" name="role" value="{{ $user->role }}">
                <p class="mt-1 text-xs text-slate-400">Peran akun sendiri tidak dapat diubah.</p>
            @endif
        </div>
    </div>
    <div class="mt-5 flex gap-3">
        <button class="rounded-lg bg-blue-700 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800">Simpan</button>
        <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-slate-300 px-5 py-2 text-sm text-slate-600">Batal</a>
    </div>
</form>
@endsection
