<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="post market surveillance">
    <meta name="author" content="Framework">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('css/images/blogo1.png') }}">
    <title>Framework</title>
    <link href="{{ asset('css/all.css') }}" rel="stylesheet">
</head>
<body>
    @include('layouts.template.message')
    @yield('content')

    <!--start script -->
        <script src="{{ asset('js/all.js') }}"></script>
        @yield('js')
     <!--start script -->
</body>
</html>
