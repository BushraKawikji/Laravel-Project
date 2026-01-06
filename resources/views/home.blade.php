<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
</head>

<body>
    <h1>{{ $title }}</h1>
    <h2>{{ $message }}</h2>
    <a href="{{ url('about') }}">About</a>
    <a href="{{ url('contact') }}">Contact</a>
</body>

</html>
