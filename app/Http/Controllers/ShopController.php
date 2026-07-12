<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function index()
    {
        $products = DB::table('products')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name')
            ->get();

        return view('shop.index', compact('products'));
    }

    public function show($id)
    {
        $product = DB::table('products')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name')
            ->where('products.id', $id)
            ->first();

        if (!$product) {
            return redirect('/shop')->with('error', 'Product not found.');
        }

        return view('shop.show', compact('product'));
    }
}
