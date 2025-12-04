<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductAdminController extends Controller
{
   
    public function index()
    {
       
        $products = Product::orderBy('category')
            ->orderBy('name')
            ->paginate(12);

        return view('products.index', compact('products'));
    }

    
    public function create()
    {
        $categories = ['Coffee', 'Tea', 'Dessert'];

        return view('products.create', compact('categories'));
    }

   
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'numeric', 'min:0'],
            'category'    => ['required', 'string', 'in:Coffee,Tea,Dessert'],
        ]);

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Product created successfully.');
    }

    // 显示编辑表单
    public function edit(Product $product)
    {
        $categories = ['Coffee', 'Tea', 'Dessert'];

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'numeric', 'min:0'],
            'category'    => ['required', 'string', 'in:Coffee,Tea,Dessert'],
        ]);

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Product deleted.');
    }
}