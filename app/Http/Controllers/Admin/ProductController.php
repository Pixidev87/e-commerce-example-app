<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use App\Models\Product;

class ProductController extends Controller
{
    public function __construct()
    {
        //$this->authorizeResource(Product::class, 'product');

        
    }

    public function index(): View
    {
        return view('admin.products.index');
    }

    public function edit(int $product_id): View
    {
        $product = Product::findOrFail($product_id);

        // Check if the user can edit the product
        if (!$product->isEditableBy(auth()->user())) {
            abort(403, 'You do not have permission to edit this product.');
        }

        return view('admin.products.edit', [
            'product' => $product,
        ]);
    }
}