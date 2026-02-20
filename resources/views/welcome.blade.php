<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Pairings</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <h1>Your Product Guide</h1>

    <div class="product-container">
        @foreach($products as $product)
       <div class="product-card">
    <div class="product-name">{{ $product['name'] }}</div>
    
    <div class="arrow-sign">→</div>
    
    <div class="product-price">₱{{ number_format($product['price'], 2) }}</div>
    
    <div class="equals-box">=</div>
    
    <div class="product-status">
        This item is currently available with <strong>{{ $product['stock'] }} units</strong> in stock.
    </div>
</div>
        @endforeach
    </div>

</body>
</html>
