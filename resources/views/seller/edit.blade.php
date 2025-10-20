<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Product</title>
  <!-- Link the separate CSS file -->
  <link rel="stylesheet" href="{{ asset('css/edit_product.css') }}">
</head>
<body>

  <main class="main-content">
    <form class="edit-form" method="POST" action="{{ route('seller.update', $product->id) }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <h2>Edit Product</h2>

      @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
      @endif

      <input type="text" name="name" value="{{ $product->name }}" placeholder="Product Name" required>
      <input type="number" name="price" value="{{ $product->price }}" placeholder="Price" step="0.01" required>
      <input type="number" name="stock" value="{{ $product->stock }}" placeholder="Stock" required>
      <textarea name="description" rows="4" placeholder="Description">{{ $product->description }}</textarea>

      <select name="category_id" required>
          <option value="">Select Category</option>
          @foreach($categories as $category)
              <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                  {{ $category->name }}
              </option>
          @endforeach
      </select>

      <input type="file" name="image" id="imageInput" accept="image/*">
      @if($product->image)
          <img id="preview" src="{{ asset('storage/' . $product->image) }}" style="max-width:150px; margin-top:10px; border-radius:8px;">
      @else
          <img id="preview" style="max-width:150px; margin-top:10px; display:none; border-radius:8px;">
      @endif

      <button type="submit">Update Product</button>
    </form>
  </main>

  <!-- IMAGE PREVIEW SCRIPT -->
  <script>
    document.getElementById('imageInput').addEventListener('change', function(e) {
      const file = e.target.files[0];
      const preview = document.getElementById('preview');
      if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
      }
    });
  </script>

</body>
</html>
