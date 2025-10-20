<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class SellerController extends Controller
{
    // Dashboard / Seller page
    public function index()
    {
         if (Auth::check()) {
        if (Auth::user()->role === "seller") {
            $products = Product::where('user_id', Auth::id())->get();
            $categories = Category::all();
            $totalOrders = $this->totalOrders();
            $totalEarnings = $this->totalEarnings();
            $orders = Order::where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();

            return view('seller.seller', compact(
                'products', 'categories', 'totalOrders', 'totalEarnings', 'orders'
            ));
            } else {
                $products = Product::all();
                return view('dashboard', compact('products'));
            }
        }

        return redirect('/login');
    }

    // Show seller products page
    public function products()
    {
        $products = Product::where('user_id', Auth::id())->get();
        $categories = Category::all();
        return view('seller.seller', compact('products', 'categories'));
    }

    // Get total orders for the current seller
        public function totalOrders()
        {
            return Order::where('id', Auth::id())->count();
        }

        // Get total earnings for the current seller
        public function totalEarnings()
        {
            return Order::where('id', Auth::id())->sum('total');
        }


    // Store new product
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'category_id' => 'required|exists:categories,id',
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
            'category_id' => $request->category_id,
        ]);

        return back()->with('success', 'Product added successfully!');
    }

    // Show edit form
    public function edit(Product $product)
    {
        $this->authorizeProduct($product);

        $categories = Category::all();
        return view('seller.edit', compact('product', 'categories'));
    }

    // Update product
    public function update(Request $request, Product $product)
    {
        $this->authorizeProduct($product);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image && file_exists(storage_path('app/public/' . $product->image))) {
                unlink(storage_path('app/public/' . $product->image));
            }
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
            'image' => $product->image, // keep new image if uploaded
        ]);

        return redirect()->route('seller')->with('success', 'Product updated successfully!');
    }

    // Delete product
    public function destroy(Product $product)
    {
        $this->authorizeProduct($product);

        if ($product->image && file_exists(storage_path('app/public/' . $product->image))) {
            unlink(storage_path('app/public/' . $product->image));
        }

        $product->delete();
        return back()->with('success', 'Product deleted successfully!');
    }

    // Ensure only the owner can edit/delete
    private function authorizeProduct(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
