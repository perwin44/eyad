<?php

use App\Http\Controllers\Frontend\CartItemController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\CouponController;
use App\Http\Controllers\Frontend\DashboardController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\ProfileController;
use App\Http\Controllers\Frontend\ReviewController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\ProductController;
// use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [HomeController::class, 'index'])->name('home');

/** Product routes */
Route::get('shop', [ProductController::class, 'index'])->name('products.indexfront');
Route::get('product-detail/{slug}', [ProductController::class, 'showProduct'])->name('product-detail');


/** Cart Routes */
    Route::get('cart', [CartItemController::class, 'index'])->name('cart.index');
    Route::post('add-cart/{id}', [CartItemController::class, 'store'])->name('cart.store');
    Route::delete('add-cart/{id}', [CartItemController::class, 'destroy'])->name('cart.destroy');

    Route::post('cart/update-quantity', [CartItemController::class, 'updateProductQty'])->name('cart.update-quantity');

    /** checkout routes */
    Route::get('checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('checkout/form-submit', [CheckOutController::class, 'checkOutFormSubmit'])->name('checkout.form-submit');
    
    /** coupon routes */
    Route::post('/cart/apply-coupon', [CouponController::class, 'apply'])
    ->name('cart.apply-coupon');

    Route::post('/cart/remove-coupon', [CouponController::class, 'remove'])->name('cart.remove-coupon');


    /** contact route */
    Route::get('contact', [ContactController::class, 'contact'])->name('contact');


      /** Payment Routes */
    Route::get('payment', [PaymentController::class, 'index'])->name('payment');
    Route::post('payment/form-submit', [PaymentController::class, 'checkOutFormSubmit'])->name('payment.form-submit');
    Route::get('payment-success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');

    /** add product in wishlist */
    Route::get('wishlist/add-product', [WishlistController::class, 'addToWishlist'])->name('wishlist.store');

     /** Wishlist routes */
    Route::get('wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::get('wishlist/remove-product/{id}', [WishlistController::class, 'destory'])->name('wishlist.destory');

    Route::get('wishlist/move-to-cart', [WishlistController::class, 'moveToCart'])
    ->name('wishlist.move-to-cart');

    
Route::group(['middleware' => ['auth', 'verified']], function() {

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('password', [ProfileController::class, 'updatePassword'])->name('password.update');


    /** product review routes */
    Route::post('review', [ReviewController::class, 'create'])->name('review.create');
    Route::get('reviewspage', [ReviewController::class, 'index'])->name('review.index');

    /** Order Routes */
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/transactions', [OrderController::class, 'transactions'])->name('transactions.index');
});









// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');



// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';
