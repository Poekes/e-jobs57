<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\JobListingController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/lowongan', [PublicController::class, 'lowongan'])->name('lowongan');
Route::get('/lowongan/{slug}', [PublicController::class, 'lowonganShow'])->name('lowongan.show');
Route::get('/legalitas', [PublicController::class, 'legalitas'])->name('legalitas');
Route::get('/galeri', [PublicController::class, 'galeri'])->name('galeri');
Route::post('/analytics/visit', [AnalyticsController::class, 'record'])->name('analytics.visit');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('jobs/{job}/stats', [JobListingController::class, 'stats'])->name('jobs.stats');
        Route::resource('jobs', JobListingController::class)->except(['show']);
        Route::resource('partners', PartnerController::class)->except(['show']);
        Route::resource('galleries', GalleryController::class)->except(['show']);

        Route::get('settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SiteSettingController::class, 'update'])->name('settings.update');
    });
});

require __DIR__.'/settings.php';
