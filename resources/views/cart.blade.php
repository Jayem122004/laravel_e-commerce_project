<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart | FurniHaven</title>
  <link rel="stylesheet" href="{{ asset('css/cart.css') }}"> <!-- ✅ New CSS file -->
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
        <tbody>
          @php $total = 0; @endphp
          @foreach($cart as $id => $item)
            @php $total += $item['price'] * $item['quantity']; @endphp
            <tr>
              <td><img src="{{ asset('storage/'.$item['image']) }}" class="cart-img"></td>
              <td>{{ $item['name'] }}</td>
              <td>₱{{ number_format($item['price'], 2) }}</td>
              <td>
                <form action="{{ route('cart.update', $id) }}" method="POST" class="qty-form">
                  @csrf
                  <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="qty-input">
                  <button type="submit" class="btn update-btn">Update</button>
                </form>
              </td>
              <td>₱{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
              <td><a href="{{ route('cart.remove', $id) }}" class="btn btn-danger">Remove</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="cart-summary">
      <h3>Total: <span>₱{{ number_format($total, 2) }}</span></h3>
      <a href="{{ route('checkout.index') }}" class="btn btn-primary">Proceed to Checkout</a>
    </div>
  @else
    <div class="empty-cart">
      <p>Your cart is empty 😢</p>
      <a href="{{ route('dashboard') }}" class="btn btn-primary">Shop Now</a>
    </div>
  @endif
</main>

</body>
</html>
