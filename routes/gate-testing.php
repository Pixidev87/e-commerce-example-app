<?php 

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Gate;
use App\Models\Product;

// Router based use
// http://127.0.0.1:8000/update-product/1
Route::get('/update-product/{product_id}', function (int $product_id) {
    //dd(auth()->user());
    $product = Product::findOrFail($product_id);

    // 1. megoldás 
    /*if(Gate::allows('update-product', $product)) {
        // Logic to update the product
        return response()->json(['message' => 'Can update product.'], 200);
    } else {
        return response()->json(['message' => 'You do not have permission to update this product.'], 403);
    }*/

    // 2. megoldás
    /*if(Gate::denies('update-product', $product)) {
        return response()->json(['message' => 'You do not have permission to update this product.'], 403);
    }

    $product->update([
        'name' => 'Updated Product Name',
        'description' => 'Updated Product Description',
        'price' => 99.99,
    ]);

    return response()->json(['message' => 'Product updated successfully.'], 200);*/
});

// View-based use
Route::get('/update-product-b/{product_id}', function (int $product_id) {
    $product = Product::findOrFail($product_id);

    return view('gate-testing.update-product', [
        'product' => $product,
    ]);
});

// Middleware-based use
Route::get('/update-product-c/{product_id}', function (int $product_id) {
    $product = Product::findOrFail($product_id);

    if (Gate::allows('update-product', $product)) {
        return response()->json(['message' => 'Can update product.'], 200);
    } else {
        return response()->json(['message' => 'You do not have permission to update this product.'], 403);
    }
})->middleware('gate-check');

// Controller-based use
Route::get('/update-product-d/{product_id}',[ProductController::class, 'updateProduct']);

// Policy-based use
Route::get('/update-product-e/{product_id}', function (int $product_id) {
    
    $product = Product::findOrFail($product_id);

    $this->authorize('update', $product);

    //$product->update($request->all());

    return response()->json(['message' => 'Can update product.'], 200);
});