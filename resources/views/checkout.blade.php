<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GYM WEAR - Checkout</title>
    <link href="https://fonts.googleapis.com/css2?family=Teko:wght@500;700&family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #0a0a0a; margin: 0; padding: 20px; color: #f4f4f4; }
        .container { max-width: 600px; margin: 40px auto; background: #111; padding: 40px; border-radius: 12px; border: 1px solid #222; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        h2 { font-family: 'Teko', sans-serif; font-size: 3rem; color: #fff; border-left: 5px solid #ff3c00; padding-left: 15px; margin-top: 0; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 30px; }
        label { font-weight: bold; display: block; margin-top: 20px; text-transform: uppercase; font-size: 13px; letter-spacing: 1px; color: #aaa; }
        input, textarea { width: 100%; padding: 12px; margin-top: 8px; background: #141414; border: 1px solid #333; border-radius: 6px; box-sizing: border-box; font-size: 15px; color: #fff; transition: border-color 0.3s; }
        input:focus, textarea:focus { border-color: #ff3c00; outline: none; }
        .total-box { background: linear-gradient(135deg, #1a1a1a 0%, #222 100%); padding: 20px; text-align: center; font-size: 24px; font-family: 'Teko', sans-serif; font-weight: bold; margin-top: 30px; border-radius: 6px; border: 1px solid #333; letter-spacing: 1px; }
        .total-box span { color: #ff3c00; }
        .btn-place-order { display: block; width: 100%; padding: 15px; background-color: #ff3c00; color: #000; border: none; font-size: 18px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; border-radius: 6px; margin-top: 30px; cursor: pointer; transition: all 0.3s ease; }
        .btn-place-order:hover { background-color: #fff; box-shadow: 0 0 20px rgba(255, 60, 0, 0.4); }
        .back-link { display: inline-block; margin-top: 20px; color: #aaa; text-decoration: none; font-size: 14px; transition: color 0.3s; }
        .back-link:hover { color: #ff3c00; }
    </style>
</head>
<body>

    <div class="container">
        <h2>Secure Checkout</h2>
        
        <form action="{{ route('checkout.place') }}" method="POST">
            @csrf
            
            <label>Full Name:</label>
            <input type="text" name="name" required placeholder="Enter your full name">

            <label>Phone Number:</label>
            <input type="text" name="phone" required placeholder="Enter your phone number">

            <label>Delivery Address:</label>
            <textarea name="address" rows="3" required placeholder="City, District, Street..."></textarea>

            <div class="total-box">
                Total Amount to Pay: <span>${{ $grandTotal }}</span>
            </div>
            
            <input type="hidden" name="total_price" value="{{ $grandTotal }}">

            <button type="submit" class="btn-place-order">Confirm & Place Order</button>
        </form>
        
        <a href="/cart" class="back-link">← Back to Gear Bag</a>
    </div>

</body>
</html>