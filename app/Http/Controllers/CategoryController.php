<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function create(){
        return view('admin.categories.create');
    }

    public function store(){
        $category_name = $_POST['name'];

        DB::table('categories')->insert([
            'name' => $category_name,
        ]);

        return redirect('admin/categories');
    }

    public function destroy($id){
        DB::table('categories')->where('id', $id)->delete();
        return redirect()->back();
    }

    public function edit(Request $request){
        $id = $request->query('id');

        if ($id) {
            $category = DB::table('categories')->where('id', $id)->first();
        } else {
            $category = DB::table('categories')->first();
        }

        if (!$category) {
            return redirect('admin/categories')->with('error', 'Category not found.');
        }

        $categories = DB::table('categories')->get();
        return view('admin.categories.edit', compact('category', 'categories'));
    }

    public function update(){
        $id = $_POST['id'];

        DB::table('categories')->where('id', '=', $id)->update([
            'name' => $_POST['name'],
        ]);

        return redirect('admin/categories');
    }
}
