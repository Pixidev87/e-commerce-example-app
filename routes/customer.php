<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\OrderController;

Route::group(['prefix' => 'customer', 'middleware' => ['auth']], function () {

    Route::group(['prefix' => 'orders'], function () {
        
        Route::get('/', [OrderController::class,'index'])->name('customer.orders.index');
        Route::get('/datatable', [OrderController::class,'datatable'])->name('customer.orders.datatable');
        Route::get('/show', function () {})->name('customer.orders.show');

    });
});