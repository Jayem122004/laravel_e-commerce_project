<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;

class SellerController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            if(Auth::user()->role === "user") {
                // Logged in seller → show seller page
                return view('dashboard');
            } elseif (Auth::user()->role === "seller") {
                // Logged in user → redirect to dashboard
                $products = Product::where('user_id', Auth::id())->get(); // ✅ Added this
                return view('seller.seller', compact('products'));       // ✅ Added this
            }
        } 
    }

    public function products()
    {
        $products = Product::where('user_id', Auth::id())->get();
        return view('seller.seller', compact('products'));
    }

    // Store new product
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048'
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $path,
        ]);

        return back()->with('success', 'Product added successfully!');
    }

    public function showProducts()
    {
        // Fetch all products from the database
        $products = \App\Models\Product::all();

        // Pass them to the dashboard view
        return view('dashboard', compact('products'));
    }


}
