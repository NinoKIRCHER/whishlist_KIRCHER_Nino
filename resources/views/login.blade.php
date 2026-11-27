@extends('layouts.app')

@section('title', 'WishFlix — Connexion')

@section('styles')
@vite(['resources/css/login.css'])
@endsection

@section('content')
<div class="flex justify-center items-center py-12 px-4">
    <div class="card w-full max-w-sm bg-base-200 shadow-xl p-6">
        <h2 class="text-2xl font-bold mb-6 text-center">Connexion</h2>
        <form action="#" method="POST" onsubmit="event.preventDefault();">
            <div class="form-control mb-4">
                <label class="label"><span class="label-text">Adresse email</span></label>
                <input type="email" class="input input-bordered w-full" placeholder="joueur@wishflix.fr" />
            </div>
            <div class="form-control mb-6">
                <label class="label"><span class="label-text">Mot de passe</span></label>
                <input type="password" class="input input-bordered w-full" />
            </div>
            <button type="submit" class="btn btn-primary w-full">Se connecter</button>
        </form>
    </div>
</div>
@endsection