<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

// ----- Publik -----
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/galeri', [GalleryController::class, 'index'])->name('albums.index');
Route::get('/galeri/{album:slug}', [GalleryController::class, 'show'])->name('albums.show');
Route::get('/video', [VideoController::class, 'index'])->name('videos.index');

// ----- Admin -----
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:6,1');
    });

    Route::middleware(['auth', 'role:super_admin,operator'])->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Album & foto (Super Admin + Operator)
        Route::resource('albums', Admin\AlbumController::class)->except('show');
        Route::post('albums/{album}/photos', [Admin\PhotoController::class, 'store'])->name('albums.photos.store');
        Route::patch('photos/{photo}', [Admin\PhotoController::class, 'update'])->name('photos.update');
        Route::post('photos/{photo}/cover', [Admin\PhotoController::class, 'cover'])->name('photos.cover');
        Route::delete('photos/{photo}', [Admin\PhotoController::class, 'destroy'])->name('photos.destroy');

        // Khusus Super Admin
        Route::middleware('role:super_admin')->group(function () {
            Route::resource('categories', Admin\CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
            Route::resource('academic-years', Admin\AcademicYearController::class)
                ->only(['index', 'store', 'update', 'destroy'])
                ->parameters(['academic-years' => 'academic_year']);
            Route::resource('videos', Admin\VideoController::class)->except('show');
            Route::resource('users', Admin\UserController::class)->except('show');
            Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
        });
    });
});
