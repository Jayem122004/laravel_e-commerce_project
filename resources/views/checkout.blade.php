<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout | FurniHaven</title>
  <link rel="stylesheet" href="{{ asset('css/checkout.css') }}"> <!-- ✅ New CSS file -->
</head>
<body>

<header class="header">
  <div class="container header-content">
    <h1>🧾 Checkout</h1>
    <a href="{{ route('cart.index') }}" class="btn back-btn">← Back to Cart</a>
  </div>
</header>

<main class="checkout-container">
  <section class="checkout-card">
    <h2>Shipping Details</h2>

    <form action="{{ route('checkout.store') }}" method="POST" class="checkout-form">
      @csrf

      <label for="address">Shipping Address:</label>
      <input type="text" name="address" id="address" placeholder="Enter your complete shipping address" required>

      <h3>Order Summary</h3>
      <ul class="order-summary">
        @php $total = 0; @endphp
        @foreach($cart as $item)
          @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
          <li>
            <span>{{ $item['name'] }} (x{{ $item['quantity'] }})</span>
            <span>₱{{ number_format($subtotal, 2) }}</span>
          </li>
        @endforeach
      </ul>

      <h3>Payment Method</h3>
      <div class="payment-methods">
          <label>
              <input type="radio" name="payment_method" value="cod" checked>
              Cash on Delivery (COD)
              <input type="radio" name="payment_method" value="paypal" checked>
              aypal
          </label>
      </div>


      <div class="checkout-total">
        <h4>Total: <span>₱{{ number_format($total, 2) }}</span></h4>
      </div>

      <button type="submit" class="btn btn-primary">Confirm Order</button>
    </form>
  </section>
</main>

</body>
</html>
