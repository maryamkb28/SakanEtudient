@extends('layouts.auth')

@section('title', 'Inscription')

@section('content')
    <h1>Créer votre compte</h1>
    <p class="sub">Étudiant ou propriétaire : choisissez votre profil.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="field">
            <label>Je suis</label>
            <div class="roles">
                <label>
                    <input type="radio" name="role" value="student" @checked(old('role', 'student') === 'student')>
                    <span>Étudiant</span>
                </label>
                <label>
                    <input type="radio" name="role" value="owner" @checked(old('role') === 'owner')>
                    <span>Propriétaire</span>
                </label>
            </div>
            @error('role') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="name">Nom complet</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name">
            @error('name') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            @error('email') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="phone">Téléphone (WhatsApp)</label>
            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="06 12 34 56 78" autocomplete="tel">
            @error('phone') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="password">Mot de passe</label>
            <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
            @error('password') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn">Créer mon compte</button>
    </form>

    <p class="switch">Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></p>
@endsection
