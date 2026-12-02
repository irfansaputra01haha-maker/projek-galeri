@extends('layouts.admin')
@section('title', 'Buat album')
@section('content')
<h1 class="mb-6 font-display text-3xl font-extrabold">Buat album</h1>
@include('admin.albums._form', ['action' => route('admin.albums.store')])
@endsection
