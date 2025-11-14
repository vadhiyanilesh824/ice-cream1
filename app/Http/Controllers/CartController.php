<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CartController extends Controller
{
    // Cart page
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    // Add product to cart and redirect to cart page
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])){
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'name'  => $product->name,
                'price' => $product->price,
                'qty'   => 1,
                'image' => $product->image,
            ];
        }

        session()->put('cart', $cart);

        // Redirect immediately to cart page with success message
        return redirect()->route('cart.index')->with('success');
    }

    // Remove product from cart
    public function remove($id)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$id])){
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success');
    }

    // Customer form page
    public function customer()
    {
        return view('cart.customer');
    }

    // Save customer & create order
    public function saveCustomer(Request $request)
    {
        // Validate request
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'nullable|email',
            'mobile_no'  => 'required|digits:10',
            'address'    => 'required|string|max:255',
        ]);

        $cart = session()->get('cart', []);

        if(empty($cart)){
            return redirect()->route('cart.index')->with('error');
        }

        // DB Transaction
        $order = DB::transaction(function() use($request, $cart){

            // Save or update customer
            $customer = Customer::updateOrCreate(
                ['mobile_no' => $request->mobile_no],
                [
                    'first_name' => $request->first_name,
                    'last_name'  => $request->last_name,
                    'email'      => $request->email,
                    'address'    => $request->address,
                ]
            );

            // Calculate total amount
            $totalAmount = 0;
            foreach($cart as $item){
                $totalAmount += $item['price'] * $item['qty'];
            }

            // Create order
            $order = Order::create([
                'customer_id' => $customer->id,
                'order_no'    => 'ORD-' . Str::upper(Str::random(6)),
                'order_date'  => Carbon::now(),
                'status'      => 'confirmed',
                'total_amount'=> $totalAmount,
            ]);

            // Clear cart
            session()->forget('cart');

            return $order; // Return created order
        });

        // Redirect to order details page with success message
        return redirect()->route('order.show', $order->id)->with('success');
    }

    // Show order details page
    public function orderShow($id)
    {
        $order = Order::with('customer')->findOrFail($id);
        return view('order.show', compact('order'));
    }
}
