<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function(){ return view('dashboard'); })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::resource('addresses', AddressController::class);
    Route::get('/address/set-default/{id}', [AddressController::class, 'setDefault'])->name('address.default');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/returns', function(){ return view('return.index'); })->name('returns.index');
});
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.place');
    Route::post('/apply-coupon', [CheckoutController::class, 'applyCoupon'])->name('coupon.apply');
    Route::get('/order-success/{order_id}', [CheckoutController::class, 'success'])->name('orders.success');
});
});
use App\Http\Controllers\RazorpayController;

Route::middleware('auth')->group(function () {
    Route::post('/api/create-order', [RazorpayController::class, 'createOrder'])->name('api.create.order');
    Route::post('/api/verify-payment', [RazorpayController::class, 'verifyPayment'])->name('api.verify.payment');
});

require __DIR__.'/auth.php';
