@extends('layouts.app')

@section('title', 'WishFlix — Ma Wishlist')

@section('styles')
@vite(['resources/css/wishlist.css'])
@endsection

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">Ma Wishlist</h1>

    @if ($games->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($games as $game)
                @include('partials.game-card', ['game' => $game, 'inWishlist' => true])
            @endforeach
        </div>
    @else
        <div role="alert" class="alert alert-info">
            <span>Votre wishlist est vide.</span>
            <a href="{{ route('home') }}" class="btn btn-sm btn-primary">Parcourir le catalogue</a>
        </div>
    @endif
</div>
@endsection
