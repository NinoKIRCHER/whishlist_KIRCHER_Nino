@extends('layouts.app')

@section('title', 'WishFlix — Connexion')

@section('styles')
@vite(['resources/css/login.css'])
@endsection

@section('content')
<div class="flex justify-center items-center py-12 px-4">
    <div class="card w-full max-w-sm bg-base-200 shadow-xl p-6">
        <h2 class="text-2xl font-bold mb-6 text-center">Connexion</h2>
        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-control mb-4">
                <label class="label" for="email"><span class="label-text">Adresse email</span></label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="input input-bordered w-full" placeholder="joueur@wishflix.fr" required autofocus />
                @error('email')
                    <p class="label text-error text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-control mb-4">
                <label class="label" for="password"><span class="label-text">Mot de passe</span></label>
                <input id="password" type="password" name="password" class="input input-bordered w-full" required />
                @error('password')
                    <p class="label text-error text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-control mb-6">
                <label class="label cursor-pointer justify-start gap-2">
                    <input type="checkbox" name="remember" value="1" class="checkbox checkbox-sm" />
                    <span class="label-text">Se souvenir de moi</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary w-full">Se connecter</button>
        </form>

        @guest
            <p class="text-center text-sm mt-4 opacity-80">
                Pas encore de compte ? <a href="{{ route('register') }}" class="link link-primary">Créer un compte</a>
            </p>
        @endguest
    </div>
</div>
@endsection
