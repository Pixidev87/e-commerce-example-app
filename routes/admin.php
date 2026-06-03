<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Middleware\RoleCheck;



Route::group(['prefix' => 'admin', 'middleware' => ['auth', RoleCheck::class]], function () {

    Route::group(['prefix' => 'orders'], function () {
        
        Route::get('/', [OrderController::class,'index'])->name('admin.orders.index');
        Route::get('/datatable', [OrderController::class,'datatable'])->name('admin.orders.datatable');
        Route::get('/show', function () {})->name('admin.orders.show');

    });

    Route::get('/users', [UserController::class,'index'])->name('admin.users.index');
    Route::get('/products', [ProductController::class,'index'])->name('admin.products.index');

});

