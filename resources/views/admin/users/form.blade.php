@extends('layouts.admin')
@section('title', $user->exists ? 'Ubah pengguna' : 'Tambah pengguna')
@section('content')
@php $inp = 'mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5'; @endphp
<h1 class="mb-6 font-display text-3xl font-extrabold">{{ $user->exists ? 'Ubah pengguna' : 'Tambah pengguna' }}</h1>
<form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="grid max-w-xl gap-3 rounded-2xl bg-white p-5 ring-1 ring-slate-200">
  @csrf @if($user->exists) @method('PUT') @endif
  <div><label class="text-sm font-semibold">Nama</label><input name="name" required value="{{ old('name', $user->name) }}" class="{{ $inp }}"></div>
  <div><label class="text-sm font-semibold">Email</label><input type="email" name="email" required value="{{ old('email', $user->email) }}" class="{{ $inp }}"></div>
  <div><label class="text-sm font-semibold">Peran</label>
    @if($user->is(auth()->user()))<input type="hidden" name="role" value="{{ $user->role }}">@endif
    <select name="role" class="{{ $inp }}" @disabled($user->is(auth()->user()))>
      <option value="operator" @selected(old('role', $user->role) === 'operator')>Operator (unggah dan edit album, foto, video)</option>
      <option value="super_admin" @selected(old('role', $user->role) === 'super_admin')>Super Admin (akses penuh)</option>
    </select></div>
  <div><label class="text-sm font-semibold">Kata sandi {{ $user->exists ? '(kosongkan jika tidak diganti)' : '' }}</label><input type="password" name="password" {{ $user->exists ? '' : 'required' }} class="{{ $inp }}"></div>
  <div><label class="text-sm font-semibold">Ulangi kata sandi</label><input type="password" name="password_confirmation" class="{{ $inp }}"></div>
  <div><button class="rounded-xl bg-cobalt px-6 py-2.5 font-semibold text-white hover:bg-cobalt-dark">Simpan</button></div>
</form>
@endsection
