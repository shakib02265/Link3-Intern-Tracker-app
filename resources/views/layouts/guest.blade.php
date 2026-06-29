<!DOCTYPE html>

<html>

<head>

    <title>LINK3 Intern Tracker</title>


    <link
        rel="icon"
        type="image/png"
        href="{{ asset('images/link3-favicon.png') }}">


    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body
    style="
        margin:0;
        padding:0;
    ">

    {{ $slot }}

</body>

</html>