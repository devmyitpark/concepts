<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
class ProductController extends Controller
{

    public function index()
    {
        $products = Product::with('category')->get();
        return view('products.index', compact('products'));
    }



    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'price' => 'required|numeric',
            'category_id' => 'required|exists:cat,id',
            'stock_status' => 'required|in:in_stock,out_of_stock,pre_order',
            'sale_ends_at' => 'required|date'
        ]);

        Product::create($request->all());
        return redirect()->route('product.index');
    }


    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {

        $product = Product::findOrFail($id);


        $categories = Category::all();


        return view('products.edit', compact('product', 'categories'));
    }


    public function update(Request $request, string $id)
    {
        $request->validate([
            'price' => 'required|numeric|min:1|max:10000',
        ,






            'category_id' => 'required|exists:cat,id',
            'stock_status' => 'required|in:in_stock,out_of_stock,pre_order',
            'sale_ends_at' => 'required'
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());

        return redirect()->route('product.index')->with('success', 'Product Updated!');
    }


    public function destroy(string $id)
    {
        //
        Product::findOrFail($id)->delete();
        return redirect()->route('product.index');
    }
}
