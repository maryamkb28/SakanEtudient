<section>
    <header style="margin-bottom: 1.5rem; margin-top: 2rem;">
        <h2 style="font-size: 1.25rem; font-weight: 600; color: var(--ink); margin: 0;">
            Mettre à jour le mot de passe
        </h2>
        <p style="margin-top: 0.5rem; font-size: 0.9rem; color: var(--muted);">
            Assurez-vous que votre compte utilise un mot de passe long et aléatoire pour rester sécurisé.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" style="display: flex; flex-direction: column; gap: 1.25rem;">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">Mot de passe actuel</label>
            <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                   style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--line); border-radius: 8px; font-family: inherit; font-size: 1rem;">
            @error('current_password', 'updatePassword')
                <p style="color: #e74c3c; font-size: 0.85rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password" style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">Nouveau mot de passe</label>
            <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                   style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--line); border-radius: 8px; font-family: inherit; font-size: 1rem;">
            @error('password', 'updatePassword')
                <p style="color: #e74c3c; font-size: 0.85rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password_confirmation" style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">Confirmer le mot de passe</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                   style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--line); border-radius: 8px; font-family: inherit; font-size: 1rem;">
            @error('password_confirmation', 'updatePassword')
                <p style="color: #e74c3c; font-size: 0.85rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display: flex; align-items: center; gap: 1rem; margin-top: 0.5rem;">
            <button type="submit" style="padding: 0.75rem 1.5rem; background: var(--ink); color: #fff; border: none; border-radius: 999px; font-weight: 600; cursor: pointer;">
                Enregistrer
            </button>

            @if (session('status') === 'password-updated')
                <p style="font-size: 0.9rem; color: #27ae60; margin: 0;">Enregistré !</p>
            @endif
        </div>
    </form>
</section>
