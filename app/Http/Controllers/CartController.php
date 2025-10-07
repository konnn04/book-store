<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, $bookId)
    {
        $book = Book::findOrFail($bookId);
        $cart = session('cart', []);

        if (isset($cart[$bookId])) {
            $cart[$bookId]['quantity']++;
        } else {
            $cart[$bookId] = [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'price' => $book->price,
                'cover_image' => $book->cover_image,
                'quantity' => 1,
            ];
        }

        session(['cart' => $cart]);
        
        return redirect()->back()->with('success', 'Book added to cart successfully!');
    }

    public function remove($bookId)
    {
        $cart = session('cart', []);
        
        if (isset($cart[$bookId])) {
            unset($cart[$bookId]);
            session(['cart' => $cart]);
        }
        
        return redirect()->back()->with('success', 'Book removed from cart.');
    }

    public function update(Request $request, $bookId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = session('cart', []);
        
        if (isset($cart[$bookId])) {
            $cart[$bookId]['quantity'] = $request->quantity;
            session(['cart' => $cart]);
        }
        
        return redirect()->back()->with('success', 'Cart updated successfully!');
    }

    public function checkout(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->withErrors(['error' => 'You must be logged in to checkout.']);
        }

        $cart = session('cart', []);
        
        if (empty($cart)) {
            return redirect()->back()->withErrors(['error' => 'Your cart is empty.']);
        }

        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        $order = Order::create([
            'customer_id' => auth()->id(),
            'order_date' => now(),
            'total_amount' => $totalAmount,
            'status' => 'pending',
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'book_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);

            $book = Book::find($item['id']);
            if ($book) {
                $book->stock_quantity -= $item['quantity'];
                $book->sales_count += $item['quantity'];
                $book->save();
            }
        }

        session()->forget('cart');

        return redirect()->route('home')->with('success', 'Order placed successfully!');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Cart cleared successfully!');
    }
}
