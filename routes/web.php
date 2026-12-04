<?php

use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminFaqController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Admin\AdminPortfolioController;
use App\Http\Controllers\Admin\AdminSectionController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminTestimonialController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Storage Fallback (for hosts where storage:link symlink is unavailable)
|--------------------------------------------------------------------------
*/
Route::get('/storage/{folder}/{filename}', [FrontendController::class, 'storageFile'])
    ->where('folder', 'portfolios|branding|blogs|sections')
    ->where('filename', '[A-Za-z0-9._-]+')
    ->name('storage.file');

/*
|--------------------------------------------------------------------------
| SEO & Google Search Console Verification Routes
|--------------------------------------------------------------------------
*/
Route::get('/google1d0432d1e258d46e.html', [FrontendController::class, 'googleVerification'])
    ->name('google.verification');
Route::get('/sitemap.xml', [FrontendController::class, 'sitemap'])
    ->name('sitemap');

/*
|--------------------------------------------------------------------------
| Frontend Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/services', [FrontendController::class, 'services'])->name('services');
Route::get('/portfolios', [FrontendController::class, 'portfolios'])->name('portfolios');
Route::get('/blog', [FrontendController::class, 'blog'])->name('blog');
Route::get('/testimonials', [FrontendController::class, 'testimonials'])->name('testimonials');
Route::get('/faq', [FrontendController::class, 'faq'])->name('faq');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::post('/contact', [FrontendController::class, 'submitContact'])->name('contact.submit');

// Geo-Targeted Local SEO Landing Pages (Habra, Kolkata, Barasat, Ashoknagar, Madhyamgram, Howrah, Bagnan, Murshidabad, West Bengal, Tripura)
Route::get('/web-development-company-in-{city}', [FrontendController::class, 'locationPage'])
    ->where('city', 'habra|kolkata|barasat|ashoknagar|madhyamgram|howrah|bagnan|murshidabad|west-bengal|tripura')
    ->name('location.show');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Portfolio Management (CRUD)
    Route::resource('portfolios', AdminPortfolioController::class);

    // Section Management (Section by section editor)
    Route::resource('sections', AdminSectionController::class);

    // Services Management (CRUD)
    Route::resource('services', AdminServiceController::class);

    // Testimonials Management (CRUD)
    Route::resource('testimonials', AdminTestimonialController::class);

    // FAQs Management (CRUD)
    Route::resource('faqs', AdminFaqController::class);

    // Blogs Management (CRUD)
    Route::resource('blogs', AdminBlogController::class);

    // Messages Management
    Route::get('/messages', [AdminMessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{message}', [AdminMessageController::class, 'show'])->name('messages.show');
    Route::delete('/messages/{message}', [AdminMessageController::class, 'destroy'])->name('messages.destroy');

    // Site Settings & Admin Account Credentials
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/credentials', [AdminSettingController::class, 'updateCredentials'])->name('settings.credentials');
});
