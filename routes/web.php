<?php

use App\Http\Controllers\JarController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PublicJarController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| الصفحة الرئيسية
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('jars.index')
        : view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Auth Routes (Register / Login / Logout)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Routes خاصة بالمستخدم المسجل (محمية بـ auth middleware)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/jars', [JarController::class, 'index'])->name('jars.index');
    Route::get('/jars/create', [JarController::class, 'create'])->name('jars.create');
    Route::post('/jars', [JarController::class, 'store'])->name('jars.store');
    Route::get('/jars/{jar}', [JarController::class, 'show'])->name('jars.show');
    Route::delete('/jars/{jar}', [JarController::class, 'destroy'])->name('jars.destroy');

    Route::post('/jars/{jar}/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::delete('/jars/{jar}/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
});

/*
|--------------------------------------------------------------------------
| Routes عامة لمشاركة البرطمان (بدون تسجيل دخول)
|--------------------------------------------------------------------------
*/
Route::get('/jar/{jar:share_token}', [PublicJarController::class, 'show'])->name('jar.public');
Route::post('/jar/{jar:share_token}/draw', [PublicJarController::class, 'draw'])->name('jar.draw');
