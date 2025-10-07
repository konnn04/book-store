<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Bookstore;
use App\Models\Order;

class OrderController extends Controller
{
    protected function bookstore()
    {
        return Bookstore::where('businessmantor_id', Auth::id())->firstOrFail();
    }

    public function index()
    {
        $bookstore = $this->bookstore();
        // Assuming orders have a bookstore_id or items tied to books that belong to this bookstore
        $orders = Order::where('bookstore_id', $bookstore->id)->with('customer')->latest()->paginate(30);
        return view('staff.orders.index', compact('orders', 'bookstore'));
    }

    public function show(Order $order)
    {
        $order->load('items.book', 'customer');
        return view('staff.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate(['status' => 'required|string']);
        $order->update(['status' => $data['status']]);
        return redirect()->route('staff.orders.show', $order)->with('success', 'Order updated.');
    }
}
