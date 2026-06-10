<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
</head>
<body>
    <h2>Add New Product</h2>
    
    <!-- لاحظ إضافة enctype لكي يسمح برفع الصور -->
    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <label>Select Category:</label><br>
        <select name="category_id" required>
            <option value="">-- Choose Category --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->title }}</option>
            @endforeach
        </select><br><br>

        <label>Product Title:</label><br>
        <input type="text" name="title" required><br><br>

        <label>Price ($):</label><br>
        <input type="number" step="0.01" name="price" required><br><br>

        <label>Quantity:</label><br>
        <input type="number" name="quantity" required><br><br>

        <label>Keywords:</label><br>
        <input type="text" name="keywords"><br><br>

        <label>Description:</label><br>
        <textarea name="descriptionRows" rows="4"></textarea><br><br>

        <label>Status:</label><br>
        <select name="status">
            <option value="True">True</option>
            <option value="False">False</option>
        </select><br><br>

        <!-- --- هذا هو الكود الذي سألت عنه، مكانه هنا قبل زر الحفظ --- -->
        <label>Product Image:</label><br>
        <input type="file" name="image" required><br><br>
        <!-- -------------------------------------------------------- -->

        <button type="submit">Save Product</button>
    </form>
</body>
</html>