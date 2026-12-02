@extends('layouts.admin')
@section('title', 'Identitas sekolah')
@section('content')
@php $inp = 'mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 focus:border-cobalt focus:outline-none'; @endphp
<h1 class="mb-6 font-display text-3xl font-extrabold">Identitas sekolah</h1>
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="grid max-w-3xl gap-4 rounded-2xl bg-white p-5 ring-1 ring-slate-200 md:grid-cols-2">
  @csrf @method('PUT')
  <div class="md:col-span-2"><label class="text-sm font-semibold">Nama sekolah</label><input name="school_name" required value="{{ old('school_name', $setting->school_name) }}" class="{{ $inp }}"></div>
  <div class="md:col-span-2"><label class="text-sm font-semibold">Tagline</label><input name="tagline" value="{{ old('tagline', $setting->tagline) }}" class="{{ $inp }}"></div>
  <div class="md:col-span-2"><label class="text-sm font-semibold">Judul besar beranda</label><input name="hero_title" value="{{ old('hero_title', $setting->hero_title) }}" class="{{ $inp }}"></div>
  <div class="md:col-span-2"><label class="text-sm font-semibold">Kalimat pendukung beranda</label><textarea name="hero_subtitle" rows="2" class="{{ $inp }}">{{ old('hero_subtitle', $setting->hero_subtitle) }}</textarea></div>

  <div><label class="text-sm font-semibold">Logo sekolah (PNG/JPG, maks. 2 MB)</label>
    @if($setting->logo_url)<img src="{{ $setting->logo_url }}" alt="" class="my-2 h-16 object-contain">@endif
    <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" class="{{ $inp }}"></div>
  <div><label class="text-sm font-semibold">Banner beranda (cadangan jika belum ada album)</label>
    @if($setting->hero_url)<img src="{{ $setting->hero_url }}" alt="" class="my-2 h-16 rounded object-cover">@endif
    <input type="file" name="hero_image" accept="image/png,image/jpeg,image/webp" class="{{ $inp }}"></div>

  <label class="flex items-center gap-2 text-sm font-semibold md:col-span-2"><input type="checkbox" name="watermark_enabled" value="1" class="rounded" @checked(old('watermark_enabled', $setting->watermark_enabled))> Beri watermark logo sekolah otomatis pada foto yang diunggah berikutnya</label>

  <div class="md:col-span-2"><label class="text-sm font-semibold">Alamat</label><textarea name="address" rows="2" class="{{ $inp }}">{{ old('address', $setting->address) }}</textarea></div>
  <div><label class="text-sm font-semibold">Telepon</label><input name="phone" value="{{ old('phone', $setting->phone) }}" class="{{ $inp }}"></div>
  <div><label class="text-sm font-semibold">Email sekolah</label><input type="email" name="email" value="{{ old('email', $setting->email) }}" class="{{ $inp }}"></div>
  <div class="md:col-span-2"><label class="text-sm font-semibold">Instagram (tautan lengkap)</label><input name="instagram" value="{{ old('instagram', $setting->instagram) }}" placeholder="https://instagram.com/..." class="{{ $inp }}"></div>
  <div><label class="text-sm font-semibold">Facebook</label><input name="facebook" value="{{ old('facebook', $setting->facebook) }}" class="{{ $inp }}"></div>
  <div><label class="text-sm font-semibold">YouTube</label><input name="youtube" value="{{ old('youtube', $setting->youtube) }}" class="{{ $inp }}"></div>

  <div class="md:col-span-2 rounded-xl bg-cobalt-soft p-4">
    <label class="text-sm font-semibold">Peta lokasi Google Maps</label>
    <textarea name="maps_embed" rows="3" placeholder='Tempel kode &lt;iframe ...&gt; atau tautan "Sematkan peta" dari Google Maps' class="{{ $inp }}">{{ old('maps_embed', $setting->maps_embed) }}</textarea>
    <p class="mt-2 text-xs text-slate-600">Cara mengambil: buka Google Maps, cari SMK TI DWIGUNA, klik <b>Bagikan</b>, pilih tab <b>Sematkan peta</b>, klik <b>Salin HTML</b>, lalu tempel di sini. Kosongkan untuk menyembunyikan peta.</p>
  </div>

  <div class="md:col-span-2"><button class="rounded-xl bg-cobalt px-6 py-2.5 font-semibold text-white hover:bg-cobalt-dark">Simpan pengaturan</button></div>
</form>
@endsection
