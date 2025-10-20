<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Seller Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/seller.css') }}">
</head>
<body>

  <!-- HEADER NAV -->
  <header class="header">
    <div class="logo">Seller Dashboard</div>
    <nav class="navbar">
      <a href="#dashboard" class="active">Dashboard</a>
      <a href="#products">Products</a>
      <a href="#add">Add Product</a>
      <a href="#orders">Orders</a>
      <a href="#settings">Settings</a>
    </nav>
    <div class="auth-area">
      <form action="{{ route('logout') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="btn-logout">Logout</button>
      </form>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main class="main-content">

    <!-- DASHBOARD SECTION -->
    <section id="dashboard" class="section">
      <h1>Welcome, {{ Auth::user()->name ?? 'Seller' }} </h1>
      <p>Manage your store and track your performance here.</p>

      <div class="dashboard-overview">
        <div class="card">
          <h3>Total Products</h3>
          <p>{{ $products->count() }}</p>
        </div>
        <div class="card">
          <h3>Orders Today</h3>
          <p>{{ $totalOrders }}</p>
        </div>
        <div class="card">
          <h3>Earnings</h3>
          <p>₱{{ number_format($totalEarnings, 2) }}</p>
        </div>
        <div class="card">
          <h3>Status</h3>
          <p class="status-active">Active</p>
        </div>
      </div>
    </section>

    <!-- PRODUCTS SECTION -->
    <section id="products" class="section">
      <h2>My Products</h2>

      @if(session('success'))
          <div class="alert success">{{ session('success') }}</div>
      @endif

      @if($products->count() > 0)
      <table>
        <thead>
          <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Description</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($products as $product)
          <tr>
            <td>
              @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" 
                     alt="{{ $product->name }}" 
                     width="60" 
                     style="border-radius:6px;">
              @else
                <em>No image</em>
              @endif
            </td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category ? $product->category->name : 'Uncategorized' }}</td>
            <td>₱{{ number_format($product->price, 2) }}</td>
            <td>{{ $product->stock }}</td>
            <td>{{ $product->description }}</td>
            <td>
              <a href="{{ route('seller.edit', $product->id) }}" class="btn-edit">Edit</a>
              <form action="{{ route('seller.destroy', $product->id) }}" method="POST" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-delete" onclick="return confirm('Delete this product?')">Delete</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
      @else
        <p>No products yet. Add your first product below.</p>
      @endif
    </section>

    <!-- ADD PRODUCT SECTION -->
    <section id="add" class="section">
      <h2>Add New Product</h2>

      @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
      @endif

      <form class="add-form" method="POST" action="{{ route('seller.add') }}" enctype="multipart/form-data">
        @csrf
        <input type="text" name="name" placeholder="Product Name" required>
        <input type="number" name="price" placeholder="Price" step="0.01" required>
        <input type="number" name="stock" placeholder="Stock" required>
        <textarea name="description" placeholder="Description" rows="4"></textarea>

        <!-- Category Dropdown -->
        <select name="category_id" required>
            <option value="">Select Category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <input type="file" name="image" id="imageInput" accept="image/*">
        <img id="preview" style="max-width:150px; margin-top:10px; display:none; border-radius:8px;">

        <button type="submit" class="btn-primary">Add Product</button>
      </form>
    </section>

    <!-- ORDERS SECTION -->
    <section id="orders" class="section">
      <h2>Orders</h2>

      @if($orders->count() > 0)
        @foreach($orders as $order)
          <div class="card">
              <h3>Order #{{ $order->id }}</h3>
              <p>Product ID: {{ $order->product_id }}</p>
              <p>Status: <span class="status-active">{{ $order->status }}</span></p>
              <p>Total: ₱{{ number_format($order->total, 2) }}</p>
              <p>Payment: {{ strtoupper($order->payment_method) }}</p>
          </div>
        @endforeach
      @else
        <p>No orders yet.</p>
      @endif
    </section>

    <!-- SETTINGS SECTION -->
    <section id="settings" class="section">
      <h2>Settings</h2>
      <p>Update your profile or store preferences here.</p>
      <button class="btn-primary">Edit Profile</button>
    </section>

  </main>

  <footer class="footer">
    <p>© {{ date('Y') }} Seller Dashboard | All rights reserved</p>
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
