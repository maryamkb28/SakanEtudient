@extends('layouts.app')

@section('title', 'Colocation')

@section('content')
    @php
        $genders = ['any' => 'Peu importe', 'female' => 'Filles uniquement', 'male' => 'Garçons uniquement'];
    @endphp

    <h1 class="section-title" style="margin-top:0">Colocation</h1>
    <p class="muted" style="margin-top:.5rem">Trouvez des colocataires qui partagent votre budget et votre ville.</p>

    @if (session('status'))
        <p class="alert">{{ session('status') }}</p>
    @endif

    {{-- Filtre par ville --}}
    <form method="GET" action="{{ route('roommates.index') }}" class="filters">
        <select name="city">
            <option value="">Toutes les villes</option>
            @foreach ($cities as $c)
                <option value="{{ $c }}" @selected(request('city') === $c)>{{ $c }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn">Filtrer</button>
        @if (request()->filled('city'))
            <a href="{{ route('roommates.index') }}" class="btn btn-ghost">Réinitialiser</a>
        @endif
    </form>

    {{-- Publier une recherche de colocataire --}}
    <details class="panel" style="margin-top:1.5rem" @if ($errors->any()) open @endif>
        <summary class="panel-title" style="cursor:pointer;margin-bottom:0">Publier ma recherche de colocataire</summary>

        <form method="POST" action="{{ route('roommates.store') }}" class="form-grid" style="margin-top:1.25rem">
            @csrf

            <label class="field">Ville
                <select name="city" id="rm-city" required>
                    <option value="">Choisir…</option>
                    @foreach ($cities as $c)
                        <option value="{{ $c }}" @selected(old('city') === $c)>{{ $c }}</option>
                    @endforeach
                </select>
                @error('city') <span class="error">{{ $message }}</span> @enderror
            </label>

            <label class="field">Établissement (facultatif)
                <select name="establishment_id">
                    <option value="">—</option>
                    @foreach ($establishments->groupBy('city') as $city => $group)
                        <optgroup label="{{ $city }}">
                            @foreach ($group as $e)
                                <option value="{{ $e->id }}" @selected((string) old('establishment_id') === (string) $e->id)>{{ $e->name }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                @error('establishment_id') <span class="error">{{ $message }}</span> @enderror
            </label>

            <label class="field">Budget par mois (MAD)
                <input type="number" name="budget" min="0" value="{{ old('budget') }}" required>
                @error('budget') <span class="error">{{ $message }}</span> @enderror
            </label>

            <label class="field">Colocataire souhaité
                <select name="gender_pref">
                    @foreach ($genders as $v => $l)
                        <option value="{{ $v }}" @selected(old('gender_pref', 'any') === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </label>

            <label class="field field-full">Description
                <textarea name="description" maxlength="600" required placeholder="Habitudes, horaires, ce que vous cherchez…">{{ old('description') }}</textarea>
                @error('description') <span class="error">{{ $message }}</span> @enderror
            </label>

            <button type="submit" class="btn field-full">Publier</button>
        </form>
    </details>

    <p class="results-count"><strong>{{ $posts->total() }}</strong> annonce{{ $posts->total() > 1 ? 's' : '' }} de colocation</p>

    <div class="cards">
        @forelse ($posts as $p)
            <article class="card">
                <div class="card-top">
                    <span class="tag tag-soft">{{ $genders[$p->gender_pref] ?? $p->gender_pref }}</span>
                    <strong class="price">{{ number_format($p->budget, 0, ',', ' ') }} MAD</strong>
                </div>

                <h3>{{ $p->user_name }}</h3>
                <p class="muted">{{ $p->city }}@if ($p->establishment_name) · près de {{ $p->establishment_name }} @endif</p>
                <p>{{ $p->description }}</p>

                @if ((int) $p->user_id === (int) auth()->id())
                    <form method="POST" action="{{ route('roommates.destroy', $p->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="link-danger">Supprimer mon annonce</button>
                    </form>
                @elseif ($p->whatsapp)
                    <a href="{{ $p->whatsapp }}" target="_blank" rel="noopener" class="card-link">Contacter sur WhatsApp</a>
                @else
                    <span class="muted" style="margin-top:auto">Pas de numéro renseigné.</span>
                @endif
            </article>
        @empty
            <p class="empty">Aucune annonce de colocation pour le moment. Soyez le premier à en publier une.</p>
        @endforelse
    </div>

    {{ $posts->links('vendor.pagination.sakan') }}
@endsection
