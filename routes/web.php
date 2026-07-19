<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController; // 1. YE ADD KIYA
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 2. PUBLIC ROUTES - LOGIN KE BINA BHI KHULEGA
Route::get('/', [HomeController::class, 'index'])->name('home'); // HOME PAGE
Route::get('/product/{slug}', [HomeController::class, 'product'])->name('product.show');
Route::get('/category/{slug}', [HomeController::class, 'category'])->name('category.show');
Route::get('/search', [HomeController::class, 'search'])->name('search');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. AUTH ROUTES - SIRF LOGIN USER KE LIYE
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
