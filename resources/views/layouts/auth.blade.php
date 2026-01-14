<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('public/img/favicon.jpg') }}">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Menaxhim biznesi</title>

        <!-- Stilet -->
        <link rel="stylesheet" href="{{ asset('css/app.min.css') }} ">
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        <style>
            #app {
                margin: 0;
                padding: 0;
                height: 100%;
            }
        </style>
    </head>

    <body>
        <div id="app">

            @yield('content')
        </div>
    </body>
</html>