<header class="navbar wishflix-shell__navbar">
    <div class="flex-1">
        <a href="{{ route('home') }}" class="btn btn-ghost text-xl font-bold">WishFlix</a>
    </div>
    <nav class="flex-none gap-2">
        <ul class="menu menu-horizontal px-1">
            <li>
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'wishflix-shell__link--active' : '' }}">
                    Accueil
                </a>
            </li>
            <li>
                <a href="{{ route('wishlist') }}" class="{{ request()->routeIs('wishlist') ? 'wishflix-shell__link--active' : '' }}">
                    Wishlist
                    <span class="badge badge-sm badge-primary">0</span>
                </a>
            </li>
            <li>
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline {{ request()->routeIs('login') ? 'wishflix-shell__link--active' : '' }}">
                    Se connecter
                </a>
            </li>
        </ul>
    </nav>
</header>