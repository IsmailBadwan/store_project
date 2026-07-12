<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
{
    $products = DB::table('products')
        ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
        ->select('products.*', 'categories.name as category_name')
        ->get();

    return view('admin.products.index', compact('products'));
}
public function create(){
    $categories= Category::all();
    return view('admin.products.create', compact('categories'));
}

public function store(){
    $product_name = $_POST['name'];
    $product_quantity = $_POST['quantity'];
    $product_price = $_POST['price'];
    $product_description = $_POST['description'];
    $product_category_id = $_POST['category_id'];

    DB::table('products')->insert([
        'name' => $product_name,
        'quantity' => $product_quantity,
        'price' => $product_price,
        'description' => $product_description,
        'category_id' => $product_category_id,
    ]);

    return redirect('admin/products');
}
public function destroy($id){
    DB::table('products')->where('id', $id)->delete();
    return redirect()->back();
}
 public function edit(Request $request){
        $id = $request->query('id');

        if ($id) {
            $product = DB::table('products')->where('id', $id)->first();
        } else {
            $product = DB::table('products')->first();
        }

        if (!$product) {
            return redirect('admin/products')->with('error', 'Product not found.');
        }

        if (!isset($product->category_id)) {
            $product->category_id = null;
        }

        $products = DB::table('products')->get();
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'products', 'categories'));
    }

public function update(){
    $id = $_POST['id'];

    DB::table('products')->where('id', '=', $id)->update([
        'name' => $_POST['name'],
        'quantity' => $_POST['quantity'],
        'price' => $_POST['price'],
        'description' => $_POST['description'],
'category_id' => $_POST['category_id'],    ]);

    return redirect('admin/products');
}

}
