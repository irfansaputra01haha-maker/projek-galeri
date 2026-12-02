@extends('layouts.admin')
@section('title', 'Pengguna')
@section('content')
<div class="flex items-center justify-between"><h1 class="font-display text-3xl font-extrabold">Pengguna</h1>
  <a href="{{ route('admin.users.create') }}" class="rounded-xl bg-cobalt px-4 py-2 font-semibold text-white hover:bg-cobalt-dark">Tambah pengguna</a></div>
<div class="mt-6 overflow-x-auto rounded-2xl bg-white ring-1 ring-slate-200">
  <table class="w-full text-left text-sm"><tbody class="divide-y divide-slate-100">
  @foreach($users as $u)
    <tr><td class="p-3 font-semibold">{{ $u->name }}</td><td class="p-3 text-slate-500">{{ $u->email }}</td>
      <td class="p-3"><span class="rounded-md bg-cobalt-soft px-2 py-0.5 text-xs font-semibold text-cobalt">{{ $u->isSuperAdmin() ? 'Super Admin' : 'Operator' }}</span></td>
      <td class="whitespace-nowrap p-3 text-right">
        <a href="{{ route('admin.users.edit', $u) }}" class="font-semibold text-cobalt">Ubah</a>
        @if(! $u->is(auth()->user()))
          <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="ml-3 inline" onsubmit="return confirm('Hapus pengguna ini?')">@csrf @method('DELETE')<button class="font-semibold text-red-600">Hapus</button></form>
        @endif
      </td></tr>
  @endforeach
  </tbody></table>
</div>
@endsection
