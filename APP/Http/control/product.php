<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ProductController extends Controller
{
    public function listProducts()
    {
        $allProducts = Product::getAllProduct();
        return view('backend.product.index')->with('products', $allProducts);
    }

    public function createForm()
    {
        $brands = Brand::all();
        $parentCategories = Category::where('is_parent', 1)->get();
        return view('backend.product.create')
            ->with('brands', $brands)
            ->with('categories', $parentCategories);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'summary' => 'required|string',
            'description' => 'nullable|string',
            'photo' => 'required|string',
            'stock' => 'required|numeric',
            'cat_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'child_cat_id' => 'nullable|exists:categories,id',
            'is_featured' => 'sometimes|in:1',
            'status' => 'required|in:active,inactive',
            'condition' => 'required|in:default,new,hot',
            'price' => 'required|numeric',
            'discount' => 'nullable|numeric',
            'size' => 'nullable|array'
        ]);

        $productData = $request->all();
        $slugBase = Str::slug($request->title);
        $slugExists = Product::where('slug', $slugBase)->count();
        $productData['slug'] = $slugExists > 0 ? $slugBase . '-' . time() . '-' . rand(100, 999) : $slugBase;
        $productData['is_featured'] = $request->input('is_featured', 0);
        $productData['size'] = $request->input('size') ? implode(',', $request->input('size')) : '';

        $created = Product::create($productData);

        $created
            ? session()->flash('success', 'Product added successfully')
            : session()->flash('error', 'Failed to add product');

        return redirect()->route('product.index');
    }

    public function editForm($productId)
    {
        $product = Product::findOrFail($productId);
        $brands = Brand::all();
        $parentCategories = Category::where('is_parent', 1)->get();
        return view('backend.product.edit')
            ->with('product', $product)
            ->with('brands', $brands)
            ->with('categories', $parentCategories);
    }

    public function update(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);

        $request->validate([
            'title' => 'required|string',
            'summary' => 'required|string',
            'description' => 'nullable|string',
            'photo' => 'required|string',
            'stock' => 'required|numeric',
            'cat_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'child_cat_id' => 'nullable|exists:categories,id',
            'is_featured' => 'sometimes|in:1',
            'status' => 'required|in:active,inactive',
            'condition' => 'required|in:default,new,hot',
            'price' => 'required|numeric',
            'discount' => 'nullable|numeric',
            'size' => 'nullable|array'
        ]);

        $updateData = $request->all();
        $updateData['is_featured'] = $request->input('is_featured', 0);
        $updateData['size'] = $request->input('size') ? implode(',', $request->input('size')) : '';

        $updated = $product->fill($updateData)->save();

        $updated
            ? session()->flash('success', 'Product updated successfully')
            : session()->flash('error', 'Failed to update product');

        return redirect()->route('product.index');
    }

    public function delete($productId)
    {
        $product = Product::findOrFail($productId);
        $deleted = $product->delete();

        $deleted
            ? session()->flash('success', 'Product deleted successfully')
            : session()->flash('error', 'Failed to delete product');

        return redirect()->route('product.index');
    }
}
