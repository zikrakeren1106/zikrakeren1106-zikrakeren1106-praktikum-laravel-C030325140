<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\SambutanController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VisionMissionController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Public\FacilityController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Public\ProfileController;
use App\Http\Controllers\Public\StudyProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/profil', ProfileController::class)->name('profile');
Route::get('/program-studi', StudyProgramController::class)->name('study-programs.index');
Route::get('/fasilitas', FacilityController::class)->name('facilities.index');
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::middleware('role:admin,editor')->group(function () {
        Route::resource('berita', AdminNewsController::class)
            ->except(['show'])
            ->parameters(['berita' => 'post'])
            ->names('berita');

        Route::resource('pengumuman', AnnouncementController::class)
            ->except(['show'])
            ->parameters(['pengumuman' => 'post'])
            ->names('pengumuman');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('hero-slides', HeroSlideController::class)
            ->except(['show'])
            ->parameters(['hero-slides' => 'heroSlide'])
            ->names('hero-slides');

        Route::get('/sambutan', [SambutanController::class, 'edit'])->name('sambutan.edit');
        Route::put('/sambutan', [SambutanController::class, 'update'])->name('sambutan.update');

        Route::get('/visi-misi', [VisionMissionController::class, 'edit'])->name('vision-mission.edit');
        Route::put('/visi-misi', [VisionMissionController::class, 'update'])->name('vision-mission.update');

        Route::resource('program-studi', AdminStudyProgramController::class)
            ->except(['show'])
            ->parameters(['program-studi' => 'studyProgram'])
            ->names('study-programs');

        Route::resource('fasilitas', AdminFacilityController::class)
            ->except(['show'])
            ->parameters(['fasilitas' => 'facility'])
            ->names('facilities');

        Route::resource('testimoni', TestimonialController::class)
            ->except(['show'])
            ->parameters(['testimoni' => 'testimonial'])
            ->names('testimonials');

        Route::resource('tautan', SiteLinkController::class)
            ->except(['show'])
            ->parameters(['tautan' => 'siteLink'])
            ->names('site-links');

        Route::resource('pengguna', UserController::class)
            ->except(['show'])
            ->parameters(['pengguna' => 'user'])
            ->names('users');
    });
});
