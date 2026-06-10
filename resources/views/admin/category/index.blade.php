<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Categories</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Categories List</h2>
    
    <!-- زر للذهاب لصفحة الإضافة -->
    <a href="/admin/category/create" style="padding: 10px; background: blue; color: white; text-decoration: none;">+ Add New Category</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Title</th>
                <th>Description</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <!-- حلقة تكرار لعرض كل الفئات من قاعدة البيانات -->
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->title }}</td>
                <td>{{ $category->description }}</td>
                <td>{{ $category->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>