<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class FrontendController extends Controller
{
    /**
     * Display all ice cream products with optional filters.
     */
    public function icecream(Request $request)
    {
        // Start query for all products
        $query = Product::query();

        // Filter by category if selected
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by brand if selected
        if ($request->brand_id) {
            $query->where('brand_id', $request->brand_id);
        }

        // Fetch products with pagination (9 per page) and preserve query string
        $products = $query->latest()->paginate(9)->withQueryString();

        // Get all categories and brands for filter dropdowns
        $categories = Category::all();
        $brands = Brand::all();

        // Return the Blade view
        return view('pages.icecream', compact('products', 'categories', 'brands'));
    }
}
