@extends('layouts.app')

@section('title', 'WishFlix — Accueil')

@section('styles')
@vite(['resources/css/home.css'])
@endsection

@section('content')
<section class="hero bg-base-200 py-12 px-6">
    <div class="hero-content text-center">
        <div class="max-w-md">
            <h1 class="text-4xl font-bold">Bienvenue sur WishFlix</h1>
            <p class="py-4">Suivez vos sorties préférées et composez votre catalogue idéal.</p>
            <a href="{{ route('games.show', 1) }}" class="btn btn-primary">Voir la fiche</a>
        </div>
    </div>
</section>

<section class="container mx-auto p-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse ($gamesList as $gameItem)
        <div class="card bg-base-100 shadow-xl border border-base-300">
            <figure>
                <img
                    src="{{ $gameItem->cover_url }}"
                    onerror="this.onerror=null;this.src='https://placehold.co/300x450/1d232a/a6adbb?text={{ urlencode($gameItem->title) }}';"
                    alt="{{ $gameItem->title }}"
                    class="w-full h-64 object-cover"
                />
            </figure>
            <div class="card-body">
                <div class="flex justify-between items-start">
                    <h2 class="card-title text-lg">{{ $gameItem->title }}</h2>
                    <span class="badge badge-secondary">{{ $gameItem->rating }}/10</span>
                </div>
                <p class="text-sm opacity-75">{{ $gameItem->category->name }} ({{ $gameItem->release_year }})</p>
                <div class="card-actions justify-end mt-4">
                    <a href="{{ route('games.show', $gameItem->id) }}" class="btn btn-sm btn-primary">Details</a>
                </div>
            </div>
        </div>
        @empty
        <p class="col-span-full text-center">Aucun jeu disponible dans le catalogue.</p>
        @endforelse
    </div>
</section>
@endsection
