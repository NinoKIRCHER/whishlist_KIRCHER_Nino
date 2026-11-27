@extends('layouts.app')

@section('title', 'WishFlix — Ma Wishlist')

@section('styles')
@vite(['resources/css/wishlist.css'])
@endsection

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">Ma Wishlist</h1>
    <p class="opacity-75">Aucun jeu ajouté pour le moment.</p>
</div>
@endsection