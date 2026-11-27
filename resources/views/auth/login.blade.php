
@extends('layouts.app')

@section('title', 'Se connecter')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')

<div class="auth-page">
    <div class="auth-card">

        <h1>Bon retour parmi nous !</h1>
        <p class="auth-subtitle">
            Connectez-vous à votre espace SakanEtudiant.
        </p>

        @if ($errors->any())
            <div class="auth-error">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('status'))
            <div class="auth-success">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Entrez votre adresse email"
                    required
                    autofocus
                    autocomplete="username"
                >
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Entrez votre mot de passe"
                    required
                    autocomplete="current-password"
                >
            </div>

            <div class="remember-row">
                <label>
                    <input type="checkbox" name="remember">
                    Se souvenir de moi
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>

            <button type="submit" class="auth-button">
                Se connecter
            </button>
        </form>

        <div class="auth-footer">
            Vous n'avez pas encore de compte ?
            <a href="{{ route('register') }}">Créer un compte</a>
        </div>

    </div>
</div>

@endsection
