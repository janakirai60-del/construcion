<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\QuoteRequestController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\QuoteController;
use App\Http\Controllers\Frontend\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services.index');
Route::get('/services/{service}', [PageController::class, 'serviceShow'])->name('services.show');
Route::get('/projects', [PageController::class, 'projects'])->name('projects.index');
Route::get('/projects/{project}', [PageController::class, 'projectShow'])->name('projects.show');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/team', [PageController::class, 'team'])->name('team');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::get('/quote', [QuoteController::class, 'create'])->name('quote');
Route::post('/quote', [QuoteController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('quote.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/search', SearchController::class)->name('search');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::middleware('role:super_admin,admin,editor')->group(function () {
            Route::resource('blog', BlogPostController::class)->except(['show'])->parameters(['blog' => 'post']);
        });

        Route::middleware('role:super_admin,admin')->group(function () {
            Route::resource('services', ServiceController::class)->except(['show']);
            Route::resource('projects', ProjectController::class)->except(['show']);
            Route::patch('/projects/{project}/publish', [ProjectController::class, 'togglePublish'])->name('projects.publish');
            Route::resource('categories', CategoryController::class)->except(['show']);
            Route::resource('gallery', GalleryController::class)->except(['show'])->parameters(['gallery' => 'gallery']);
            Route::resource('team', TeamMemberController::class)->except(['show'])->parameters(['team' => 'team']);
            Route::resource('testimonials', TestimonialController::class)->except(['show']);

            Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

            Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
            Route::get('/messages/{message}', [MessageController::class, 'show'])->name('messages.show');
            Route::patch('/messages/{message}', [MessageController::class, 'update'])->name('messages.update');
            Route::post('/messages/{message}/reply', [MessageController::class, 'reply'])->name('messages.reply');
            Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

            Route::get('/quotes', [QuoteRequestController::class, 'index'])->name('quotes.index');
            Route::get('/quotes/{quote}', [QuoteRequestController::class, 'show'])->name('quotes.show');
            Route::patch('/quotes/{quote}', [QuoteRequestController::class, 'update'])->name('quotes.update');
            Route::post('/quotes/{quote}/reply', [QuoteRequestController::class, 'reply'])->name('quotes.reply');
            Route::delete('/quotes/{quote}', [QuoteRequestController::class, 'destroy'])->name('quotes.destroy');
        });

        Route::middleware('role:super_admin')->group(function () {
            Route::resource('users', UserController::class)->except(['show']);
        });
    });
});
