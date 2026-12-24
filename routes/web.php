<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Site\SiteController;
use Illuminate\Support\Facades\Route;

Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/services', 'services')->name('services');
    Route::get('/services/{slug}', 'service')->name('services.show');
    Route::get('/projects', 'projects')->name('projects');
    Route::get('/projects/{slug}', 'project')->name('projects.show');
    Route::get('/gallery', 'gallery')->name('gallery');
    Route::get('/videos', 'videos')->name('videos');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/enquiry', 'enquire')->middleware('throttle:5,1')->name('enquiry');
    Route::get('/p/{slug}', 'page')->name('page');
    Route::get('/sitemap.xml', 'sitemap');
    Route::get('/robots.txt', 'robots');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'show'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:5,1');
    });

    Route::middleware(['auth', 'permission'])->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::middleware('permission:enquiries')->controller(Admin\EnquiryController::class)->group(function () {
            Route::get('enquiries', 'index')->name('enquiries.index');
            Route::get('enquiries/{enquiry}', 'show')->name('enquiries.show');
            Route::put('enquiries/{enquiry}', 'update')->name('enquiries.update');
            Route::delete('enquiries/{enquiry}', 'destroy')->name('enquiries.destroy');
            Route::get('attachments/{attachment}', 'attachment')->name('enquiries.attachment');
        });

        Route::middleware('permission:settings')->controller(Admin\SettingsController::class)->group(function () {
            Route::get('settings', 'edit')->name('settings.edit');
            Route::put('settings', 'update')->name('settings.update');
        });

        Route::middleware('permission:projects')->controller(Admin\ProjectImageController::class)->group(function () {
            Route::post('projects/{project}/images', 'store')->name('images.store');
            Route::put('projects/{project}/images', 'update')->name('images.update');
            Route::delete('project-images/{image}', 'destroy')->name('images.destroy');
        });
        Route::post('gallery-bulk', [Admin\ProjectImageController::class, 'bulkGallery'])->middleware('permission:gallery')->name('gallery.bulk');

        Route::controller(Admin\ResourceController::class)->group(function () {
            Route::get('{resource}', 'index')->name('resource.index');
            Route::get('{resource}/create', 'create')->name('resource.create');
            Route::post('{resource}', 'store')->name('resource.store');
            Route::post('{resource}/reorder', 'reorder')->name('resource.reorder');
            Route::get('{resource}/{id}/edit', 'edit')->whereNumber('id')->name('resource.edit');
            Route::put('{resource}/{id}', 'update')->whereNumber('id')->name('resource.update');
            Route::delete('{resource}/{id}', 'destroy')->whereNumber('id')->name('resource.destroy');
        });
    });
});
