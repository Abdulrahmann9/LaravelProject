<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->title }} - Gym Wear</title>
    <link href="https://fonts.googleapis.com/css2?family=Teko:wght@500;700&family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; margin: 0; padding: 0; background-color: #0a0a0a; color: #f4f4f4; }
        header { background: linear-gradient(135deg, #111 0%, #000 100%); padding: 40px 20px; text-align: center; border-bottom: 3px solid #ff3c00; box-shadow: 0 5px 20px rgba(255, 60, 0, 0.1); }
        header h1 { margin: 0; font-size: 4rem; font-family: 'Teko', sans-serif; color: #fff; text-transform: uppercase; letter-spacing: 5px; text-shadow: 0 0 15px rgba(255, 60, 0, 0.5); }
        header h1 span { color: #ff3c00; }
        nav { background-color: #141414; padding: 15px; text-align: center; position: sticky; top: 0; z-index: 100; border-bottom: 1px solid #222; }
        nav a { color: #aaa; margin: 0 20px; text-decoration: none; font-weight: 500; text-transform: uppercase; letter-spacing: 1px; font-size: 14px; transition: color 0.3s ease; }
        nav a:hover { color: #fff; }
        .cart-link { color: #ff3c00 !important; font-weight: 700; border: 1px solid #ff3c00; padding: 6px 18px; border-radius: 25px; }
        
        .container { max-width: 1000px; margin: 50px auto; padding: 40px; background: #111; border-radius: 12px; display: flex; gap: 50px; border: 1px solid #222; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .product-image { flex: 1; text-align: center; }
        .product-image img { max-width: 100%; height: 450px; object-fit: cover; border-radius: 8px; border: 1px solid #333; }
        
        .product-info { flex: 1; }
        .product-info h2 { font-family: 'Teko', sans-serif; font-size: 3.5rem; margin: 0 0 10px 0; text-transform: uppercase; letter-spacing: 1px; color: #fff; }
        .price { color: #ff3c00; font-size: 3rem; font-family: 'Teko', sans-serif; margin: 20px 0; text-shadow: 0 0 10px rgba(255, 60, 0, 0.2); }
        .status { margin-bottom: 25px; font-weight: bold; text-transform: uppercase; font-size: 14px; letter-spacing: 1px; color: {{ $product->status == 'True' ? '#28a745' : '#dc3545' }}; }
        .description { line-height: 1.7; color: #ccc; margin-bottom: 30px; font-size: 15px; }
        
        h3 { font-family: 'Teko', sans-serif; font-size: 1.8rem; text-transform: uppercase; margin-bottom: 10px; color: #fff; letter-spacing: 1px; }
        .btn-cart { display: inline-block; padding: 14px 35px; background-color: #ff3c00; color: #000; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; border-radius: 6px; font-size: 16px; border: none; cursor: pointer; transition: all 0.3s ease; }
        .btn-cart:hover { background-color: #fff; box-shadow: 0 0 20px rgba(255, 60, 0, 0.4); }
    </style>
</head>
<body>

    <header>
        <h1>GYM <span>WEAR</span></h1>
    </header>

    <nav>
        <a href="/">Home</a>
        @foreach($categories as $category)
            <a href="#">{{ $category->title }}</a>
        @endforeach
        <a href="/cart" class="cart-link">CART 🛒</a>
    </nav>

    <div class="container">
        <div class="product-image">
            @if($product->image)
                <img src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->title }}">
            @else
                <img src="https://via.placeholder.com/500x450/1a1a1a/ff3c00?text=NO+IMAGE" alt="No Image">
            @endif
        </div>
        
        <div class="product-info">
            <h2>{{ $product->title }}</h2>
            <div class="price">${{ $product->price }}</div>
            <div class="status">
                Availability: {{ $product->status == 'True' ? 'In Stock' : 'Out of Stock' }}
            </div>
            
            <h3>Gear Overview:</h3>
            <div class="description">
                {{ $product->description ?? 'No description available for this premium gear.' }}
            </div>
            
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <label for="quantity" style="font-weight: bold; margin-right: 10px; text-transform: uppercase; font-size: 14px;">Quantity:</label>
                <input type="number" name="quantity" value="1" min="1" max="{{ $product->quantity }}" style="width: 60px; padding: 10px; background: #141414; border: 1px solid #333; color: #fff; border-radius: 4px; margin-right: 20px; font-weight: bold; text-align: center;" required>
                <button type="submit" class="btn-cart">Add to Bag</button>
            </form>
        </div>
    </div>

</body>
</html>