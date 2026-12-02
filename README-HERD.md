# Galeri SMK TI DWIGUNA (Laravel + Laravel Herd)

Isi zip ini adalah file aplikasi yang ditimpakan ke proyek Laravel 11/12 yang baru.

## Langkah pemasangan di Laravel Herd

1. Buat proyek baru di folder Herd, misalnya `C:\Users\NAMA\Herd\galeri-dwiguna`
   (Herd > Sites > New Site > Laravel, atau `laravel new galeri-dwiguna`). Pilih database SQLite jika tidak ingin repot, atau MySQL.
2. Ekstrak zip ini ke folder proyek tersebut dan pilih "Replace" bila ditanya.
3. Buka terminal di folder proyek, lalu jalankan:

   composer require intervention/image:^3.0
   php artisan migrate --seed
   php artisan storage:link

4. Buka `http://galeri-dwiguna.test` (nama folder + `.test`). Tidak perlu `php artisan serve`.
5. Masuk di `/login`:
   - Email: `admin@dwiguna.sch.id`
   - Kata sandi: `password` (segera ganti lewat menu Pengguna)

Opsional di `.env`: `APP_NAME="SMK TI DWIGUNA"` dan `APP_LOCALE=id`.

## Google Maps

1. Buka Google Maps, cari SMK TI DWIGUNA.
2. Klik Bagikan > tab Sematkan peta > Salin HTML.
3. Di dashboard buka Identitas sekolah, tempel di kolom Peta lokasi Google Maps, isi juga Alamat, lalu simpan.
4. Peta dan tombol "Buka di Google Maps" muncul di bagian bawah beranda.

## Batas unggah foto di Herd

Herd > Settings > PHP: naikkan `upload_max_filesize` (mis. 64M) dan `post_max_size` (mis. 128M).
PHP membatasi 20 berkas per sekali kirim (`max_file_uploads`); unggah foto per 20 atau naikkan nilainya di php.ini.

## Peran pengguna

- Super Admin: semua menu (kategori, tahun ajaran, identitas sekolah, pengguna, album).
- Operator: hanya album, foto, dan video.

## Catatan

- Jika folder lama Anda sudah punya database berisi data, jangan jalankan `migrate:fresh` di sana (menghapus semua data). Pasang paket ini sebagai proyek baru.
- Foto dikompres (maks. 1920 px), dibuatkan thumbnail 480x360, dan di-encode ulang menjadi JPG.

## Fitur tambahan: suka, komentar, mode gelap

- Pengunjung bisa menyukai album (satu kali per perangkat, tanpa login) dan menulis komentar di halaman album.
- Komentar langsung tampil. Admin bisa menyembunyikan atau menghapusnya di menu Komentar. Untuk menyetujui dulu sebelum tampil, ubah `'is_approved' => true` menjadi `false` di `app/Http/Controllers/CommentController.php`.
- Pengiriman komentar dibatasi 5 kali per menit dan memakai kolom jebakan anti-spam.
- Tombol mode gelap/terang ada di navbar, sidebar admin, dan halaman login. Pilihan tersimpan di browser dan mengikuti pengaturan sistem pada kunjungan pertama.

Jika proyek sudah pernah dipasang dari zip sebelumnya, cukup timpa file lalu jalankan:

    php artisan migrate

## Jalan pintas (Windows)

Klik dua kali `pasang.bat` di folder proyek, atau jalankan di terminal. File ini menjalankan composer, migrasi database (termasuk tabel suka dan komentar), seeder, dan storage:link sekaligus.

Jika muncul error `no such table: ...`, berarti migrasi belum dijalankan. Jalankan `php artisan migrate`.

## Database lama sudah berisi tabel

Migrasi di paket ini aman dijalankan di database lama: tabel yang sudah ada dilewati dan kolom yang kurang ditambahkan, jadi data album yang ada tidak hilang. Jalankan `php artisan migrate`, lalu cek hasilnya dengan `php artisan migrate:status` (semua harus berstatus Ran).

Jika tetap bermasalah dan data lama boleh dihapus, `php artisan migrate:fresh --seed` membuat ulang seluruh database dari nol (SEMUA DATA LAMA HILANG).
