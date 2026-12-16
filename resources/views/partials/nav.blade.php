<header class="navbar wishflix-shell__navbar">
    <div class="flex-1">
        <a href="{{ route('home') }}" class="btn btn-ghost text-xl font-bold">WishFlix</a>
    </div>
    <nav class="flex-none gap-2">
        <ul class="menu menu-horizontal px-1 items-center gap-1">
            <li>
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'wishflix-shell__link--active' : '' }}">
                    Accueil
                </a>
            </li>

            @can('admin')
                <li>
                    <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'wishflix-shell__link--active' : '' }}">
                        Catégories
                    </a>
                </li>
                <li>
                    <a href="{{ route('platforms.index') }}" class="{{ request()->routeIs('platforms.*') ? 'wishflix-shell__link--active' : '' }}">
                        Plateformes
                    </a>
                </li>
            @endcan

            @auth
                <li>
                    <a href="{{ route('wishlist') }}" class="{{ request()->routeIs('wishlist') ? 'wishflix-shell__link--active' : '' }}">
                        Wishlist
                        <span class="badge badge-sm badge-primary">{{ Auth::user()->wishlist()->count() }}</span>
                    </a>
                </li>
            @endauth

            @can('admin')
                <li>
                    <a href="{{ route('games.create') }}" class="btn btn-sm btn-primary btn-outline">Nouveau jeu</a>
                </li>
            @endcan

            @guest
                <li>
                    <span class="wishflix-shell__user-label">Invité</span>
                </li>
                <li>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm {{ request()->routeIs('login') ? 'wishflix-shell__link--active' : '' }}">
                        Se connecter
                    </a>
                </li>
            @endguest

            @auth
                <li>
                    <span class="wishflix-shell__user-label">{{ Auth::user()->name }}</span>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm">Déconnexion</button>
                    </form>
                </li>
            @endauth
        </ul>
    </nav>
</header>
