<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/artisan/make-cache', function () {
    Artisan::call('optimize');

    return response()->json([
        'status' => 'success',
        'message' => 'Cache has been optimized successfully.',
        'output' => Artisan::output(),
    ]);
});

Route::get('/artisan/clear-cache', function () {
    Artisan::call('optimize:clear');

    return response()->json([
        'status' => 'success',
        'message' => 'Cache has been cleared successfully.',
        'output' => Artisan::output(),
    ]);
});
