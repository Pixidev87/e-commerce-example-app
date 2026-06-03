<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\NPlusOneExampleController;
use App\Http\Controllers\ProductController as GuestProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GuestProductController::class, 'index'])->name('home');
Route::get('/products/{slug?}', [GuestProductController::class, 'index'])->name('products.index');

// -------------------------------

Route::get('/test', function () {
    return view('test');
});

Route::group(['prefix' => 'cart'], function () {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::get('/count', [CartController::class, 'cartCount'])->name('cart.count');
    Route::post('/add', [CartController::class, 'cartAdd'])->name('cart.add');
    Route::patch('change-quantity', [CartController::class, 'changeQuantity'])->name('cart.change-quantity');
    Route::delete('remove/{id?}', [CartController::class, 'remove'])->name('cart.remove');
});

Route::group(['prefix' => 'checkout'], function () {
    Route::get('/', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::get('/finish/{order_id?}', [CheckoutController::class, 'finish'])->name('checkout.finish');
    Route::post('/store', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/billing-address/store', [CheckoutController::class, 'billingStore'])->name('checkout.billing.address.store');
    Route::post('/shipping-address/store', [CheckoutController::class, 'shippingStore'])->name('checkout.shipping.address.store');
    Route::post('/payment-method/store', [CheckoutController::class, 'paymentMethodStore'])->name('checkout.payment.method.store');
    Route::post('/shipment-method/store', [CheckoutController::class, 'shipmentMethodStore'])->name('checkout.shipment.method.store');
    Route::get('/summary', [CheckoutController::class, 'summary'])->name('checkout.summary');
});




// switch.lang
Route::get('/lang/{lang}', [LanguageController::class, 'handler'])->name('lang.switch');

// N+1 Example
Route::get('/n-plus-one/bad-first', [NPlusOneExampleController::class, 'badFirst']);
Route::get('/n-plus-one/good-first', [NPlusOneExampleController::class, 'goodFirst']);

Route::get('/n-plus-one/bad-second', [NPlusOneExampleController::class, 'badSecond']);
Route::get('/n-plus-one/good-second', [NPlusOneExampleController::class, 'goodSecond']);



require __DIR__.'/auth.php';
require __DIR__.'/atrisan.php';
require __DIR__.'/admin.php';
require __DIR__.'/customer.php';
require __DIR__.'/gate-testing.php';
