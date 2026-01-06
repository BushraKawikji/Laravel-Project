<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Product Details</title>
</head>

<body>

    <h2>{{ $product['name'] }}</h2>
    <p>Price: ${{ $product['price'] }}</p>

    <a href="{{ url('/products') }}">Back</a>

</body>

</html>
