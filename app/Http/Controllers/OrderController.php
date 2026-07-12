<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'customer_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = DB::table('products')->where('id', $validated['product_id'])->first();

        if (!$product) {
            return back()->with('error', 'Product not found.');
        }

        $totalPrice = $product->price * $validated['quantity'];

        Order::create([
            'product_id' => $validated['product_id'],
            'customer_name' => $validated['customer_name'],
            'address' => $validated['address'],
            'quantity' => $validated['quantity'],
            'total_price' => $totalPrice,
        ]);

        return redirect('/shop')->with('success', 'Your order has been placed successfully!');
    }
    public function index()
{
    $orders = DB::table('orders')
        ->join('products', 'orders.product_id', '=', 'products.id')
        ->select('orders.*', 'products.name as product_name')
        ->orderByDesc('orders.created_at')
        ->get();

    return view('admin.orders.index', compact('orders'));
}
}
