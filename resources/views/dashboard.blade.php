<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>FurniHaven | Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/userpage.css') }}">
</head>
<body>

    <!-- HEADER -->
    <header class="header">
        <div class="container">
            <h1 class="logo"> FurniHaven</h1>

            <nav class="navbar">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#products">Products</a>
                <a href="#contact">Contact</a>
                <a href="{{ route('cart.index') }}">Cart</a>
            </nav>

            <div class="auth-area">
                @auth
                    <a href="{{ route('profile.edit') }}" class="btn btn-profile" title="Edit Profile">{{ Auth::user()->name }}</a>

                    <form method="POST" action="{{ route('logout') }}" class="inline-form" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-logout" title="Logout">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section id="home" class="hero" style="background-image: url('https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1600&q=80');">
        <div class="overlay">
            <div class="hero-content">
                <h2>Welcome, {{ Auth::user()->name }}!</h2>
                <p>Explore our new collection of furniture made just for you.</p>
                <a href="#products" class="btn btn-primary">Shop Now</a>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section id="about" class="about">
        <div class="container">
            <h2>About FurniHaven</h2>
            <p>
                At FurniHaven, we bring craftsmanship and creativity into every piece we design.
                From cozy sofas to elegant tables, our furniture blends modern aesthetics with durable
                materials to make your home more comfortable and stylish. As a valued member, you'll
                get early access to new collections and member-only deals.
            </p>
        </div>
    </section>

    <!-- PRODUCTS SECTION -->
    <section id="products" class="products">
    <div class="container">
        <h2>Available Products</h2>

        <div class="product-grid">
            @forelse ($products as $product)
                <div class="product-card">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <img src="https://via.placeholder.com/300x200?text=No+Image" alt="No image">
                    @endif

                    <h3>{{ $product->name }}</h3>
                    <p>₱{{ number_format($product->price, 2) }}</p>
                    <p style="font-size: 14px; color: #555;">{{ $product->description }}</p>
                    <p style="font-size: 14px; color: #555;">Stocks: {{ $product->stock }}</p>

                    <!-- ✅ Add to Cart & Buy Now Buttons -->
                    <div class="product-buttons">
                        <a href="{{ route('cart.add', $product->id) }}" class="btn btn-add-cart">Add to Cart</a>
                        <a href="{{ route('checkout.index') }}" class="btn btn-buy-now">Buy Now</a>
                    </div>
                </div>
            @empty
                <p style="text-align:center; color:#777;">No products available yet. Please check back soon!</p>
            @endforelse
        </div>
    </div>
</section>


    <!-- CONTACT SECTION -->
    <section id="contact" class="contact">
        <div class="container">
            <h2>Get in Touch</h2>
            <p>We'd love to hear from you! Reach out for inquiries, support, or to book a showroom visit.</p>
            <a href="mailto:info@furnihaven.com" class="btn btn-primary">Contact Us</a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <p>&copy; {{ date('Y') }} FurniHaven. All Rights Reserved.</p>
    </footer>

</body>
</html>
