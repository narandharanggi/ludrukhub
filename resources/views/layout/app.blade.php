<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Ludruk Wetanan Hub</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <script src="{{ mix('js/app.js') }}" defer></script>
</head>

<body class="min-h-screen bg-white font-sans">

    @include('partials.navigation')

    <main>
        @yield('content')
    </main>

    <footer class="bg-black text-white py-6 text-center text-xs">
        © {{ date('Y') }} Ludruk Wetanan Hub
    </footer>

</body>

</html>