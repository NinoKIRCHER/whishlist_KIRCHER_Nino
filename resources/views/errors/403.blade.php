@extends('layouts.app')

@section('title', 'WishFlix — Accès refusé')

@section('styles')
@vite(['resources/css/404.css'])
@endsection

@section('content')
<div class="flex flex-col items-center justify-center py-20 text-center">
    <h1 class="text-8xl font-black text-error mb-4">403</h1>
    <p class="text-xl mb-6">Accès refusé : cette zone est réservée aux administrateurs.</p>
    <a href="{{ route('home') }}" class="btn btn-primary">Retour au catalogue</a>
</div>
@endsection
