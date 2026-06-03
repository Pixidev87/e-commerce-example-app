<?php

namespace App\View\Components;

use App\Models\ProductCategory;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ProductCategoryList extends Component
{
    public $categories;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->categories = ProductCategory::whereHas('products', function ($query) {
            $query->where('stock', '>', 0);
        })->get();

        $all = [
            'id' => 0,
            'name' => 'Összes termék',
            'slug' => 'osszes-termek',
        ];

        $this->categories->prepend((object) $all);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.product-category-list');
    }
}
