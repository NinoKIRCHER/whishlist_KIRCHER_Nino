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
        <div class="container mx-auto px-6">
            @if (session('success'))
                <div role="alert" class="alert alert-success my-4">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="alert alert-error my-4">
                    <span>{{ session('error') }}</span>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <footer class="wishflix-footer footer footer-center p-4 bg-base-300 text-base-content">
        <aside>
            <p>© {{ date('Y') }} WishFlix — Tous droits réservés</p>
        </aside>
    </footer>
</body>

</html>