<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
</head>
<body>
    <h2>Edit Product</h2>
    
    <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <label>Select Category:</label><br>
        <select name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $category->id == $product->category_id ? 'selected' : '' }}>
                    {{ $category->title }}
                </option>
            @endforeach
        </select><br><br>

        <label>Product Title:</label><br>
        <input type="text" name="title" value="{{ $product->title }}" required><br><br>

        <label>Price ($):</label><br>
        <input type="number" step="0.01" name="price" value="{{ $product->price }}" required><br><br>

        <label>Quantity:</label><br>
        <input type="number" name="quantity" value="{{ $product->quantity }}" required><br><br>

        <label>Keywords:</label><br>
        <input type="text" name="keywords" value="{{ $product->keywords }}"><br><br>

        <label>Description:</label><br>
        <textarea name="description" rows="4">{{ $product->description }}</textarea><br><br>

        <label>Status:</label><br>
        <select name="status">
            <option value="True" {{ $product->status == 'True' ? 'selected' : '' }}>True</option>
            <option value="False" {{ $product->status == 'False' ? 'selected' : '' }}>False</option>
        </select><br><br>

        <label>Current Image:</label><br>
        <img src="{{ asset('uploads/products/' . $product->image) }}" width="70"><br>
        <label>Change Image (Optional):</label><br>
        <input type="file" name="image"><br><br>

        <button type="submit">Update Product</button>
    </form>
</body>
</html>