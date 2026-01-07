<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
</head>

<body>
    <h2>{{ $title }}</h2>
    <form action="{{ route('contact.contact.store') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="name"><br>
        <input type="email" name="email" placeholder="email"><br>
        <input type="text" name="message" placeholder="message"><br>
        <button type="submit">Send</button>
    </form>
</body>

</html>
