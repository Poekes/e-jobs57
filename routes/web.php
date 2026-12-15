<?php

use App\Http\Controllers\Admin\ApplicantController;
use App\Http\Controllers\Admin\ApplicationTemplateController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\JobApplicationController;
use App\Http\Controllers\Admin\JobListingController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\Pelamar\ApplicationController as PelamarApplicationController;
use App\Http\Controllers\Pelamar\AuthController as PelamarAuthController;
use App\Http\Controllers\Pelamar\DashboardController as PelamarDashboardController;
use App\Http\Controllers\Pelamar\ProfileController as PelamarProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/lowongan', [PublicController::class, 'lowongan'])->name('lowongan');
Route::get('/lowongan/{slug}', [PublicController::class, 'lowonganShow'])->name('lowongan.show');
Route::get('/legalitas', [PublicController::class, 'legalitas'])->name('legalitas');
Route::get('/galeri', [PublicController::class, 'galeri'])->name('galeri');
Route::post('/analytics/visit', [AnalyticsController::class, 'record'])->name('analytics.visit');

// Pelamar Authentication
Route::middleware('guest')->prefix('pelamar')->name('pelamar.')->group(function () {
    Route::get('/masuk', [PelamarAuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [PelamarAuthController::class, 'login'])->name('login.store');
    Route::get('/daftar', [PelamarAuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [PelamarAuthController::class, 'register'])->name('register.store');
});

// Pelamar Portal & Online Job Application
Route::middleware(['auth', 'pelamar'])->group(function () {
    Route::get('/lowongan/{slug}/lamar', [PelamarApplicationController::class, 'create'])->name('pelamar.apply.create');
    Route::post('/lowongan/{slug}/lamar', [PelamarApplicationController::class, 'store'])->name('pelamar.apply.store');

    Route::prefix('pelamar')->name('pelamar.')->group(function () {
        Route::get('/dashboard', [PelamarDashboardController::class, 'index'])->name('dashboard');
        Route::get('/lamaran/{application}', [PelamarDashboardController::class, 'showApplication'])->name('applications.show');
        Route::get('/lamaran/{application}/file/{answer}', [PelamarDashboardController::class, 'downloadFile'])->name('applications.file');

        Route::get('/profil', [PelamarProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [PelamarProfileController::class, 'update'])->name('profile.update');
        Route::put('/profil/password', [PelamarProfileController::class, 'updatePassword'])->name('profile.password');
        Route::get('/profil/cv', [PelamarProfileController::class, 'downloadCv'])->name('profile.cv');
    });
});

// Admin Panel
Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('jobs/{job}/stats', [JobListingController::class, 'stats'])->name('jobs.stats');
        Route::resource('jobs', JobListingController::class)->except(['show']);
        Route::resource('partners', PartnerController::class)->except(['show']);
        Route::resource('galleries', GalleryController::class)->except(['show']);

        Route::get('applications/export', [JobApplicationController::class, 'export'])->name('applications.export');
        Route::get('applications', [JobApplicationController::class, 'index'])->name('applications.index');
        Route::get('applications/{application}', [JobApplicationController::class, 'show'])->name('applications.show');
        Route::patch('applications/{application}/status', [JobApplicationController::class, 'updateStatus'])->name('applications.status');
        Route::get('applications/{application}/file/{answer}', [JobApplicationController::class, 'downloadFile'])->name('applications.file');
        Route::delete('applications/{application}', [JobApplicationController::class, 'destroy'])->name('applications.destroy');

        Route::get('applicants', [ApplicantController::class, 'index'])->name('applicants.index');
        Route::get('applicants/{applicant}', [ApplicantController::class, 'show'])->name('applicants.show');
        Route::get('applicants/{applicant}/cv', [ApplicantController::class, 'downloadCv'])->name('applicants.cv');

        Route::get('application-template', [ApplicationTemplateController::class, 'edit'])->name('application-template.edit');
        Route::put('application-template', [ApplicationTemplateController::class, 'update'])->name('application-template.update');

        Route::get('settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SiteSettingController::class, 'update'])->name('settings.update');
    });
});

require __DIR__.'/settings.php';
