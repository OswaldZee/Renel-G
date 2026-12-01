<?php

use Illuminate\Support\Facades\Route;
use App\Models\Post;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\PublicSiteController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\DonationController;

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/about', [PublicSiteController::class, 'about'])->name('about');
Route::get('/about-us', fn () => redirect()->route('about'));
Route::get('/our-team', [PublicSiteController::class, 'team'])->name('team');
Route::get('/focus-areas', [PublicSiteController::class, 'focusAreas'])->name('focus-areas.index');
Route::get('/focus-areas/{focusArea:slug}', [PublicSiteController::class, 'focusArea'])->name('focus-areas.show');
Route::get('/priority-areas', fn () => redirect()->route('focus-areas.index'));
Route::get('/our-work/health', fn () => app(PublicSiteController::class)->workArchive('health'))->name('work.health');
Route::get('/our-work/education', fn () => app(PublicSiteController::class)->workArchive('education'))->name('work.education');
Route::get('/our-work/gender-mainstreaming-and-social-inclusion', fn () => app(PublicSiteController::class)->workArchive('gender-mainstreaming-and-social-inclusion'))->name('work.gender');
Route::get('/our-work/environment', fn () => app(PublicSiteController::class)->workArchive('environment'))->name('work.environment');
Route::get('/our-work/climate-change-environmental-protection-and-disaster-management', fn () => redirect()->route('work.environment'));
Route::get('/our-work', [PublicSiteController::class, 'work'])->name('work.index');
Route::get('/annual-reports', [PublicSiteController::class, 'annualReports'])->name('annual-reports');
Route::get('/newsletters', [PublicSiteController::class, 'newsletters'])->name('newsletters');
Route::get('/events', [PublicSiteController::class, 'events'])->name('events');
Route::get('/events-page', fn () => redirect()->route('events'));
Route::get('/gallery', [PublicSiteController::class, 'gallery'])->name('gallery');
Route::get('/donations', [PublicSiteController::class, 'donations'])->name('donations.page');
Route::get('/donations-grid', fn () => redirect()->route('donations.page'));
Route::get('/projects', [PublicSiteController::class, 'projects'])->name('projects.index');
Route::get('/projects/{project:slug}', [PublicSiteController::class, 'project'])->name('projects.show');
Route::get('/impact', [PublicSiteController::class, 'impact'])->name('impact');
Route::get('/stories', fn () => redirect()->route('news.index', request()->query(), 301))->name('stories.index');
Route::get('/stories/{post:slug}', fn (Post $post) => redirect()->route('news.show', $post, 301))->name('stories.show');
Route::get('/news', [PublicSiteController::class, 'stories'])->name('news.index');
Route::get('/news/{post:slug}', [PublicSiteController::class, 'story'])->name('news.show');
Route::get('/get-involved', [PublicSiteController::class, 'involved'])->name('involved');
Route::get('/contact', [PublicSiteController::class, 'contact'])->name('contact');
Route::get('/donate', [PublicSiteController::class, 'donate'])->name('donate');
Route::get('/sitemap.xml', [PublicSiteController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PublicSiteController::class, 'robots'])->name('robots');
Route::get('/page/{page:slug}', [PublicSiteController::class, 'page'])->name('pages.show');

Route::post('/contact', [SubmissionController::class, 'contact'])->middleware('throttle:5,1')->name('contact.submit');
Route::post('/volunteer', [SubmissionController::class, 'volunteer'])->middleware('throttle:5,1')->name('volunteer.submit');
Route::post('/partnership', [SubmissionController::class, 'partnership'])->middleware('throttle:5,1')->name('partnership.submit');
Route::post('/newsletter', [SubmissionController::class, 'newsletter'])->middleware('throttle:5,1')->name('newsletter.subscribe');
Route::get('/newsletter/unsubscribe/{token}', [SubmissionController::class, 'unsubscribe'])->name('newsletter.unsubscribe');

Route::post('/donate', [DonationController::class, 'store'])->middleware('throttle:5,1')->name('donations.store');
Route::get('/donations/callback', [DonationController::class, 'callback'])->name('donations.callback');
Route::get('/donations/{reference}/status', [DonationController::class, 'status'])->name('donations.status');
Route::post('/payments/{gateway}/webhook', [DonationController::class, 'webhook'])->middleware('throttle:60,1')->name('payments.webhook');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'create'])->name('login');
    Route::post('/admin/login', [LoginController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
    Route::get('/admin/password/reset', [PasswordController::class, 'requestForm'])->name('password.request');
    Route::post('/admin/password/email', [PasswordController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/admin/password/reset/{token}', [PasswordController::class, 'resetForm'])->name('password.reset');
    Route::post('/admin/password/reset', [PasswordController::class, 'reset'])->name('password.update');
});
Route::post('/admin/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:access-admin'])->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('projects', \App\Http\Controllers\Admin\ProjectController::class)->except('show')->middleware('can:projects.manage');
    Route::resource('stories', \App\Http\Controllers\Admin\StoryController::class)->except('show')->middleware('can:content.manage');
    Route::resource('impact-statistics', \App\Http\Controllers\Admin\ImpactStatisticController::class)->except('show')->middleware('can:impact.manage');
    Route::middleware('can:enquiries.manage')->group(function () {
        Route::get('/enquiries', [\App\Http\Controllers\Admin\EnquiryController::class, 'index'])->name('enquiries.index');
        Route::patch('/enquiries/{type}/{id}', [\App\Http\Controllers\Admin\EnquiryController::class, 'update'])->name('enquiries.update');
    });
    Route::middleware('can:enquiries.manage')->get('/newsletter/export.csv', [\App\Http\Controllers\Admin\EnquiryController::class, 'exportSubscribers'])->name('newsletter.export');
    Route::middleware('can:donations.manage')->group(function () {
        Route::get('/donations', [\App\Http\Controllers\Admin\DonationController::class, 'index'])->name('donations.index');
        Route::get('/donations/export.csv', [\App\Http\Controllers\Admin\DonationController::class, 'export'])->name('donations.export');
    });
    Route::middleware('can:settings.manage')->group(function () {
        Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
        Route::get('/menus', [\App\Http\Controllers\Admin\MenuController::class, 'edit'])->name('menus.edit');
        Route::put('/menus', [\App\Http\Controllers\Admin\MenuController::class, 'update'])->name('menus.update');
    });
    Route::middleware('can:content.manage')->group(function () {
        Route::get('/content/{type}', [\App\Http\Controllers\Admin\ContentLibraryController::class, 'index'])->name('content.index');
        Route::get('/content/{type}/create', [\App\Http\Controllers\Admin\ContentLibraryController::class, 'create'])->name('content.create');
        Route::post('/content/{type}', [\App\Http\Controllers\Admin\ContentLibraryController::class, 'store'])->name('content.store');
        Route::get('/content/{type}/{id}/edit', [\App\Http\Controllers\Admin\ContentLibraryController::class, 'edit'])->name('content.edit');
        Route::put('/content/{type}/{id}', [\App\Http\Controllers\Admin\ContentLibraryController::class, 'update'])->name('content.update');
        Route::delete('/content/{type}/{id}', [\App\Http\Controllers\Admin\ContentLibraryController::class, 'destroy'])->name('content.destroy');
    });
    Route::middleware('can:media.manage')->group(function () {
        Route::get('/media', [\App\Http\Controllers\Admin\MediaController::class, 'index'])->name('media.index');
        Route::post('/media', [\App\Http\Controllers\Admin\MediaController::class, 'store'])->name('media.store');
        Route::delete('/media/{media}', [\App\Http\Controllers\Admin\MediaController::class, 'destroy'])->name('media.destroy');
    });
    Route::middleware('can:users.manage')->group(function () {
        Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::post('/users', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
        Route::patch('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
    });
});
