@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
    <section class="banner">
        <div class="banner-text">
            <h1>Mon profil</h1>
            <p>Gérez vos informations personnelles et votre mot de passe.</p>
        </div>
    </section>

    <div style="max-width: 600px; margin-top: 2rem; background: #fff; padding: 2rem; border-radius: 16px; border: 1px solid var(--line);">
        @include('profile.partials.update-profile-information-form')

        <hr style="border: none; border-top: 1px solid var(--line); margin: 2rem 0;">

        @include('profile.partials.update-password-form')

        <hr style="border: none; border-top: 1px solid var(--line); margin: 2rem 0;">

        <section>
            <header style="margin-bottom: 1.5rem;">
                <h2 style="font-size: 1.25rem; font-weight: 600; color: var(--ink); margin: 0;">
                    Supprimer le compte
                </h2>
                <p style="margin-top: 0.5rem; font-size: 0.9rem; color: var(--muted);">
                    Une fois votre compte supprimé, toutes ses ressources et données seront définitivement effacées.
                </p>
            </header>

            <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ?');">
                @csrf
                @method('delete')

                <button type="submit" style="padding: 0.75rem 1.5rem; background: #e74c3c; color: #fff; border: none; border-radius: 999px; font-weight: 600; cursor: pointer;">
                    Supprimer mon compte
                </button>
            </form>
        </section>
    </div>
@endsection
