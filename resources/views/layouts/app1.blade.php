<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Page Title --}}
    <title>@yield('title', 'ICE-SHOP')</title>

    {{-- Favicon / Tab Logo --}}
    <link rel="icon" href="{{ asset('images/logo1.jpg') }}" type="image/png">

    {{-- CSS --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .sidebar {
            width: 250px;
            min-height: 100vh;
        }

        .content-area {
            flex-grow: 1;
        }
    </style>
</head>

<body>
    @auth

        @include('layouts.header')

        <div class="d-flex">
            @include('layouts.sidebar')

            <div class="p-4 content-area">
                @yield('content')
            </div>
        </div>
    @else
        <div class="p-4">
            @yield('content')
        </div>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
