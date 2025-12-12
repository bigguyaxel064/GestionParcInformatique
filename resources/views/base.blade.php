<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Page d\'acceuil')</title>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    <img src="{{ asset('assets/images/mon-image.png') }}" alt="Image description">
    <script src="{{ asset('js/main.js') }}"></script>
    @yield('content')
</body>
</html>

