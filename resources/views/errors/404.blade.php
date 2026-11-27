@extends('layouts.app')

@section('title', 'WishFlix — Page introuvable')

@section('styles')
@vite(['resources/css/404.css'])
@endsection

@section('content')
<div class="flex flex-col items-center justify-center py-20 text-center">
    <h1 class="text-8xl font-black text-error mb-4">404</h1>
    <p class="text-xl mb-6">Oups ! La ressource demandée est introuvable.</p>
    <a href="{{ route('home') }}" class="btn btn-primary">Retour à l'accueil</a>
</div>
@endsection