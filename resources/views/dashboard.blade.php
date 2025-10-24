<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Gift Box Dashboard</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Alpine.js for modal functionality -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'rose-blush': '#E0BBE4',
                        'cream-white': '#FAF9F6',
                        'text-dark': '#4F4A45',
                        'soft-pink': '#F7E6EB',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    spacing: { '128': '32rem' }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #4F4A45;
            background-color: #FAF9F6;
        }
        h1, h2 {
            font-family: 'Playfair Display', serif;
            color: #3C3A39;
        }
        .inline-form { display: inline; }
    </style>
</head>
<body>

    <!-- HEADER -->
    <header class="header bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center max-w-7xl">
            <h1 class="logo text-3xl font-serif font-bold text-rose-blush">Welcome</h1>
            <nav class="navbar space-x-4 flex items-center">
                <a href="#home" class="text-text-dark hover:text-rose-blush transition duration-300 hidden sm:inline">Home</a>
                <a href="#about" class="text-text-dark hover:text-rose-blush transition duration-300 hidden sm:inline">About</a>
                <a href="#products" class="text-text-dark hover:text-rose-blush transition duration-300 hidden sm:inline">Products</a>
                <a href="#contact" class="text-text-dark hover:text-rose-blush transition duration-300 hidden sm:inline">Contact</a>
                <a href="{{ route('orders.index') }}" class="text-text-dark hover:text-rose-blush transition duration-300 text-sm font-semibold">Orders</a>
                <a href="{{ route('cart.index') }}" class="text-text-dark hover:text-rose-blush transition duration-300 text-sm font-semibold">Cart</a>
            </nav>
            <div class="auth-area flex items-center space-x-3">
                @auth
                    <a href="{{ route('profile.edit') }}" class="btn bg-white text-rose-blush px-4 py-2 rounded-xl border border-rose-blush shadow-sm hover:bg-rose-blush/10 transition duration-300 text-sm font-semibold" title="Edit Profile">
                        {{ Auth::user()->name }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <button type="submit" class="btn bg-text-dark text-white px-4 py-2 rounded-xl shadow-md hover:bg-text-dark/80 transition duration-300 text-sm font-semibold" title="Logout">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <!-- HERO -->
    <section id="home" class="hero h-96 flex items-center justify-center bg-cover bg-center" 
        style="background-image: url('https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1600&q=80');">
        <div class="overlay w-full h-full bg-soft-pink/70 flex items-center justify-center">
            <div class="hero-content text-center max-w-3xl p-8 bg-white/90 rounded-3xl shadow-2xl backdrop-blur-sm mx-4">
                <h2 class="text-4xl md:text-5xl font-serif font-bold mb-4 text-rose-blush leading-tight">
                    Welcome Back, {{ Auth::user()->name }}!
                </h2>
                <p class="text-lg md:text-xl text-text-dark mb-8 font-light">
                    The excellence of a gift lies in its appropriateness rather than in its value
                </p>
                <a href="#products" class="btn bg-rose-blush text-white text-md font-semibold px-8 py-3 rounded-full shadow-xl hover:shadow-2xl hover:scale-105 transition duration-500 transform">
                    Shop Member Exclusives
                </a>
            </div>
        </div>
    </section>

    <!-- PRODUCTS -->
    <section id="products" class="products py-24 bg-soft-pink">
        <div class="container mx-auto px-4 max-w-7xl">
            <h2 class="text-4xl font-serif font-bold mb-12 text-center text-rose-blush">Available Products</h2>

            <div class="product-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($products as $product)
                    <div x-data="{ showModal: false, quantity: 1 }" 
                         class="product-card bg-white p-6 rounded-3xl shadow-xl hover:shadow-2xl transition duration-500 transform hover:-translate-y-1 flex flex-col justify-between">

                        <div>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                     class="w-full h-48 object-cover rounded-2xl mb-4 shadow-md"
                                     onerror="this.onerror=null;this.src='https://placehold.co/300x200/F7E6EB/text-dark?text=Product+Image';">
                            @else
                                <img src="https://placehold.co/300x200/F7E6EB/text-dark?text=No+Image" 
                                     alt="No image" 
                                     class="w-full h-48 object-cover rounded-2xl mb-4 shadow-md">
                            @endif

                            <h3 class="text-2xl font-serif font-semibold text-text-dark mb-2">{{ $product->name }}</h3>
                            <p class="text-xl font-bold text-rose-blush mb-3">₱{{ number_format($product->price, 2) }}</p>
                            <p class="text-sm text-gray-500 leading-relaxed">{{ $product->description }}</p>
                            <p class="text-sm text-gray-400 mt-2">Stocks: {{ $product->stock }}</p>
                        </div>

                        <!-- Buttons -->
                        <div class="product-buttons flex space-x-3 mt-6">
                            <button @click="showModal = true"
                                class="btn btn-add-cart flex-1 bg-rose-blush/20 text-rose-blush py-2 rounded-lg font-semibold text-sm hover:bg-rose-blush/40 transition text-center">
                                Add to Cart
                            </button>
                            <a href="{{ route('checkout.index') }}" 
                               class="btn btn-buy-now flex-1 bg-rose-blush text-white py-2 rounded-lg font-semibold text-sm hover:bg-rose-blush/80 transition text-center shadow-md">
                                Buy Now
                            </a>
                        </div>

                        <!-- Modal -->
                        <div 
                            x-show="showModal"
                            x-transition
                            class="fixed inset-0 flex items-center justify-center bg-black/50 z-50"
                        >
                            <div @click.away="showModal = false" 
                                 class="bg-white p-6 rounded-xl shadow-xl w-80 text-center relative">
                                <h2 class="text-lg font-bold mb-4 text-gray-800">Add to Cart</h2>
                                <p class="text-sm text-gray-500 mb-2">How many do you want to buy?</p>

                                <input type="number" min="1" max="{{ $product->stock }}" x-model="quantity"
                                    class="w-20 text-center border border-gray-300 rounded-lg py-1 px-2 mb-4 focus:ring-2 focus:ring-rose-blush focus:outline-none">

                                <div class="flex justify-between mt-4 space-x-2">
                                    <button @click="showModal = false" 
                                        class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-lg font-semibold text-sm hover:bg-gray-300 transition">
                                        Cancel
                                    </button>

                                    <form method="POST" action="{{ route('cart.add', $product->id) }}" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="quantity" :value="quantity">
                                        <button type="submit"
                                            class="w-full bg-rose-blush text-white py-2 rounded-lg font-semibold text-sm hover:bg-rose-blush/80 transition">
                                            Add
                                        </button>
                                    </form>
                                </div>

                                <button @click="showModal = false" 
                                    class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">
                                    ✕
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-10">
                        <p class="text-xl text-gray-500 font-light">No products available yet. Please check back soon!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="contact py-24 bg-cream-white text-center">
        <div class="container mx-auto px-4 max-w-4xl">
            <h2 class="text-4xl font-serif font-bold mb-6 text-rose-blush">Get in Touch</h2>
            <p class="text-lg leading-relaxed text-text-dark mb-8">
                We'd love to hear from you! Reach out for inquiries, support, or to book a showroom visit.
            </p>
            <a href="https://www.facebook.com/?stype=lo&flo=1&deoia=1&jlou=AfibowSA4MdRsVKudJagnhgupv93_TQJTV-4k9YlHAPVbG7aiOfZPyorOMD66VvRK4A1bQzAyFABaoOZED0-SWsRltIvk0f_xJ6J_bwbcMom1g&smuh=34977&lh=Ac9Dk3D6gOQ8mg4vgio" class="btn bg-rose-blush text-white text-lg font-semibold px-8 py-3 rounded-full shadow-xl hover:shadow-2xl hover:bg-rose-blush/90 transition duration-300 transform">
                Contact Our Team
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer bg-text-dark py-6 text-center mt-12">
        <p class="text-sm text-soft-pink font-light">&copy; {{ date('Y') }} Gift Box. All Rights Reserved. Dashboard Edition.</p>
    </footer>
</body>
</html>
