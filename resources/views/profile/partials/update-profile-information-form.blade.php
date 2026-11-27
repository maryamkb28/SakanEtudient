<section>
    <header style="margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.25rem; font-weight: 600; color: var(--ink); margin: 0;">
            Informations du profil
        </h2>
        <p style="margin-top: 0.5rem; font-size: 0.9rem; color: var(--muted);">
            Mettez à jour les informations de votre compte.
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" style="display: flex; flex-direction: column; gap: 1.25rem;">
        @csrf
        @method('patch')

        <div>
            <label for="name" style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">Nom complet</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                   style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--line); border-radius: 8px; font-family: inherit; font-size: 1rem;">
            @error('name')
                <p style="color: #e74c3c; font-size: 0.85rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">Adresse e-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                   style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--line); border-radius: 8px; font-family: inherit; font-size: 1rem;">
            @error('email')
                <p style="color: #e74c3c; font-size: 0.85rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        {{-- NOUVEAU CHAMP : Téléphone --}}
        <div>
            <label for="phone" style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">Numéro de téléphone (WhatsApp)</label>
            <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" placeholder="Ex: 0612345678"
                   style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--line); border-radius: 8px; font-family: inherit; font-size: 1rem;">
            @error('phone')
                <p style="color: #e74c3c; font-size: 0.85rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        {{-- NOUVEAU CHAMP : Établissement --}}
        <div>
            <label for="establishment" style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">Établissement</label>
            <input id="establishment" name="establishment" type="text" value="{{ old('establishment', $user->establishment) }}" placeholder="Ex: EST Sidi Bennour"
                   style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--line); border-radius: 8px; font-family: inherit; font-size: 1rem;">
            @error('establishment')
                <p style="color: #e74c3c; font-size: 0.85rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        {{-- NOUVEAU CHAMP : Budget --}}
        <div>
            <label for="budget" style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">Budget mensuel (MAD)</label>
            <input id="budget" name="budget" type="number" value="{{ old('budget', $user->budget) }}" placeholder="Ex: 1000"
                   style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--line); border-radius: 8px; font-family: inherit; font-size: 1rem;">
            @error('budget')
                <p style="color: #e74c3c; font-size: 0.85rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display: flex; align-items: center; gap: 1rem; margin-top: 0.5rem;">
            <button type="submit" style="padding: 0.75rem 1.5rem; background: var(--ink); color: #fff; border: none; border-radius: 999px; font-weight: 600; cursor: pointer;">
                Enregistrer
            </button>

            @if (session('status') === 'profile-updated')
                <p style="font-size: 0.9rem; color: #27ae60; margin: 0;">Enregistré !</p>
            @endif
        </div>
    </form>
</section>
