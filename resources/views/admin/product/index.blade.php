<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Products</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 10px; background: #28a745; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Products List</h2>
    
    <a href="/admin/product/create" class="btn">+ Add New Product</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Category ID</th>
                <th>Product Title</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Status</th>
                <th>Image</th>
                <th>Action</th> </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->category->title ?? 'No Category' }}</td>
                <td>{{ $product->title }}</td>
                <td>${{ $product->price }}</td>
                <td>{{ $product->quantity }}</td>
                <td>{{ $product->status }}</td>
                <td>
                    <img src="{{ asset('uploads/products/' . $product->image) }}" width="70" alt="Product Image">
                </td>
                <td>
                    <a href="/admin/product/edit/{{ $product->id }}" style="padding: 5px 10px; background: blue; color: white; text-decoration: none; border-radius: 4px; margin-right: 5px;">Edit</a>
                    <a href="/admin/product/delete/{{ $product->id }}" style="padding: 5px 10px; background: red; color: white; text-decoration: none; border-radius: 4px;">Delete</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>