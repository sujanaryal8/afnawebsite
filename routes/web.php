<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CmsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/profiles', [HomeController::class, 'profiles'])->name('profiles.index');
Route::get('/news', [HomeController::class, 'news'])->name('news.index');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery.index');
Route::get('/api/site-content', [HomeController::class, 'content'])->name('api.site-content');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [CmsController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/content', [CmsController::class, 'updateContent'])->name('content.update');
    Route::post('/upload', [CmsController::class, 'uploadImage'])->name('upload');
    Route::get('/messages', [CmsController::class, 'messages'])->name('messages');
    Route::post('/messages/{message}/read', [CmsController::class, 'markMessageRead'])->name('messages.read');
    Route::delete('/messages/{message}', [CmsController::class, 'deleteMessage'])->name('messages.delete');
    Route::post('/email', [CmsController::class, 'updateLoginEmail'])->name('email.update');
    Route::post('/password', [CmsController::class, 'updatePassword'])->name('password.update');
    Route::get('/backup', [CmsController::class, 'downloadBackup'])->name('backup');
    Route::post('/restore', [CmsController::class, 'restoreBackup'])->name('restore');
});
