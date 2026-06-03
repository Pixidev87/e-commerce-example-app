<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    private $defaultCategoryName = 'Összes termék';

    private $defaultCategorySlug = 'osszes-termek';

    public function index($slug = null)
    {
        $products = null;
        $category = null;

        if ($slug == null) {
            $products = $this->getAllProducts();
        }

        if ($products == null) {
            $category = ProductCategory::where('slug', $slug)->first();

            if (! $category) {
                session()->flash('error', 'A kategória nem található.');

                return redirect()->route('home');

                // redirect with 404 error
                // abort(404, 'A kategória nem található.');
            }

            $products = $this->getProductsByCategory($category);
        }

        return view('guest.products.index', [
            'products' => $products,
            'currentCategory' => $slug !== null ? $category->name : $this->defaultCategoryName,
        ]);
    }

    private function getAllProducts(): Collection
    {
        return Product::where('stock', '>', 0)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    private function getProductsByCategory(ProductCategory $category): Collection
    {
        return Product::where('category_id', $category->id)
            ->where('stock', '>', 0)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /*public function updateProduct(Product $product)
    {
        // Logic to update the product
        // For example, you can return a view or perform an update operation
        return response()->json(['message' => 'Product updated successfully.'], 200);
    }*/

    public function updateProduct(int $product_id)
    {
        $product = Product::findOrFail($product_id);

        if(Gate::denies('update-product', $product)) {
            return response()->json(['message' => 'You do not have permission to update this product.'], 403);
        }

        $product->update([
            'name' => 'Updated Product Name',
            'description' => 'Updated Product Description',
            'price' => 99.99,
        ]);

        return response()->json(['message' => 'Product updated successfully.'], 200);
    }
}
