<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Gift Box</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

  <!-- Tailwind Configuration -->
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
        }
      }
    }
  </script>

  <!-- Custom Styles -->
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #E0BBE4;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
  </style>
</head>
<body class="text-text-dark">

  <!-- HEADER -->
  <header class="bg-white/90 backdrop-blur-md shadow-md sticky top-0 z-50">
    <div class="container mx-auto flex justify-between items-center px-6 py-4 max-w-7xl">
      
      <!-- Logo -->
      <h1 class="text-3xl font-serif font-bold text-rose-blush tracking-wide">Gift Box</h1>

      <!-- Nav Links -->
      <nav class="flex items-center space-x-4">
        @if (Route::has('login'))
          @auth
            <a href="{{ url('/dashboard') }}" 
              class="bg-rose-blush text-white px-5 py-2 rounded-lg font-semibold text-sm shadow-md hover:bg-rose-blush/80 transition duration-300">
              Dashboard
            </a>
          @else
            <a href="{{ route('login') }}" 
              class="text-text-dark font-medium text-sm hover:text-rose-blush transition duration-300">
              Login
            </a>
            <a href="{{ route('register') }}" 
              class="bg-rose-blush text-white px-5 py-2 rounded-lg font-semibold text-sm shadow-md hover:bg-rose-blush/80 transition duration-300">
              Sign Up
            </a>
          @endauth
        @endif
      </nav>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main class="flex-grow flex items-center justify-center px-4 py-20">
    <div class="max-w-3xl text-center bg-white/90 rounded-3xl shadow-2xl p-10 backdrop-blur-sm">
      <h2 class="text-3xl md:text-4xl font-serif font-bold mb-6 text-rose-blush">Unbox Happiness</h2>
      <p class="text-lg md:text-xl text-text-dark mb-10 font-light">
        Discover happiness, love, and memories — all inside a special box curated just for you.
      </p>
      <a href="{{ route('register') }}" 
        class="inline-block bg-rose-blush text-white text-lg font-semibold px-10 py-4 rounded-full shadow-lg hover:shadow-2xl hover:scale-105 transition duration-500 transform">
        Shop Now
      </a>
    </div>
  </main>

  <!-- FOOTER -->
  <footer class="bg-text-dark py-6 text-center mt-auto">
    <p class="text-sm text-soft-pink font-light">
      &copy; {{ date('Y') }} Gift Box. All Rights Reserved.
    </p>
  </footer>

</body>
</html>
