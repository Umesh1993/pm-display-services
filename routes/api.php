<?php

use App\Http\Controllers\Api;
use Illuminate\Support\Facades\Route;

Route::post('auth/login', [Api\AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('auth/logout', [Api\AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::prefix('public')->middleware('throttle:60,1')->controller(Api\PublicController::class)->group(function () {
    Route::get('home', 'home');
    Route::get('about', 'about');
    Route::get('categories', 'categories');
    Route::get('services', 'services');
    Route::get('projects', 'projects');
    Route::get('projects/{slug}', 'project');
    Route::get('gallery', 'gallery');
    Route::get('videos', 'videos');
    Route::get('testimonials', 'testimonials');
    Route::get('contact', 'contact');
    Route::post('enquiries', 'enquire')->middleware('throttle:5,1');
});

Route::prefix('admin')->middleware(['auth:sanctum', 'permission'])->controller(Api\AdminController::class)->group(function () {
    Route::get('dashboard', 'dashboard');
    Route::get('enquiries', 'enquiries')->middleware('permission:enquiries');
    Route::get('{resource}', 'index');
    Route::post('{resource}', 'store');
    Route::get('{resource}/{id}', 'show')->whereNumber('id');
    Route::post('{resource}/{id}', 'update')->whereNumber('id'); // POST so files can be sent
    Route::delete('{resource}/{id}', 'destroy')->whereNumber('id');
});
