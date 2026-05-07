<?php

namespace App\Http\Controllers\Ecommerce;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariation;
use Illuminate\Http\Request;
use Cart;

class EcommerceController extends Controller
{
    public function productListing()
    {
        $products = Product::with(['categories'])
            ->where('is_active', true)
            ->latest()
            ->paginate(12);
        return view('ecommerce.product-listing', compact('products'));
    }

    public function productDetails(string $slug)
    {
        $product = Product::with([
            'categories',
            'media',
            'variations' => function ($query) {
                $query->where('is_active', true);
            },
            'variations.variationOptions.attribute'
        ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('ecommerce.product-detail', compact('product'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|numeric|min:1',
        ]);

        $cartUserId = auth()->check() ? auth()->id() : session()->getId();

        try {
            if ($request->filled('product_variation_id')) {
                $variation = ProductVariation::with('product')->findOrFail($request->product_variation_id);

                $uniqueId = 'var_' . $variation->id;
                $name = $variation->product->name;
                $price = $variation->sale_price ?? $variation->price;

                $imageUrl = $variation->getFirstMediaUrl('products') ?: $variation->product->getFirstMediaUrl('products');

                $attributes = [
                    'variation_id' => $variation->id,
                    'sku' => $variation->sku,
                    'image' => $imageUrl,
                    'details' => $variation->variation_name,
                ];
            } else {
                $product = Product::findOrFail($request->product_id);

                $uniqueId = 'prod_' . $product->id;
                $name = $product->name;
                $price = $product->sale_price ?? $product->base_price;

                $attributes = [
                    'sku' => $product->sku,
                    'image' => $product->getFirstMediaUrl('products'),
                    'details' => null
                ];
            }

            Cart::session($cartUserId)->add([
                'id' => $uniqueId,
                'name' => $name,
                'price' => (float) $price,
                'quantity' => (int) $request->qty,
                'attributes' => $attributes,
            ]);

            return redirect()->back()->with('success', 'Item added!');
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }

    public function viewCart()
    {
        $cartUserId = auth()->check() ? auth()->id() : session()->getId();
        $cartItems = Cart::session($cartUserId)->getContent();
        $cartTotal = Cart::session($cartUserId)->getTotal();

        return view('ecommerce.cart-view', compact('cartItems', 'cartTotal'));
    }

    public function update(Request $request)
    {
        $cartUserId = auth()->check() ? auth()->id() : session()->getId();

        Cart::session($cartUserId)->update($request->id, [
            'quantity' => [
                'relative' => false,
                'value' => $request->quantity
            ],
        ]);

        return response()->json(['success' => true]);
    }

    public function remove($id)
    {
        $cartUserId = auth()->check() ? auth()->id() : session()->getId();
        Cart::session($cartUserId)->remove($id);

        return redirect()->back()->with('success', 'Item removed from cart.');
    }
}
