@extends('layouts.app')

@section('title', $listing->title)

@section('content')
    <a href="{{ route('listings.index') }}" class="back">← Retour aux logements</a>

    @if (session('status'))
        <p class="alert">{{ session('status') }}</p>
    @endif

    <div class="split" style="margin-top:1.25rem">
        <section class="panel">
            <span class="tag tag-soft">{{ ucfirst($listing->type) }}</span>
            <h1 class="detail-title">{{ $listing->title }}</h1>
            <p class="muted">{{ $listing->address ?: $listing->neighborhood . ', ' . $listing->city }}</p>

            <p class="detail-price">
                {{ number_format($listing->price, 0, ',', ' ') }} MAD <span class="muted">/ mois</span>
            </p>

            <dl class="facts">
                @if ($listing->establishment_name)
                    <div><dt>Établissement proche</dt><dd>{{ $listing->establishment_name }}</dd></div>
                @endif
                <div><dt>Ville</dt><dd>{{ $listing->city }}</dd></div>
                <div><dt>Quartier</dt><dd>{{ $listing->neighborhood }}</dd></div>
                @if ($listing->surface)<div><dt>Surface</dt><dd>{{ $listing->surface }} m²</dd></div>@endif
                @if ($listing->rooms)<div><dt>Pièces</dt><dd>{{ $listing->rooms }}</dd></div>@endif
                <div><dt>Disponibilité</dt><dd>{{ $listing->is_available ? 'Disponible' : 'Indisponible' }}</dd></div>
            </dl>

            @if ($listing->description)
                <h2 class="panel-title" style="margin-top:2rem">Description</h2>
                <p>{{ $listing->description }}</p>
            @endif
        </section>

        <aside class="panel">
            <h2 class="panel-title">Contacter le propriétaire</h2>
            <p><strong>{{ $listing->owner_name }}</strong></p>

            <div class="contact">
                @if ($whatsapp)
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn">Écrire sur WhatsApp</a>
                @endif

                @auth
                    @if ((int) auth()->id() !== (int) $listing->user_id)
                        <form method="POST" action="{{ route('conversations.store') }}">
                            @csrf
                            <input type="hidden" name="listing_id" value="{{ $listing->id }}">
                            <button type="submit" class="btn btn-block">Envoyer un message</button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('favorites.toggle', $listing->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-block">
                            {{ $isFavorite ? 'Retirer des favoris' : 'Ajouter aux favoris' }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Connectez-vous pour contacter ou enregistrer</a>
                @endauth

                @if (! $whatsapp)
                    <p class="muted">Le propriétaire n'a pas renseigné de numéro WhatsApp.</p>
                @endif
            </div>

            @auth
                @if ((int) auth()->id() !== (int) $listing->user_id)
                    <h3 class="sub-title" style="margin-top:1.75rem">Demander une visite</h3>
                    <form method="POST" action="{{ route('requests.store') }}" class="form-grid" style="margin-top:.75rem">
                        @csrf
                        <input type="hidden" name="listing_id" value="{{ $listing->id }}">

                        <label class="field field-full">Date souhaitée
                            <input type="date" name="proposed_date" min="{{ now()->toDateString() }}" value="{{ old('proposed_date') }}" required>
                            @error('proposed_date') <span class="error">{{ $message }}</span> @enderror
                        </label>

                        <label class="field field-full">Message (facultatif)
                            <textarea name="message" maxlength="500">{{ old('message') }}</textarea>
                            @error('message') <span class="error">{{ $message }}</span> @enderror
                        </label>

                        <button type="submit" class="btn field-full">Envoyer la demande</button>
                    </form>
                @endif
            @endauth

            <p class="muted" style="margin-top:1.5rem">
                Conseil : ne payez jamais avant d'avoir visité le logement.
            </p>
        </aside>
    </div>
@endsection
