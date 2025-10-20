<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (!$cart) {
            return redirect()->route('dashboard')->with('error', 'Your cart is empty!');
        }
        return view('checkout', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255'
        ]);

        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        Order::create([
            'user_id' => Auth::id(),
            'address' => $request->address,
            'total' => $total,
            'status' => 'Pending',
            'payment_method' => $request->payment_method,
        ]);

        session()->forget('cart');
        return redirect()->route('dashboard')->with('success', 'Order placed successfully!');
    }
}
