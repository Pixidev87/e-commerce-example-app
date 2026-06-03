<?php 

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Gate;
use App\Models\Product;

// http://127.0.0.1:8000/api/update-product/1
Route::get('/update-product/{product_id}', function (int $product_id) {
    //dd(auth()->user());
    $product = Product::findOrFail($product_id);

    if(Gate::allows('update-product', $product)) {
        // Logic to update the product
        return response()->json(['message' => 'Can update product.'], 200);
    } else {
        return response()->json(['message' => 'You do not have permission to update this product.'], 403);
    }

})->middleware('auth:sanctum');