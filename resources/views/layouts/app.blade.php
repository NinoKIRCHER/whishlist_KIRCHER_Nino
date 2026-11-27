<!DOCTYPE html>
<html lang="fr" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'WishFlix')</title>

    @vite(['resources/css/app.css'])
    @yield('styles')
</head>

<body class="min-h-screen flex flex-col justify-between">
    @include('partials.nav')

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="wishflix-footer footer footer-center p-4 bg-base-300 text-base-content">
        <aside>
            <p>© {{ date('Y') }} WishFlix — Tous droits réservés</p>
        </aside>
    </footer>
</body>

</html>