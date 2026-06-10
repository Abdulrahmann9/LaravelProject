<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Category</title>
</head>
<body>
    <h2>Add New Category</h2>
    
    <form action="{{ route('category.store') }}" method="POST">
        @csrf
        <label>Title:</label><br>
        <input type="text" name="title" required><br><br>

        <label>Keywords:</label><br>
        <input type="text" name="keywords"><br><br>

        <label>Description:</label><br>
        <input type="text" name="description"><br><br>

        <label>Status:</label><br>
        <select name="status">
            <option value="True">True</option>
            <option value="False">False</option>
        </select><br><br>

        <button type="submit">Save Category</button>
    </form>
</body>
</html>