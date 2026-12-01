@extends('layouts.admin')
@section('title', 'Pengguna')

@section('content')
@php $in = 'mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600'; @endphp
<form method="POST" action="{{ route('admin.users.store') }}" class="max-w-3xl rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    @csrf
    <h2 class="mb-4 font-semibold text-slate-900">Tambah Pengguna</h2>
    <div class="grid gap-4 md:grid-cols-2">
        <div><label class="text-sm font-medium">Nama *</label><input name="name" value="{{ old('name') }}" required class="{{ $in }}"></div>
        <div><label class="text-sm font-medium">Email *</label><input type="email" name="email" value="{{ old('email') }}" required class="{{ $in }}"></div>
        <div><label class="text-sm font-medium">Password * <span class="font-normal text-slate-400">(min. 8 karakter)</span></label><input type="password" name="password" required minlength="8" class="{{ $in }}"></div>
        <div>
            <label class="text-sm font-medium">Peran *</label>
            <select name="role" class="{{ $in }}">
                @foreach(\App\Models\User::ROLES as $key => $label)<option value="{{ $key }}" @selected(old('role', 'operator') === $key)>{{ $label }}</option>@endforeach
            </select>
        </div>
    </div>
    <button class="mt-5 rounded-lg bg-blue-700 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800">Tambah Pengguna</button>
</form>

<div class="mt-6 overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
            <tr><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Peran</th><th class="px-4 py-3">Album</th><th class="px-4 py-3 text-right">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($users as $user)
                <tr>
                    <td class="px-4 py-3 font-medium text-slate-900">{{ $user->name }}</td>
                    <td class="px-4 py-3">{{ $user->email }}</td>
                    <td class="px-4 py-3">{{ \App\Models\User::ROLES[$user->role] ?? $user->role }}</td>
                    <td class="px-4 py-3">{{ $user->albums_count }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="{{ route('admin.users.edit', $user) }}" class="font-medium text-blue-700 hover:underline">Ubah</a>
                        @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="ml-3 inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
