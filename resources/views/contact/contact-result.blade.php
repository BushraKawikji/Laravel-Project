<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>

    @php
        $data = session('data');
    @endphp
    @isset($data)
        <p>Data sucessfully sent!!</p>
        <p>{{ $data[0] }}</p>
        <p>{{ $data[1] }}</p>
        <p>{{ $data[2] }}</p>
    @endisset
    @empty($data)
        <p>No data sent!!!</p>
    @endempty
</body>

</html>
