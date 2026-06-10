<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GYM WEAR - Your Cart</title>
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
        
        .container { max-width: 1000px; margin: 50px auto; padding: 30px; background: #111; border-radius: 12px; border: 1px solid #222; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        h2 { font-family: 'Teko', sans-serif; font-size: 3rem; color: #fff; border-left: 5px solid #ff3c00; padding-left: 15px; margin-top: 0; text-transform: uppercase; letter-spacing: 2px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 30px; background-color: #141414; border-radius: 8px; overflow: hidden; }
        th, td { padding: 15px; text-align: center; border-bottom: 1px solid #222; }
        th { background-color: #1a1a1a; color: #ff3c00; font-family: 'Teko', sans-serif; font-size: 1.5rem; letter-spacing: 1px; text-transform: uppercase; }
        td { color: #ddd; }
        .product-img { width: 70px; height: 70px; object-fit: cover; border-radius: 6px; border: 1px solid #333; }
        .grand-total { text-align: right; margin-top: 30px; font-size: 2.5rem; font-family: 'Teko', sans-serif; color: #fff; letter-spacing: 1px; }
        .grand-total span { color: #ff3c00; text-shadow: 0 0 10px rgba(255, 60, 0, 0.3); }
        
        .btn-checkout { display: inline-block; margin-top: 20px; padding: 12px 35px; background-color: #ff3c00; color: #000; text-decoration: none; border-radius: 6px; font-size: 16px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; transition: all 0.3s ease; border: none; cursor: pointer; }
        .btn-checkout:hover { background-color: #fff; box-shadow: 0 0 20px rgba(255, 60, 0, 0.4); }
        .btn-delete { color: #ff3c00; text-decoration: none; font-weight: bold; font-size: 18px; transition: color 0.3s ease; }
        .btn-delete:hover { color: #fff; text-shadow: 0 0 8px #ff3c00; }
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
        <h2>Your Shopping Cart</h2>
        
        @if($cartItems->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Remove</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp
                    @foreach($cartItems as $item)
                        @php 
                            $subtotal = $item->price * $item->quantity; 
                            $grandTotal += $subtotal;
                        @endphp
                        <tr>
                            <td>
                                @if($item->product->image)
                                    <img src="{{ asset('uploads/products/' . $item->product->image) }}" class="product-img">
                                @endif
                            </td>
                            <td style="font-weight: bold; text-transform: uppercase;">{{ $item->product->title }}</td>
                            <td>${{ $item->price }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td style="color: #fff; font-weight: bold;">${{ $subtotal }}</td>
                            <td>
                                <a href="/cart/delete/{{ $item->id }}" class="btn-delete">X</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="grand-total">
                Grand Total: <span>${{ $grandTotal }}</span>
            </div>
            
            <div style="text-align: right;">
                <a href="/checkout" class="btn-checkout">Proceed to Checkout</a>
            </div>
        @else
            <p style="text-align: center; font-size: 1.2rem; margin-top: 50px; color: #aaa;">Your gear bag is empty.</p>
        @endif
    </div>

</body>
</html>