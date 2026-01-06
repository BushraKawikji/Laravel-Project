<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>

    @foreach ($products as $item)
        <p>
            name: {{ $item['name'] }} <br>
            price: {{ $item['price'] }}
            <a href="{{ url('products/' . $item['name']) }}">View Details</a>
            <hr>
        </p>
    @endforeach
</body>

</html>
