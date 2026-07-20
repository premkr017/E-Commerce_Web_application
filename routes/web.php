<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RazorpayController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/add-test-product', function(){
    $cart = [
        1 => [
            "name" => "Test T-Shirt",
            "qty" => 1,
            "price" => 999,
            "offer_price" => 499,
            "image" => "https://via.placeholder.com/100"
        ]
    ];
    session()->put('cart', $cart);
    return redirect('/cart')->with('success', 'Test Product Added to Cart');
});
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');

    Route::resource('addresses', AddressController::class);
    Route::get('/address/set-default/{id}', [AddressController::class, 'setDefault'])->name('address.default');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/returns', [OrderController::class, 'returns'])->name('returns.index');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.place');
    Route::post('/apply-coupon', [CheckoutController::class, 'applyCoupon'])->name('coupon.apply');
    Route::get('/order-success/{order_id}', [CheckoutController::class, 'success'])->name('orders.success');

    Route::post('/api/create-order', [RazorpayController::class, 'createOrder'])->name('api.create.order');
    Route::post('/api/verify-payment', [RazorpayController::class, 'verifyPayment'])->name('api.verify.payment');
    // Default address set karne ke liye route
Route::post('/addresses/{id}/default', [\App\Http\Controllers\AddressController::class, 'setDefault'])->name('addresses.default');
});

require __DIR__.'/auth.php';
