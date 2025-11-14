<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Order;


class DashboardController extends Controller
{
    public function index()
    {
        // Count data
        $productCount = Product::count();
        $categoryCount = Category::count();
        $brandCount = Brand::count();
        $orderCount = Order::count();


        // Pass to view
        return view('dashboard', compact('productCount', 'categoryCount', 'brandCount','orderCount',));
    }
}
