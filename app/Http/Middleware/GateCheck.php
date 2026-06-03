<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Product;
use Illuminate\Support\Facades\Gate;

class GateCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $product_id = $request->route('product_id');

        $product = Product::findOrFail($product_id);

        if(Gate::denies('update-product', $product)) {
            return response()->json(['message' => 'You do not have permission to update this product.'], 403);
        }

        //$request->attributes->set('product', $product);

        return $next($request);
    }
}
