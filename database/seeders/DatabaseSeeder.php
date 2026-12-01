<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@smktidwiguna.sch.id'],
            [
                'name' => 'Super Admin',
                'password' => env('ADMIN_PASSWORD', 'Dwiguna#2026'),
                'role' => 'super_admin',
            ]
        );

        foreach (['Akademik', 'Olahraga', 'Seni & Budaya', 'Ekstrakurikuler', 'Fasilitas', 'Prestasi'] as $name) {
            Category::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }

        AcademicYear::firstOrCreate(['name' => '2025/2026'], ['is_active' => true]);
        AcademicYear::firstOrCreate(['name' => '2024/2025'], ['is_active' => false]);

        Setting::current();
    }
}
