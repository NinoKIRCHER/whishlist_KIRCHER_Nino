@extends('layouts.app')

@section('title', 'WishFlix — Accueil')

@section('styles')
@vite(['resources/css/home.css'])
@endsection

@section('content')
@if ($featured)
<section class="hero wishflix-hero">
    <figure class="wishflix-hero__backdrop">
        <img
            src="{{ $featured->cover_url }}"
            onerror="this.onerror=null;this.src='https://placehold.co/1200x600/0d111d/a6adbb?text={{ urlencode($featured->title) }}';"
            alt="{{ $featured->title }}"
        />
    </figure>
    <div class="wishflix-hero__veil"></div>
    <div class="wishflix-hero__content container mx-auto">
        <div class="wishflix-hero__text text-white">
            <p class="wishflix-hero__kicker">À la une</p>
            <div class="wishflix-hero__meta">
                <span class="badge badge-primary">{{ $featured->category->name }}</span>
                @if ($featured->platforms->isNotEmpty())
                <span class="badge badge-outline text-white">{{ $featured->platforms->pluck('name')->join(', ') }}</span>
                @endif
            </div>
            <h1 class="wishflix-hero__title font-bold">{{ $featured->title }}</h1>
            <p class="wishflix-hero__description">{{ $featured->synopsis }}</p>
            <p class="wishflix-hero__details text-sm">
                {{ $featured->release_year }} | {{ $featured->rating }}/10 | {{ $featured->playtime_hours }}h de jeu
            </p>
            <div class="wishflix-hero__actions">
                <a href="{{ route('games.show', $featured->id) }}" class="btn btn-primary">Voir la fiche</a>
            </div>
        </div>
    </div>
</section>
@endif

<section class="wish-section container mx-auto p-6" aria-labelledby="top-rated-title">
    <header class="mb-6">
        <h2 id="top-rated-title" class="text-2xl font-bold">Mieux notés</h2>
    </header>

    <div class="wish-home__grid">
        @foreach ($topRated as $game)
            @include('partials.game-card', ['game' => $game, 'wishlistIds' => $wishlistIds])
        @endforeach
    </div>
</section>

<section class="wish-section container mx-auto p-6" aria-labelledby="catalog-title">
    <header class="mb-6 space-y-4">
        <h2 id="catalog-title" class="text-2xl font-bold">Catalogue</h2>

        <form method="GET" action="{{ route('home') }}" class="wish-home__filters">
            <fieldset class="fieldset wish-home__search">
                <label class="label" for="search">Rechercher</label>
                <input
                    id="search"
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Rechercher un jeu..."
                    class="input input-bordered w-full"
                />
            </fieldset>

            <fieldset class="fieldset">
                <label class="label" for="category">Catégorie</label>
                <select id="category" name="category" class="select select-bordered">
                    <option value="">Toutes les catégories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                            {{ $category->name }} ({{ $category->games_count }})
                        </option>
                    @endforeach
                </select>
            </fieldset>

            <div class="flex flex-wrap gap-2 pb-1">
                <button type="submit" class="btn btn-primary">Filtrer</button>
                <a href="{{ route('home') }}" class="btn btn-ghost">Réinitialiser</a>
            </div>
        </form>

        <p class="wish-home__stats text-sm opacity-75">
            {{ $games->total() }} {{ $games->total() > 1 ? 'jeux trouvés' : 'jeu trouvé' }}
        </p>
    </header>

    @if ($games->isNotEmpty())
        <div class="wish-home__grid">
            @foreach ($games as $game)
                @include('partials.game-card', ['game' => $game])
            @endforeach
        </div>

        <div class="flex justify-center my-8">
            {{ $games->links() }}
        </div>
    @else
        <p class="wish-home__empty text-center py-8 opacity-75">Aucun jeu ne correspond à votre recherche.</p>
    @endif
</section>
@endsection