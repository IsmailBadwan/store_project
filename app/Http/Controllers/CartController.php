<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = (int) $request->input('quantity', 1);

        $cart = session('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId] += $quantity;
        } else {
            $cart[$productId] = $quantity;
        }

        session(['cart' => $cart]);

        return redirect('/shop')->with('success', 'Product added to cart!');
    }

    public function index()
    {
        $cart = session('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = DB::table('products')->where('id', $productId)->first();

            if ($product) {
                $subtotal = $product->price * $quantity;
                $total += $subtotal;

                $items[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }
        }

        return view('shop.cart', compact('items', 'total'));
    }

    public function remove($id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);

        return redirect('/shop/cart')->with('success', 'Item removed from cart.');
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect('/shop/cart')->with('error', 'Your cart is empty.');
        }

        foreach ($cart as $productId => $quantity) {
            $product = DB::table('products')->where('id', $productId)->first();

            if ($product) {
                Order::create([
                    'product_id' => $productId,
                    'customer_name' => $validated['customer_name'],
                    'address' => $validated['address'],
                    'quantity' => $quantity,
                    'total_price' => $product->price * $quantity,
                ]);
            }
        }

        session()->forget('cart');

        return redirect('/shop/thank-you');
    }

    public function thankYou()
    {
        return view('shop.thank-you');
    }
}
