<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard</title>
    <!-- Load Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    
    <!-- FIX: Tailwind Configuration (Required for custom colors/fonts) -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'rose-blush': '#E0BBE4', /* Soft Pink for accents */
                        'cream-white': '#FAF9F6', /* Off-white for background */
                        'text-dark': '#4F4A45', /* Muted dark text */
                        'soft-pink': '#F7E6EB', /* Very light pink background */
                        'success-green': '#A7C4A7', /* Subtle success color */
                        'warning-yellow': '#F3C58B', /* Subtle warning color */
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                }
            }
        }
    </script>
    
    <!-- Base Styles and Utility Classes -->
    <style>
        /* Set base styles using custom fonts */
        body {
            font-family: 'Inter', sans-serif;
            color: #4F4A45;
            background-color: #FAF9F6;
        }
        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
            color: #3C3A39;
        }
        /* Fix table width on small screens */
        .table-responsive {
            overflow-x: auto;
        }
        /* Custom scrollbar for better feel */
        .table-responsive::-webkit-scrollbar {
            height: 8px;
        }
        .table-responsive::-webkit-scrollbar-thumb {
            background: #E0BBE4;
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <!-- HEADER NAV (Fixed, Elegant) -->
    <header class="header bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center max-w-7xl">
            <div class="logo text-3xl font-serif font-bold text-rose-blush">Seller Dashboard</div>
            
            <nav class="navbar hidden md:flex space-x-6 items-center">
                <a href="#dashboard" class="text-text-dark hover:text-rose-blush transition duration-300 font-semibold border-b-2 border-transparent hover:border-rose-blush pb-1 active">Dashboard</a>
                <a href="#products" class="text-text-dark hover:text-rose-blush transition duration-300 font-semibold border-b-2 border-transparent hover:border-rose-blush pb-1">Products</a>
                <a href="#add" class="text-text-dark hover:text-rose-blush transition duration-300 font-semibold border-b-2 border-transparent hover:border-rose-blush pb-1">Add Product</a>
                <a href="#orders" class="text-text-dark hover:text-rose-blush transition duration-300 font-semibold border-b-2 border-transparent hover:border-rose-blush pb-1">Orders</a>
                <a href="#settings" class="text-text-dark hover:text-rose-blush transition duration-300 font-semibold border-b-2 border-transparent hover:border-rose-blush pb-1">Settings</a>
            </nav>
            
            <div class="auth-area">
                <form action="{{ route('logout') }}" method="POST" class="inline-form">
                    @csrf
                    <button type="submit" class="btn-logout bg-text-dark text-white px-4 py-2 rounded-xl shadow-md hover:bg-text-dark/80 transition duration-300 text-sm font-semibold">
                        Logout
                    </button>
                </form>
            </div>
            
            <!-- Mobile Menu Icon (Placeholder) -->
            <button class="md:hidden text-2xl text-text-dark">☰</button>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="main-content container mx-auto px-4 py-12 max-w-7xl">

        <!-- DASHBOARD SECTION -->
        <section id="dashboard" class="section mb-16">
            <h1 class="text-4xl font-serif font-bold mb-3 text-rose-blush">Welcome, {{ Auth::user()->name ?? 'Seller' }}</h1>
            <p class="text-lg text-gray-600 mb-8">Manage your store and track your performance here.</p>
        </section>

        <!-- PRODUCTS SECTION -->
        <section id="products" class="section mb-16">
            <h2 class="text-3xl font-serif font-bold mb-8 text-text-dark">My Products</h2>

            @if(session('success'))
                <div class="alert success bg-success-green/20 text-success-green p-4 rounded-xl mb-4 border border-success-green font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive bg-white rounded-2xl shadow-xl p-4">
                @if($products->count() > 0)
                    <table class="min-w-full divide-y divide-soft-pink">
                        <thead class="bg-soft-pink/50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-text-dark rounded-tl-xl">Image</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-text-dark">Product</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-text-dark">Category</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-text-dark">Price</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-text-dark">Stock</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-text-dark">Description</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-text-dark rounded-tr-xl">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-soft-pink">
                            @foreach($products as $product)
                            <tr class="hover:bg-soft-pink/20 transition duration-150">
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" 
                                            alt="{{ $product->name }}" 
                                            class="w-16 h-10 object-cover rounded-md shadow-sm"
                                            onerror="this.onerror=null;this.src='https://placehold.co/64x40/F7E6EB/text-dark?text=Img';">
                                    @else
                                        <em class="text-xs text-gray-400">No image</em>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-text-dark">{{ $product->name }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $product->category ? $product->category->name : 'Uncategorized' }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-bold text-rose-blush">₱{{ number_format($product->price, 2) }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700">{{ $product->stock }}</td>
                                <td class="px-4 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $product->description }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                    <a href="{{ route('seller.edit', $product->id) }}" class="btn-edit text-xs bg-warning-yellow/30 text-text-dark px-3 py-1 rounded-lg hover:bg-warning-yellow transition shadow-sm">Edit</a>
                                    <form action="{{ route('seller.destroy', $product->id) }}" method="POST" class="inline-form">
                                        @csrf
                                        @method('DELETE')
                                        <!-- Note: In a real app, use a custom modal for confirmation instead of onclick="return confirm(...)" -->
                                        <button type="submit" class="btn-delete text-xs bg-rose-blush/30 text-text-dark px-3 py-1 rounded-lg hover:bg-rose-blush transition shadow-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-10">
                        <p class="text-xl text-gray-500 font-light">No products yet. Add your first product below.</p>
                    </div>
                @endif
            </div>
        </section>

        <!-- ADD PRODUCT SECTION -->
        <section id="add" class="section mb-16">
            <h2 class="text-3xl font-serif font-bold mb-8 text-text-dark">Add New Product</h2>

            @if(session('success'))
                <div class="alert success bg-success-green/20 text-success-green p-4 rounded-xl mb-4 border border-success-green font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <form class="add-form max-w-lg bg-white p-8 rounded-2xl shadow-xl space-y-4" method="POST" action="{{ route('seller.add') }}" enctype="multipart/form-data">
                @csrf
                <input type="text" name="name" placeholder="Product Name" required 
                    class="w-full px-4 py-3 border border-soft-pink rounded-xl focus:ring-1 focus:ring-rose-blush focus:border-rose-blush transition placeholder-gray-400">
                
                <div class="grid grid-cols-2 gap-4">
                    <input type="number" name="price" placeholder="Price (e.g., 1200.00)" step="0.01" required 
                        class="px-4 py-3 border border-soft-pink rounded-xl focus:ring-1 focus:ring-rose-blush focus:border-rose-blush transition placeholder-gray-400">
                    <input type="number" name="stock" placeholder="Stock Quantity" required 
                        class="px-4 py-3 border border-soft-pink rounded-xl focus:ring-1 focus:ring-rose-blush focus:border-rose-blush transition placeholder-gray-400">
                </div>
                
                <textarea name="description" placeholder="Product Description" rows="4"
                    class="w-full px-4 py-3 border border-soft-pink rounded-xl focus:ring-1 focus:ring-rose-blush focus:border-rose-blush transition placeholder-gray-400"></textarea>

                <!-- Category Dropdown -->
                <label for="imageInput" class="block text-sm font-medium text-text-dark pt-2">Product Image</label>
                <input type="file" name="image" id="imageInput" accept="image/*"
                    class="block w-full text-sm text-text-dark file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-rose-blush/20 file:text-rose-blush hover:file:bg-rose-blush/40">
                
                <img id="preview" style="max-width:150px; margin-top:10px; display:none; border-radius:12px;" class="shadow-md">

                <button type="submit" class="btn-primary w-full bg-rose-blush text-white text-lg font-semibold px-8 py-3 rounded-xl shadow-lg hover:bg-rose-blush/90 transition duration-300 transform mt-6">
                    Add Product
                </button>
            </form>
        </section>

        <!-- ORDERS SECTION -->
        <section id="orders" class="section mb-16">
            <h2 class="text-3xl font-serif font-bold mb-8 text-text-dark">Recent Orders</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @if($orders->count() > 0)
                    @foreach($orders as $order)
                        <!-- Order Card -->
                        <div class="card bg-white p-6 rounded-2xl shadow-xl border-l-4 border-warning-yellow space-y-2">
                            <h3 class="text-xl font-serif font-semibold text-text-dark">Order #{{ $order->id }}</h3>
                            <p class="text-sm text-gray-600">Product ID: <span class="font-medium">{{ $order->product_id }}</span></p>
                            <p class="text-sm">Status: 
                                <span class="status-active font-bold text-success-green bg-success-green/20 px-3 py-1 rounded-full text-xs uppercase">{{ $order->status }}</span>
                            </p>
                            <p class="text-lg font-bold text-rose-blush pt-2">Total: ₱{{ number_format($order->total, 2) }}</p>
                            <p class="text-xs text-gray-400">Payment: {{ strtoupper($order->payment_method) }}</p>
                        </div>
                    @endforeach
                @else
                    <div class="col-span-full bg-white p-6 rounded-2xl shadow-xl text-center">
                        <p class="text-xl text-gray-500 font-light">No new orders yet. Keep up the good work!</p>
                    </div>
                @endif
            </div>
        </section>

        <!-- SETTINGS SECTION -->
        <section id="settings" class="section">
            <h2 class="text-3xl font-serif font-bold mb-8 text-text-dark">Store Settings</h2>
            
            <div class="max-w-lg bg-white p-8 rounded-2xl shadow-xl">
                <p class="text-lg leading-relaxed text-text-dark mb-6">Update your profile or store preferences here.</p>
                <button class="btn-primary bg-text-dark text-white px-6 py-3 rounded-xl shadow-lg hover:bg-text-dark/90 transition duration-300 transform">
                    Edit Store Profile
                </button>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer bg-text-dark py-6 text-center mt-12">
        <p class="text-sm text-soft-pink font-light">&copy; {{ date('Y') }} Gift Box Dashboard | All rights reserved</p>
    </footer>

    <!-- IMAGE PREVIEW SCRIPT -->
    <script>
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('preview');
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        });
    </script>

</body>
</html>
