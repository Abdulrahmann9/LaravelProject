<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GYM WEAR - Unleash Your Power</title>
    <link href="https://fonts.googleapis.com/css2?family=Teko:wght@500;700&family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    
    <style>
        /* الألوان والخلفية العامة */
        body { font-family: 'Poppins', sans-serif; margin: 0; padding: 0; background-color: #0a0a0a; color: #f4f4f4; }
        
        /* ترويسة الموقع (الهيدر) */
        header { background: linear-gradient(135deg, #111 0%, #000 100%); padding: 40px 20px; text-align: center; border-bottom: 3px solid #ff3c00; box-shadow: 0 5px 20px rgba(255, 60, 0, 0.1); }
        header h1 { margin: 0; font-size: 4rem; font-family: 'Teko', sans-serif; color: #fff; text-transform: uppercase; letter-spacing: 5px; text-shadow: 0 0 15px rgba(255, 60, 0, 0.5); }
        header h1 span { color: #ff3c00; }

        /* شريط التنقل */
        nav { background-color: #141414; padding: 15px; text-align: center; position: sticky; top: 0; z-index: 100; border-bottom: 1px solid #222; }
        nav a { color: #aaa; margin: 0 20px; text-decoration: none; font-weight: 500; text-transform: uppercase; letter-spacing: 1px; font-size: 14px; transition: color 0.3s ease; }
        nav a:hover { color: #fff; text-shadow: 0 0 8px rgba(255, 255, 255, 0.5); }
        
        /* زر السلة المميز */
        .cart-link { color: #ff3c00 !important; font-weight: 700; border: 1px solid #ff3c00; padding: 6px 18px; border-radius: 25px; transition: all 0.3s ease; }
        .cart-link:hover { background-color: #ff3c00; color: #000 !important; box-shadow: 0 0 15px rgba(255, 60, 0, 0.6); }

        /* منطقة المنتجات */
        .container { max-width: 1200px; margin: 50px auto; padding: 0 20px; }
        h2 { font-family: 'Teko', sans-serif; font-size: 3rem; color: #fff; border-left: 5px solid #ff3c00; padding-left: 15px; margin-bottom: 40px; text-transform: uppercase; letter-spacing: 2px; }

        /* شبكة المنتجات المبتكرة */
        .products-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 30px; justify-items: center; }
        
        /* كرت المنتج */
        .product-card { background: #111; width: 100%; max-width: 300px; border-radius: 12px; overflow: hidden; border: 1px solid #222; transition: all 0.4s ease; position: relative; }
        .product-card:hover { transform: translateY(-10px); border-color: #ff3c00; box-shadow: 0 15px 30px rgba(255, 60, 0, 0.15); }
        
        .product-card img { width: 100%; height: 280px; object-fit: cover; border-bottom: 2px solid #222; transition: all 0.4s ease; }
        .product-card:hover img { border-bottom-color: #ff3c00; filter: brightness(1.1); }
        
        .product-info { padding: 25px 20px; text-align: center; }
        .product-title { font-size: 1.2rem; font-weight: 700; margin: 0 0 10px 0; color: #fff; text-transform: uppercase; letter-spacing: 1px; }
        .product-price { color: #ff3c00; font-size: 2rem; font-family: 'Teko', sans-serif; margin-bottom: 20px; text-shadow: 0 0 10px rgba(255, 60, 0, 0.2); }
        
        /* زر التفاصيل */
        .btn-buy { display: block; padding: 12px 0; background: transparent; color: #fff; text-decoration: none; border-radius: 6px; font-size: 14px; font-weight: 700; text-transform: uppercase; border: 2px solid #ff3c00; transition: all 0.3s ease; letter-spacing: 1px; }
        .btn-buy:hover { background: #ff3c00; color: #000; box-shadow: 0 0 20px rgba(255, 60, 0, 0.4); }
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
        <h2>New Arrivals</h2>
        
        <div class="products-grid">
            @foreach($products as $product)
                <div class="product-card">
                    @if($product->image)
                        <img src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->title }}">
                    @else
                        <img src="https://via.placeholder.com/300x280/1a1a1a/ff3c00?text=NO+IMAGE" alt="No Image">
                    @endif
                    
                    <div class="product-info">
                        <div class="product-title">{{ $product->title }}</div>
                        <div class="product-price">${{ $product->price }}</div>
                        <a href="/product/{{ $product->id }}" class="btn-buy">View Gear</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>