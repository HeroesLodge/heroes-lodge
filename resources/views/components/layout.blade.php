@props([
    'title' =>"Heroes Lodge"
])

<!DOCTYPE html>
<html lang="eng">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{$title}}</title>

    <style>
        .max-w-400{
            max-width: 200px;
            margin: auto;
        }
        .card{
            background: grey;
            padding: 1rem;
            text-align: center;
        }
        nav > a {
            color: red;
        }
    </style>

</head>
<body >
<nav>
    <a href="/">Home</a>
    <a href="/about">About</a>
    <a href="/contact">Contact</a>
</nav>

<main>
    {{ $slot }}
</main>


</body>
</html>
