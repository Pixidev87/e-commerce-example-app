<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\DB;

class NPlusOneExampleController extends Controller
{
    public function badFirst()
    {
        DB::enableQueryLog();

        $products = Product::all();

        foreach ($products as $product) {
            echo $product->category->name.'<br>';
        }

        return view('nplusone.index');

        // dd(DB::getQueryLog());
    }

    public function goodFirst()
    {
        DB::enableQueryLog();

        $products = Product::with('category')->get();

        foreach ($products as $product) {
            echo $product->category->name.'<br>';
        }

        return view('nplusone.index');

        // dd(DB::getQueryLog());
    }

    public function badSecond()
    {
        DB::enableQueryLog();

        $category = ProductCategory::where('slug', 'utcai-cipok')->firstOrFail();

        $products = Product::where('category_id', $category->id)->get();

        foreach ($products as $product) {
            echo $product->category->name.'<br>';
        }

        return view('nplusone.index');

        // dd(DB::getQueryLog());
    }

    public function goodSecond()
    {
        DB::enableQueryLog();

        $category = ProductCategory::where('slug', 'utcai-cipok')->firstOrFail();

        $products = Product::where('category_id', $category->id)
            ->with('category')
            ->get();

        foreach ($products as $product) {
            echo $product->category->name.'<br>';
        }

        return view('nplusone.index');

        // dd(DB::getQueryLog());
    }
}
