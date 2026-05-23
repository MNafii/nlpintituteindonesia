<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="icon" href="{{ asset('images/logo/single-logo.png') }}" type="image/x-icon">
    <title>@yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @vite(['resources/css/user/app.css', 'resources/js/user/app.js'])
</head>

<body>
    @include('user.components.navbar')

    <main>
        @yield('content')
    </main>

    @include('user.components.footer')
</body>

</html>
