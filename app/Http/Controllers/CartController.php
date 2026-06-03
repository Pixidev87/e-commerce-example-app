<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartProduct;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    public function index()
    {
        $cartProducts = CartProduct::with('product')->wherehas('cart', function ($query) {
            $query->where('session_token', request()->session()->token());
        })->get();

        $cartProducts->transform(function ($cartProduct) {
            // $cartProduct->unit_price = $cartProduct->product->unitPrice();
            $cartProduct->total_price = $cartProduct->totalPrice();

            return $cartProduct;
        });

        return view('guest.carts.index', [
            'cartProducts' => $cartProducts,
            'similarProducts' => [],
        ]);
    }

    public function cartCount(): JsonResponse
    {
        $count = CartProduct::whereHas('cart', function ($query) {
            $query->where('session_token', request()->session()->token());
        })->count();

        return response()->json([
            'count' => $count,
        ]);
    }

    public function cartAdd(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ], [
            'product_id.required' => 'A termék azonosítója kötelező!',
            'product_id.integer' => 'A termék azonosítója csak szám lehet!',
            'product_id.exists' => 'A termék nem létezik!',
            'quantity.required' => 'A mennyiség kötelező!',
            'quantity.integer' => 'A mennyiség csak szám lehet!',
            'quantity.min' => 'A mennyiség legalább 1 kell legyen!',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $cart = Cart::firstOrCreate([
            'session_token' => $request->session()->token(),
        ]);

        $currentProductPrice = Product::where('id', $request->product_id)->first()->price;

        $cartProduct = CartProduct::where([
            'cart_id' => $cart->id,
            'product_id' => $request->product_id,
            'price' => $currentProductPrice,
        ])->first();

        if ($cartProduct) {
            $cartProduct->quantity += $request->quantity;
            $cartProduct->save();

            return response()->json([
                'status' => 'success',
                'message' => 'A termék mennyisége sikeresen módosítva lett a kosárban!',
            ]);
        }

        $cartProduct = CartProduct::create([
            'cart_id' => $cart->id,
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'price' => $currentProductPrice,
        ]);

        if (! $cartProduct) {
            return response()->json([
                'status' => 'error',
                'message' => 'A termék nem adható a kosárhoz!',
            ], 422);
        }

        $product = Product::where('id', $request->product_id)->first();
        $product->stock -= $request->quantity;
        $product->save();

        return response()->json([
            'status' => 'success',
            'message' => 'A termék sikeresen hozzáadva a kosárhoz!',
        ], 201);
    }

    public function changeQuantity(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cart_product_id' => ['required', 'integer', 'exists:cart_products,id'],
            'change' => ['required', 'string', 'in:increase,decrease,change'],
            'quantity' => ['required', 'integer'],
        ], [
            'cart_product_id.required' => 'A termék azonosítója kötelező!',
            'cart_product_id.integer' => 'A termék azonosítója csak szám lehet!',
            'cart_product_id.exists' => 'A termék nem létezik!',
            'change.required' => 'A művelet kötelező!',
            'change.string' => 'A művelet csak szöveg lehet!',
            'change.in' => 'A művelet csak növelés vagy csökkentés lehet!',
            'quantity.required' => 'A mennyiség kötelező!',
            'quantity.integer' => 'A mennyiség csak szám lehet!',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $cartProduct = CartProduct::with('product')->whereHas('cart', function ($query) {
            $query->where('session_token', request()->session()->token());
        })->where('id', $request->cart_product_id)->first();

        if (! $cartProduct) {
            return response()->json([
                'status' => 'error',
                'message' => 'A termék nem található a kosárban!',
            ], 422);
        }

        $oldQuantity = $cartProduct->quantity;

        switch ($request->change) {
            case 'increase':
                $newQuantity = $cartProduct->quantity + $request->quantity;
                break;
            case 'decrease':
                $newQuantity = $cartProduct->quantity - $request->quantity;
                break;
            case 'change':
                $newQuantity = $request->quantity;
                break;
        }

        if ($newQuantity < 1) {
            return response()->json([
                'status' => 'error',
                'message' => 'A termék mennyisége nem lehet kisebb, mint 1!',
            ], 422);
        }

        if (($newQuantity - $oldQuantity) > $cartProduct->product->stock) {
            return response()->json([
                'status' => 'error',
                'message' => 'Maximum lefoglalható termék mennyisége: '.$cartProduct->product->stock.' db',
            ], 422);
        }

        $cartProduct->quantity = $newQuantity;
        $cartProduct->save();

        $product = Product::where('id', $cartProduct->product_id)->first();

        if ($oldQuantity > $newQuantity) {
            $product->stock = $product->stock + ($oldQuantity - $newQuantity);
        } else {
            $product->stock = $product->stock - ($newQuantity - $oldQuantity);
        }

        $product->save();

        return response()->json([
            'status' => 'success',
            'message' => 'A termék mennyisége sikeresen módosítva lett a kosárban!',
            'new_quantity' => $newQuantity,
        ]);
    }

    public function remove(int $id)
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|integer|exists:cart_products,id', // bail - ha hibás a következőre nem megy tovább
        ], [
            'id.required' => 'A termék azonosítója kötelező!',
            'id.integer' => 'A termék azonosítója csak szám lehet!',
            'id.exists' => 'A termék nem létezik!',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $cartProduct = CartProduct::with('product')->whereHas('cart', function ($query) {
            $query->where('session_token', request()->session()->token());
        })->where('id', $id)->first();

        if (! $cartProduct) {
            return response()->json([
                'status' => 'error',
                'message' => 'A termék nem található a kosárban!',
            ], 422);
        }

        $product = Product::where('id', $cartProduct->product_id)->first();
        $product->stock += $cartProduct->quantity;
        $product->save();

        $cartProduct->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'A termék sikeresen eltávolítva a kosárból!',
        ]);
    }
}
