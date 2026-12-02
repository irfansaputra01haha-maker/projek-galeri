<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // GANTI password ini setelah login pertama!
        User::updateOrCreate(
            ['email' => 'admin@dwiguna.sch.id'],
            ['name' => 'Super Admin', 'password' => 'password', 'role' => 'super_admin']
        );

        foreach (['Akademik', 'Olahraga', 'Seni & Budaya', 'Ekstrakurikuler', 'Fasilitas', 'Prestasi'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        foreach (['2024/2025', '2025/2026', '2026/2027'] as $name) {
            AcademicYear::firstOrCreate(['name' => $name]);
        }

        if (! Setting::query()->exists()) {
            Setting::create([
                'school_name'   => 'SMK TI DWIGUNA',
                'tagline'       => 'Sekolah Menengah Kejuruan Teknologi Informasi',
                'hero_title'    => 'Setiap kegiatan Dwiguna tersimpan di sini.',
                'hero_subtitle' => 'Dokumentasi foto dan video kegiatan siswa, guru, dan alumni SMK TI DWIGUNA.',
            ]);
        }
    }
}
