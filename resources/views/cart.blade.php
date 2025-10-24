<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart | Gift Box</title>
  <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    /* Minimal cart style for clarity (you can keep your own cart.css) */
    body {
      font-family: 'Poppins', sans-serif;
      background: #f4f4f4;
      margin: 0;
      padding: 0;
    }
    .header {
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      padding: 20px;
    }
    .header-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      max-width: 1200px;
      margin: 0 auto;
    }
    .btn {
      text-decoration: none;
      background: #4f46e5;
      color: #fff;
      padding: 8px 16px;
      border-radius: 6px;
      transition: background 0.3s;
    }
    .btn:hover { background: #b8854c; }
    .cart-container {
      max-width: 1200px;
      margin: 40px auto;
      background: #fff;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .cart-table {
      width: 100%;
      border-collapse: collapse;
    }
    .cart-table th, .cart-table td {
      padding: 15px;
      border-bottom: 1px solid #ddd;
      text-align: center;
    }
    .cart-table th {
      background: #f9f9f9;
      color: #333;
      font-weight: 600;
    }
    .cart-img {
      width: 80px;
      height: 80px;
      border-radius: 8px;
      object-fit: cover;
    }
    .qty-input {
      width: 60px;
      padding: 5px;
      text-align: center;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    .btn-danger {
      background: #ff4b5c;
      color: #fff;
      padding: 6px 12px;
      border-radius: 5px;
      text-decoration: none;
    }
    .btn-danger:hover { background: #d43f4e; }
    .cart-summary {
      margin-top: 30px;
      text-align: right;
      font-size: 18px;
    }
    .empty-cart {
      text-align: center;
      padding: 60px 0;
    }
  </style>
</head>
<body>

<header class="header">
  <div class="container header-content">
    <h1>🛍 Your Cart</h1>
    <a href="{{ route('dashboard') }}" class="btn back-btn">← Back to Shop</a>
  </div>
</header>

<main class="cart-container">
  @if(session('cart') && count(session('cart')) > 0)
    @php $total = 0; @endphp
    <div class="cart-table-wrapper">
      <table class="cart-table">
        <thead>
          <tr>
            <th>Product</th>
            <th>Name</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
            <th></th>
          </tr>
        </thead>
        <tbody id="cart-body">
          @foreach($cart as $id => $item)
            @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
            <tr data-id="{{ $id }}">
              <td><img src="{{ asset('storage/'.$item['image']) }}" class="cart-img"></td>
              <td>{{ $item['name'] }}</td>
              <td>₱{{ number_format($item['price'], 2) }}</td>
              <td>
                <input 
                  type="number" 
                  name="quantity" 
                  value="{{ $item['quantity'] }}" 
                  min="1" 
                  class="qty-input"
                  data-id="{{ $id }}">
              </td>
              <td class="item-total">₱{{ number_format($subtotal, 2) }}</td>
              <td><a href="{{ route('cart.remove', $id) }}" class="btn btn-danger">Remove</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="cart-summary">
      <h3>Total: <span id="cart-total">₱{{ number_format($total, 2) }}</span></h3>
      <a href="{{ route('checkout.index') }}" class="btn btn-primary">Proceed to Checkout</a>
    </div>
  @else
    <div class="empty-cart">
      <p>Your cart is empty</p>
      <a href="{{ route('dashboard') }}" class="btn btn-primary">Shop Now</a>
    </div>
  @endif
</main>

<!-- ✅ AJAX Script for Auto Update -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const qtyInputs = document.querySelectorAll('.qty-input');
  const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  qtyInputs.forEach(input => {
    input.addEventListener('change', function() {
      const productId = this.dataset.id;
      const newQty = parseInt(this.value);

      // Prevent invalid quantities
      if (newQty < 1) {
        this.value = 1;
        return;
      }

      fetch(`/cart/update/${productId}`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ quantity: newQty })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Update item total and cart total dynamically
          const row = document.querySelector(`tr[data-id="${productId}"]`);
          const priceText = row.querySelector('td:nth-child(3)').textContent.replace('₱', '').replace(',', '');
          const newTotal = (parseFloat(priceText) * newQty).toFixed(2);
          row.querySelector('.item-total').textContent = `₱${newTotal}`;

          // Update cart total
          let total = 0;
          document.querySelectorAll('.item-total').forEach(td => {
            total += parseFloat(td.textContent.replace('₱', '').replace(',', ''));
          });
          document.getElementById('cart-total').textContent = `₱${total.toFixed(2)}`;
        }
      })
      .catch(err => console.error('Error:', err));
    });
  });
});
</script>

</body>
</html>
