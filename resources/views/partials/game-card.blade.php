<article class="card movie-card game-card bg-base-100 shadow-xl border border-base-300">
    <figure>
        <img
            src="{{ $game->cover_url }}"
            onerror="this.onerror=null;this.src='https://placehold.co/300x450/1d232a/a6adbb?text={{ urlencode($game->title) }}';"
            alt="{{ $game->title }}"
            class="w-full h-64 object-cover"
        />
    </figure>
    <div class="card-body">
        <div class="flex justify-between items-start gap-2">
            <h3 class="card-title text-lg">{{ $game->title }}</h3>
            <span class="badge badge-secondary shrink-0">{{ $game->rating }}/10</span>
        </div>
        <p class="text-sm opacity-75">{{ $game->category->name }} ({{ $game->release_year }})</p>

        @if ($inWishlist ?? false)
            <div class="flex gap-1 flex-wrap mt-1">
                @foreach ($game->platforms as $platform)
                    <span class="badge badge-outline badge-xs">{{ $platform->name }}</span>
                @endforeach
            </div>
        @endif

        <div class="card-actions justify-between items-center mt-4">
            @auth
                @if ($inWishlist ?? false)
                    <form method="POST" action="{{ route('wishlist.destroy', $game) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-secondary">Retirer</button>
                    </form>
                @else
                    @if (in_array($game->id, $wishlistIds ?? []))
                        <span class="badge badge-success badge-sm">Dans ma wishlist</span>
                    @else
                        <form method="POST" action="{{ route('wishlist.store', $game) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline">Ajouter</button>
                        </form>
                    @endif
                @endif
            @else
                <span></span>
            @endauth

            <a href="{{ route('games.show', $game->id) }}" class="btn btn-sm btn-primary">Details</a>
        </div>
    </div>
</article>
