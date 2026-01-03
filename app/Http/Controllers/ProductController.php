<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        Product::create($request->validate([
            'sku' => 'required|unique:products',
            'name' => 'required',
            'price_buy' => 'required|integer',
            'price_sell' => 'required|integer'
        ]));

        return redirect('/products');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $product->update($request->validate([
            'sku' => 'required|unique:products,sku,'.$product->id,
            'name' => 'required',
            'price_buy' => 'required|integer',
            'price_sell' => 'required|integer'
        ]));

        return redirect('/products');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back();
    }
}
