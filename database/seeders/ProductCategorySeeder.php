<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductCategorySeeder extends Seeder
{
    protected $categories = [
        'Utcai cipők',
        'Alkalmi cipők',
        'Sportcipők',
        'Bakancsok és csizmák',
        'Papucsok és szandálok',
        'Munkavédelmi cipők',
        'Női cipők',
        'Férfi cipők',
        'Magassarkúk',
        'Csizmák és bokacsizmák',
        'Szandálok és papucsok',
        'Gyerek cipők',
        'Első lépés cipők',
        'Szandálok',
        'Gumicsizmák',
    ];

    public function run(): void
    {
        foreach ($this->categories as $category) {
            ProductCategory::create([
                'name' => $category,
                'slug' => Str::slug($category),
            ]);
        }
    }
}
