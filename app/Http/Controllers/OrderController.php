<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Show all orders (Admin side)
     */
    public function index()
    {
        $orders = Order::latest()->get();
        return view('order.index', compact('orders'));
    }
//show
   public function show($id)
{
    $order = Order::findOrFail($id);
    return view('order.show', compact('order'));
}


    public function store(Request $request, $orderId)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email',
            'mobile_no'  => 'required|string|max:15',
            'address'    => 'required|string|max:255',
        ]);

        // Find the order
        $order = Order::findOrFail($orderId);

        $order->update([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'mobile_no'  => $request->mobile_no,
            'address'    => $request->address,
            'status'     => 'confirmed',
        ]);

        return redirect()->route('order.show', $order->id)
              ->with('success', 'Order placed successfully!');
    }

    /**
     * Mark order as completed
     */
    public function markComplete($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'success';
        $order->save();

        return redirect()->back()->with('success', 'Order marked as completed.');
    }




}
