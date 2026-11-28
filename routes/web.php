<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

// Головна сторінка
Route::get('/', function () {
    return redirect()->route('product.index');
});

// ЗАХИЩЕНІ МАРШРУТИ (лише автентифіковані користувачі)
Route::middleware('auth')->group(function () {

    // --- Особистий кабінет ---
    Route::view('/cabinet', 'cabinet')->name('cabinet');

    // --- Товари: потрібен дозвіл "manage products" ---
    Route::middleware('permission:manage products')->group(function () {
        // admin має бути ДО маршрутів з {product}
        Route::get('/product/admin', [ProductController::class, 'admin'])->name('product.admin');
        Route::resource('product', ProductController::class)->except(['index', 'show']);
    });

    // --- Блог: потрібен дозвіл "manage blog" ---
    Route::middleware('permission:manage blog')->group(function () {
        Route::get('/blog/admin', [BlogController::class, 'admin'])->name('blog.admin');
        Route::resource('blog', BlogController::class)->except(['index', 'show']);
    });

    // --- Користувачі: лише роль admin ---
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    // --- Профіль (Breeze): доступний будь-якому автентифікованому ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Публічні маршрути магазину
Route::get('/product', [ProductController::class, 'index'])->name('product.index');
Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');

// Публічні маршрути блогу
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blog}', [BlogController::class, 'show'])->name('blog.show');

// Статистика
Route::get('/statistics', [StatsController::class, 'index'])->name('statistics.index');

// Контакти
Route::view('/contacts', 'contacts')->name('contacts');

// Dashboard (Breeze)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';
