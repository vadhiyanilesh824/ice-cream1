<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 1️ DISPLAY ALL PRODUCTS
    public function index()
    {
        $products = Product::with(['category', 'brand'])
                            ->oldest()
                            ->get();
        return view('product.index', compact('products'));
    }

    // 2️ SHOW CREATE PRODUCT FORM
    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('product.create', compact('categories', 'brands'));
    }

    // 3️ STORE MANUAL PRODUCT
    public function store(Request $request)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'price'       => 'required|numeric',
        'image'       => 'required|image',
        'category_id' => 'required|exists:categories,id',
        'brand_id'    => 'required|exists:brands,id',
    ]);

    // Handle image upload
    $filename = null;
    if($request->hasFile('image')){
        $file = $request->file('image');
        $filename = time().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads/product'), $filename);
    }

    // Create product
    Product::create([
        'name'        => $request->name,
        'price'       => $request->price,
        'image'       => $filename,
        'category_id' => $request->category_id,
        'brand_id'    => $request->brand_id,
    ]);

    // ✅ Redirect to product index after saving
    return redirect()->route('product.index')->with('success', 'Product created successfully!');
}


    // 4️ SHOW PRODUCT DETAILS
    public function show(Product $product)
    {
        return view('product.show', compact('product'));
    }

    // 5️ EDIT PRODUCT FORM
    public function edit(Product $product)
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('product.edit', compact('product', 'categories', 'brands'));
    }

    // 6️ UPDATE PRODUCT
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'image'       => 'nullable|image',
            'category_id' => 'required|exists:categories,id',
            'brand_id'    => 'required|exists:brands,id',
        ]);

        if(Product::where('name', $request->name)->where('id', '!=', $product->id)->exists()){
            return back()->with('error', "Product '{$request->name}' already exists.");
        }

        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/product'), $filename);
            $product->image = $filename;
        }

        $product->update([
            'name'        => $request->name,
            'price'       => $request->price,
            'category_id' => $request->category_id,
            'brand_id'    => $request->brand_id,
        ]);

        return redirect()->route('product.index')->with('success','Product updated successfully!');
    }

    // 7️ DELETE PRODUCT
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success','Product deleted successfully!');
    }
}
