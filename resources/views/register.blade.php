@extends('layouts.app')

@section('title', 'WishFlix — Inscription')

@section('styles')
@vite(['resources/css/login.css'])
@endsection

@section('content')
<div class="flex justify-center items-center py-12 px-4">
    <div class="card w-full max-w-sm bg-base-200 shadow-xl p-6">
        <h2 class="text-2xl font-bold mb-6 text-center">Créer un compte</h2>
        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="form-control mb-4">
                <label class="label" for="name"><span class="label-text">Pseudo</span></label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" class="input input-bordered w-full" required autofocus />
                @error('name')
                    <p class="label text-error text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-control mb-4">
                <label class="label" for="email"><span class="label-text">Adresse email</span></label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="input input-bordered w-full" required />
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
                <label class="label" for="password_confirmation"><span class="label-text">Confirmer le mot de passe</span></label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input input-bordered w-full" required />
            </div>

            <button type="submit" class="btn btn-primary w-full">S'inscrire</button>
        </form>

        <p class="text-center text-sm mt-4 opacity-80">
            Déjà inscrit ? <a href="{{ route('login') }}" class="link link-primary">Se connecter</a>
        </p>
    </div>
</div>
@endsection
