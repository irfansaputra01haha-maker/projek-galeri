# Website Galeri SMK TI DWIGUNA (Laravel 11/12)

Folder ini adalah **file aplikasi** (model, controller, view, migrasi, routes) yang ditimpa
ke atas instalasi Laravel baru.

## Instalasi

```bash
# 1. Buat proyek Laravel baru (PHP 8.2+, ekstensi GD dengan dukungan WebP)
composer create-project laravel/laravel smk-ti-dwiguna
cd smk-ti-dwiguna

# 2. Pasang library pengolah gambar
composer require intervention/image

# 3. Salin seluruh isi folder ini ke dalam proyek (timpa file yang sama:
#    bootstrap/app.php, app/Models/User.php, app/Providers/AppServiceProvider.php,
#    database/seeders/DatabaseSeeder.php, routes/web.php)

# 4. Atur .env: koneksi database, lalu tambahkan/ubah:
#    APP_NAME="SMK TI DWIGUNA"
#    APP_LOCALE=id
#    APP_TIMEZONE=Asia/Jakarta
#    ADMIN_PASSWORD=password-rahasia-anda     (opsional, untuk password awal admin)

# 5. Migrasi, data awal, dan link storage
php artisan migrate --seed
php artisan storage:link

# 6. Jalankan
php artisan serve
```

- Website publik : http://127.0.0.1:8000
- Login admin    : http://127.0.0.1:8000/admin/login
- Akun awal      : `admin@smktidwiguna.sch.id` / `Dwiguna#2026` (atau nilai `ADMIN_PASSWORD`) -- **segera ganti**.

## Peran pengguna
- **Super Admin**: semua fitur (album, video, kategori, tahun ajaran, pengguna, identitas sekolah).
- **Operator / Tim Dokumentasi**: hanya album & foto miliknya sendiri.

## Catatan produksi
- Naikkan `upload_max_filesize` (>= 6M) dan `post_max_size` di php.ini. Foto diunggah satu per satu, jadi `max_file_uploads` tidak jadi masalah.
- Tailwind, Alpine.js, dan GLightbox dimuat lewat CDN supaya langsung jalan. Untuk produksi, sebaiknya Tailwind dibangun lewat Vite.
- Backup otomatis (opsional): `composer require spatie/laravel-backup`, lalu jadwalkan `backup:run` di `routes/console.php`.
