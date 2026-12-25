<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CommunityServiceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/program-studi', [PublicController::class, 'programs'])->name('programs.index');
Route::get('/fasilitas', [PublicController::class, 'facilities'])->name('facilities.index');
Route::get('/berita', [PublicController::class, 'news'])->name('news.index');
Route::get('/berita/{news:slug}', [PublicController::class, 'newsDetail'])->name('news.show');
Route::get('/pengumuman', [PublicController::class, 'announcements'])->name('announcements.index');
Route::get('/pengumuman/{announcement:slug}', [PublicController::class, 'announcementDetail'])->name('announcements.show');
Route::get('/pengabdian-masyarakat', [PublicController::class, 'communityServices'])->name('community-services.index');
Route::get('/pengabdian-masyarakat/{communityService:slug}', [PublicController::class, 'communityServiceDetail'])->name('community-services.show');

// Autentikasi Admin
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Panel Admin (Wajib Login)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,editor'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Dapat diakses Admin & Editor
    Route::resource('news', NewsController::class)->except(['show']);
    Route::resource('announcements', AnnouncementController::class)->except(['show']);
    Route::resource('community-services', CommunityServiceController::class)->except(['show']);

    // Khusus Admin (Editor akan ditolak 403 Forbidden)
    Route::middleware('role:admin')->group(function () {
        Route::resource('programs', ProgramController::class)->except(['show']);
        Route::resource('facilities', FacilityController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });
});
