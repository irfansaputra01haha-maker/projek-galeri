@extends('layouts.admin')
@section('title', 'Identitas Sekolah')

@section('content')
@php $in = 'mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600'; @endphp
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="max-w-4xl space-y-6">
    @csrf @method('PUT')

    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <h2 class="mb-4 font-semibold text-slate-900">Profil Sekolah</h2>
        <div class="grid gap-4 md:grid-cols-2">
            <div class="md:col-span-2"><label class="text-sm font-medium">Nama Sekolah *</label><input name="school_name" value="{{ old('school_name', $setting->school_name) }}" required class="{{ $in }}"></div>
            <div class="md:col-span-2"><label class="text-sm font-medium">Tagline / Slogan</label><input name="tagline" value="{{ old('tagline', $setting->tagline) }}" class="{{ $in }}"></div>
            <div class="md:col-span-2"><label class="text-sm font-medium">Alamat</label><input name="address" value="{{ old('address', $setting->address) }}" class="{{ $in }}"></div>
            <div><label class="text-sm font-medium">Telepon</label><input name="phone" value="{{ old('phone', $setting->phone) }}" class="{{ $in }}"></div>
            <div><label class="text-sm font-medium">Email</label><input type="email" name="email" value="{{ old('email', $setting->email) }}" class="{{ $in }}"></div>
        </div>
    </section>

    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <h2 class="mb-4 font-semibold text-slate-900">Media Sosial</h2>
        <div class="grid gap-4 md:grid-cols-3">
            <div><label class="text-sm font-medium">Instagram (URL)</label><input type="url" name="instagram" value="{{ old('instagram', $setting->instagram) }}" class="{{ $in }}" placeholder="https://instagram.com/..."></div>
            <div><label class="text-sm font-medium">Facebook (URL)</label><input type="url" name="facebook" value="{{ old('facebook', $setting->facebook) }}" class="{{ $in }}"></div>
            <div><label class="text-sm font-medium">YouTube (URL)</label><input type="url" name="youtube" value="{{ old('youtube', $setting->youtube) }}" class="{{ $in }}"></div>
        </div>
    </section>

    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <h2 class="mb-4 font-semibold text-slate-900">Logo &amp; Banner</h2>
        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="text-sm font-medium">Logo Sekolah <span class="font-normal text-slate-400">(PNG/JPG/WEBP, maks. 2 MB)</span></label>
                @if($setting->logo_url)<img src="{{ $setting->logo_url }}" alt="Logo" class="mt-2 h-20 w-20 rounded bg-slate-100 object-contain p-1">@endif
                <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" class="mt-2 block w-full text-sm">
            </div>
            <div>
                <label class="text-sm font-medium">Banner Beranda <span class="font-normal text-slate-400">(maks. 5 MB)</span></label>
                @if($setting->banner_url)<img src="{{ $setting->banner_url }}" alt="Banner" class="mt-2 h-20 w-full rounded object-cover">@endif
                <input type="file" name="banner" accept="image/png,image/jpeg,image/webp" class="mt-2 block w-full text-sm">
            </div>
        </div>
    </section>

    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <h2 class="mb-4 font-semibold text-slate-900">Pengaturan Galeri</h2>
        <label class="flex items-start gap-2 text-sm">
            <input type="checkbox" name="watermark_enabled" value="1" class="mt-0.5 rounded border-slate-300 text-blue-700" @checked(old('watermark_enabled', $setting->watermark_enabled))>
            <span><span class="font-medium">Watermark otomatis</span><br><span class="text-slate-500">Tempel logo sekolah di pojok kanan bawah foto yang diunggah berikutnya (butuh logo terunggah). Foto lama tidak berubah.</span></span>
        </label>
        <label class="mt-4 flex items-start gap-2 text-sm">
            <input type="checkbox" name="allow_download" value="1" class="mt-0.5 rounded border-slate-300 text-blue-700" @checked(old('allow_download', $setting->allow_download))>
            <span><span class="font-medium">Izinkan pengunjung mengunduh foto</span><br><span class="text-slate-500">Menampilkan tombol &ldquo;Unduh&rdquo; pada setiap foto di halaman album.</span></span>
        </label>
    </section>

    <button class="rounded-lg bg-blue-700 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">Simpan Pengaturan</button>
</form>
@endsection
