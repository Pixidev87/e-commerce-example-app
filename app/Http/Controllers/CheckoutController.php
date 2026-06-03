<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;

class CheckoutController extends Controller
{
    public function index()
    {
        $products = [];

        if (isset(session()->get('order')['products'])) {
            $products = session()->get('order')['products'];
        } else {
            $cart = Cart::where('session_token', session()->token())->first();

            if (! $cart) {
                return redirect()->route('cart.index')->with('error', 'Kosara üres!');
            }

            if ($cart->cartProducts->count() == 0) {
                return redirect()->route('cart.index')->with('error', 'Kosara üres!');
            }

            $cartProducts = $cart->cartProducts;

            $products = $cartProducts->map(function ($product) {
                return [
                    'id' => $product->product->id,
                    'name' => $product->product->name,
                    'price' => $product->product->price,
                    'quantity' => $product->quantity,
                    'image' => $product->product->getImagePath(),
                ];
            });

            $order = [
                'session_token' => session()->token(),
                'products' => $products,
                'billing' => null,
                'shipping' => null,
                'shipment_method' => null,
                'payment_method' => null,
            ];

            session()->put('order', $order);

            $cart->cartProducts()->delete();
            $cart->delete();
        }

        return view('guest.checkout.index', [
            'test' => $this->testData(),
            'products' => $products,
            'order' => session()->get('order'),
        ]);
    }

    public function billingStore()
    {
        $validator = Validator::make(request()->all(), [
            'payment_name' => ['required', 'string', 'max:255'],
            'payment_address' => ['required', 'string'],
            'payment_phone' => ['required', 'string', 'max:255'],
            'payment_email' => ['required', 'email', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // Old vesion
        // $order = session()->get('order');
        // $order['billing'] = request()->only('payment_name', 'payment_address', 'payment_phone', 'payment_email');
        // session()->put('order', $order);

        // New version
        $this->updateSession('billing', request()->only(
            'payment_name',
            'payment_address',
            'payment_phone',
            'payment_email'
        ));

        return response()->json([
            'status' => 'success',
            'session' => session()->get('order'),
        ]);
    }

    public function shippingStore()
    {
        $validator = Validator::make(request()->all(), [
            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_address' => ['required', 'string'],
            'shipping_phone' => ['required', 'string', 'max:255'],
            'shipping_email' => ['required', 'email', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $this->updateSession('shipping', request()->only(
            'shipping_name',
            'shipping_address',
            'shipping_phone',
            'shipping_email'
        ));

        return response()->json([
            'status' => 'success',
            'session' => session()->get('order'),
        ]);
    }

    public function shipmentMethodStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'shipment_method' => ['required', 'string', 'max:255', 'in:delivery,pickup'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $this->updateSession('shipment_method', $request->only(['shipment_method']));

        return response()->json([
            'status' => 'success',
            'session' => session()->get('order'),
        ]);
    }

    public function paymentMethodStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payment_method' => ['required', 'string', 'max:255', 'in:transfer,cash'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $this->updateSession('payment_method', $request->only(['payment_method']));

        return response()->json([
            'status' => 'success',
            'session' => session()->get('order'),
        ]);
    }

    public function summary()
    {
        $order = session()->get('order');

        if (
            empty($order['billing']) ||
            empty($order['shipping']) ||
            empty($order['shipment_method']) ||
            empty($order['payment_method']) ||
            empty($order['products'])
        ) {
            return response()->json([
                'status' => 'error',
                'message' => 'Missing data',
            ], 422);
        }

        return response()->json([
            'order' => $order,
        ]);
    }

    public function store()
    {
        $order = session()->get('order');

        if (
            empty($order['billing']) ||
            empty($order['shipping']) ||
            empty($order['shipment_method']) ||
            empty($order['payment_method']) ||
            empty($order['products'])
        ) {
            return response()->json([
                'status' => 'error',
                'message' => 'Hiányzó adatok!',
            ], 422);
        }

        $newOrder = Order::create([
            'user_id' => auth()->check() ? auth()->id() : null,
            'status' => 'pending',
            'shipment_method' => $order['shipment_method']['shipment_method'],
            'payment_method' => $order['payment_method']['payment_method'],
            'billing_name' => $order['billing']['payment_name'],
            'billing_address' => $order['billing']['payment_address'],
            'billing_phone' => $order['billing']['payment_phone'],
            'billing_email' => $order['billing']['payment_email'],
            'shipping_name' => $order['shipping']['shipping_name'],
            'shipping_address' => $order['shipping']['shipping_address'],
            'shipping_phone' => $order['shipping']['shipping_phone'],
            'shipping_email' => $order['shipping']['shipping_email'],
        ]);

        $products = $order['products'];

        // Clear the session order data
        session()->forget('order');

        // Send email to customer (optional)
        //$this->sendEmailToCustomer($newOrder, $products);

        //$this->sendNotificationToAdmins($newOrder, $products);

        return response()->json([
            'status' => 'success',
            'message' => 'Rendelés sikeresen létrehozva!',
            'redirect' => route('checkout.finish', ['order_id' => $newOrder->id]),
        ]);
    }

    public function finish(int $id)
    {
        $order = Order::where('id', $id)->firstOrFail();

        return view('guest.checkout.finish', [
            'order' => $order,
        ]);
    }

    private function testData()
    {
        $payment_methods = [
            'transfer',
            'cash',
        ];

        $shipment_methods = [
            'delivery',
            'pickup',
        ];

        return [
            'payment_method' => Arr::random($payment_methods),
            'shipment_method' => Arr::random($shipment_methods),
            'payment_name' => 'Teszt Elek',
            'payment_address' => '1111 Budapest, Teszt utca 1.',
            'payment_phone' => '0612345678',
            'payment_email' => 'teszt@email.hu',
            'shipping_name' => 'Teszt Elek',
            'shipping_address' => '1111 Budapest, Teszt utca 1.',
            'shipping_phone' => '0612345678',
            'shipping_email' => 'teszt@email.hu',
        ];
    }

    private function updateSession($key, $value)
    {
        $order = session()->get('order');
        $order[$key] = $value;
        session()->put('order', $order);
    }
}
