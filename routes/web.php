<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\VideoGalleryController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/galeri/{album:slug}', [GalleryController::class, 'show'])->name('gallery.show');
Route::get('/video', [VideoGalleryController::class, 'index'])->name('videos.index');
Route::post('/galeri/{album:slug}/suka', [LikeController::class, 'toggle'])->middleware('throttle:30,1')->name('gallery.like');
Route::post('/galeri/{album:slug}/komentar', [CommentController::class, 'store'])->middleware('throttle:5,1')->name('gallery.comments.store');

// ---------- Autentikasi ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1');
});
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// ---------- Dashboard Admin ----------
Route::prefix('admin')->name('admin.')
    ->middleware(['auth', EnsureRole::class . ':super_admin,operator'])
    ->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::resource('albums', Admin\AlbumController::class)->except('show');
        Route::post('albums/{album}/photos', [Admin\PhotoController::class, 'store'])->name('albums.photos.store');
        Route::patch('photos/{photo}', [Admin\PhotoController::class, 'update'])->name('photos.update');
        Route::post('photos/{photo}/cover', [Admin\PhotoController::class, 'cover'])->name('photos.cover');
        Route::delete('photos/{photo}', [Admin\PhotoController::class, 'destroy'])->name('photos.destroy');

        Route::resource('videos', Admin\VideoController::class)->except(['create', 'show']);

        Route::get('comments', [Admin\CommentController::class, 'index'])->name('comments.index');
        Route::patch('comments/{comment}', [Admin\CommentController::class, 'toggle'])->name('comments.toggle');
        Route::delete('comments/{comment}', [Admin\CommentController::class, 'destroy'])->name('comments.destroy');

        // Khusus Super Admin
        Route::middleware(EnsureRole::class . ':super_admin')->group(function () {
            Route::resource('categories', Admin\CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
            Route::resource('academic-years', Admin\AcademicYearController::class)
                ->only(['index', 'store', 'update', 'destroy'])
                ->parameters(['academic-years' => 'academic_year']);
            Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
            Route::resource('users', Admin\UserController::class)->except('show');
        });
    });
