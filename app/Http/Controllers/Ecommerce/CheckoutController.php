<?php

namespace App\Http\Controllers\Ecommerce;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Cart;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $userId = auth()->id();
        $cart = Cart::session($userId);
        $total = $cart->getTotal();

        if ($cart->isEmpty()) {
            return redirect()->route('cart.index');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $paymentIntent = PaymentIntent::create([
            'amount' => $total * 100,
            'currency' => 'usd',
            'metadata' => ['user_id' => $userId],
        ]);

        return view('ecommerce.checkout', [
            'cartItems' => $cart->getContent(),
            'total' => $total,
            'clientSecret' => $paymentIntent->client_secret,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|string',
            'phone' => 'required|string',
            'payment_intent_id' => 'required'
        ]);

        $userId = auth()->id();
        $cart = Cart::session($userId);

        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return DB::transaction(function () use ($request, $userId, $cart) {
            try {
                $order = Order::create([
                    'user_id' => $userId,
                    'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                    'total_amount' => $cart->getTotal(),
                    'status' => 'paid',
                    'payment_id' => $request->payment_intent_id,
                    'address' => $request->address,
                    'phone' => $request->phone,
                ]);

                foreach ($cart->getContent() as $item) {
                    $cleanId = (int) preg_replace('/[^0-9]/', '', $item->id);
                    $isVariation = isset($item->attributes['variation_id']);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $isVariation ? null : $cleanId,
                        'variation_id' => $isVariation ? $cleanId : null,
                        'product_name' => $item->name,
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                        'attributes' => $item->attributes,
                    ]);
                }

                $cart->clear();

                return redirect()->route('checkout.success')->with('success', 'Order placed successfully!');
            } catch (Exception $e) {
                return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
            }
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
