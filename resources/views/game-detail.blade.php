@extends('layouts.app')

@section('title', 'WishFlix — ' . $gameDetails->title)

@section('styles')
@vite(['resources/css/game-detail.css'])
@endsection

@section('content')
<div class="container mx-auto p-6 max-w-4xl">
    <a href="{{ route('home') }}" class="btn btn-sm btn-ghost mb-6">← Retour au catalogue</a>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 bg-base-200 p-8 rounded-2xl shadow-xl">
        <div class="md:col-span-1">
            <img
                src="{{ $gameDetails->cover_url }}"
                onerror="this.onerror=null;this.src='https://placehold.co/300x450/1d232a/a6adbb?text={{ urlencode($gameDetails->title) }}';"
                alt="{{ $gameDetails->title }}"
                class="rounded-xl shadow-lg w-full"
            />
        </div>

        <div class="md:col-span-2 flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center mb-2">
                    <h1 class="text-3xl font-extrabold">{{ $gameDetails->title }}</h1>
                    <span class="badge badge-primary text-md p-3">{{ $gameDetails->rating }} / 10</span>
                </div>

                <p class="text-sm opacity-70 mb-4">{{ $gameDetails->category->name }} • Sorti en {{ $gameDetails->release_year }}</p>

                <p class="text-base leading-relaxed mb-6">{{ $gameDetails->synopsis }}</p>

                <div class="mb-6">
                    <h3 class="text-sm font-semibold uppercase tracking-wider mb-2">Plateformes disponibles</h3>
                    <div class="flex gap-2 flex-wrap">
                        @forelse ($gameDetails->platforms as $platform)
                        <span class="badge badge-outline">{{ $platform->name }}</span>
                        @empty
                        <span class="text-sm opacity-70">Non renseigné</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-base-300 wish-detail__actions">
                @auth
                    <div class="flex flex-wrap items-center gap-3">
                        @if (Auth::user()->wishlist->contains($gameDetails))
                            <span class="badge badge-success">Dans votre wishlist</span>
                        @else
                            <form method="POST" action="{{ route('wishlist.store', $gameDetails) }}">
                                @csrf
                                <button type="submit" class="btn btn-secondary">Ajouter à ma wishlist</button>
                            </form>
                        @endif

                        <a href="{{ route('wishlist') }}" class="btn btn-ghost btn-sm">Voir ma wishlist</a>
                    </div>
                @endauth

                @can('admin')
                    <div class="flex gap-2 my-4">
                        <a href="{{ route('games.edit', $gameDetails) }}" class="btn btn-sm btn-outline">Modifier</a>

                        <form method="POST" action="{{ route('games.destroy', $gameDetails) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-error">Supprimer</button>
                        </form>
                    </div>
                @endcan
            </div>
        </div>
    </div>
</div>
@endsection
