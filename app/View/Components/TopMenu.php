<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TopMenu extends Component
{
    public $leftItems;

    public $rightItems;

    public function __construct()
    {
        $this->leftItems = [
            [
                'name' => __('Nyitólap'),
                'url' => route('home'),
            ],
            [
                'name' => __('Termékek'),
                'url' => route('products.index'),
            ],
        ];

        $this->rightItems = [
            [
                'name' => __('Bejelentkezés'),
                'url' => route('login'),
            ],
            [
                'name' => __('Regisztráció'),
                'url' => route('register'),
            ],
            [
                'url' => route('cart.index'),
                'icon' => 'fas fa-shopping-cart',
                // 'name' => __('Kosár'),
                'badge' => true,
            ],
        ];
    }

    public function render(): View|Closure
    {
        return view('components.top-menu');
    }
}
