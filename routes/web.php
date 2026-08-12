<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FaviconController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ResumeDownloadController;
use Illuminate\Support\Facades\Route;

Route::get('/favicon.svg', FaviconController::class)->name('favicon');
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/experience', [PageController::class, 'experience'])->name('experience');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio.index');
Route::get('/portfolio/{project}', [PageController::class, 'project'])->name('portfolio.show');
Route::get('/skills', [PageController::class, 'skills'])->name('skills');
Route::get('/certificates', [PageController::class, 'certificates'])->name('certificates');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', ContactController::class)->middleware('throttle:5,1')->name('contact.store');
Route::get('/resume/download', ResumeDownloadController::class)->name('resume.download');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'create'])->name('login');
    Route::post('/admin/login', [LoginController::class, 'store'])->name('login.store');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/account', [Admin\AccountController::class, 'edit'])->name('account.edit');
    Route::put('/account/password', [Admin\AccountController::class, 'updatePassword'])
        ->middleware('throttle:5,1')
        ->name('account.password.update');
    Route::get('/profile', [Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/resume', [Admin\ResumeController::class, 'edit'])->name('resume.edit');
    Route::put('/resume', [Admin\ResumeController::class, 'update'])->name('resume.update');
    Route::get('/settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    Route::put('/sort-order/{resource}', Admin\SortOrderController::class)
        ->whereIn('resource', ['experiences', 'educations', 'skills', 'certificates', 'projects', 'social-links'])
        ->name('sort-order.update');
    Route::resources([
        'experiences' => Admin\ExperienceController::class,
        'educations' => Admin\EducationController::class,
        'skills' => Admin\SkillController::class,
        'certificates' => Admin\CertificateController::class,
        'projects' => Admin\ProjectController::class,
        'social-links' => Admin\SocialLinkController::class,
    ], ['except' => ['show']]);
    Route::get('/projects/{project}/images', [Admin\ProjectImageController::class, 'index'])->name('projects.images.index');
    Route::post('/projects/{project}/images', [Admin\ProjectImageController::class, 'store'])->name('projects.images.store');
    Route::put('/projects/{project}/images/sort-order', [Admin\ProjectImageController::class, 'sortOrder'])->name('projects.images.sort-order');
    Route::put('/projects/{project}/images/{projectImage}', [Admin\ProjectImageController::class, 'update'])->name('projects.images.update');
    Route::delete('/projects/{project}/images/{projectImage}', [Admin\ProjectImageController::class, 'destroy'])->name('projects.images.destroy');
});
