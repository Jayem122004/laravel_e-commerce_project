<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FurniHaven | Furniture Shop</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- HEADER -->
    <header class="header">
        <div class="container">
            <h1 class="logo">🪑 FurniHaven</h1>
            <nav class="navbar">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#products">Products</a>
                <a href="#contact">Contact</a>
                
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-dashboard">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-login">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-register">Sign Up</a>
                    @endauth
                @endif
            </nav>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section id="home" class="hero">
        <div class="overlay">
            <div class="hero-content">
                <h2>Transform Your Space with Comfort & Style</h2>
                <p>Discover modern furniture that fits your home perfectly.</p>
                <a href="{{ route('register') }}" class="btn btn-primary">Shop Now</a>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section id="about" class="about">
        <div class="container">
            <h2>About FurniHaven</h2>
            <p>At FurniHaven, we bring craftsmanship and creativity into every piece we design. From cozy sofas to elegant tables, our furniture blends modern aesthetics with durable materials to make your home more comfortable and stylish.</p>
        </div>
    </section>

    <!-- PRODUCTS SECTION -->
    <section id="products" class="products">
        <div class="container">
            <h2>Featured Furniture</h2>
            <div class="product-grid">
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1616628188405-d069cde8d6ed?auto=format&fit=crop&w=800&q=80" alt="Sofa">
                    <h3>Modern Sofa</h3>
                    <p>$399</p>
                </div>
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=800&q=80" alt="Table">
                    <h3>Wooden Dining Table</h3>
                    <p>$549</p>
                </div>
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1598300053329-f9b8e6f05d22?auto=format&fit=crop&w=800&q=80" alt="Chair">
                    <h3>Luxury Lounge Chair</h3>
                    <p>$249</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section id="contact" class="contact">
        <div class="container">
            <h2>Get in Touch</h2>
            <p>We’d love to hear from you! Reach out for inquiries or visit our showroom.</p>
            <a href="mailto:info@furhihaven.com" class="btn btn-primary">Contact Us</a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <p>&copy; {{ date('Y') }} FurniHaven. All Rights Reserved.</p>
    </footer>

</body>
</html>
