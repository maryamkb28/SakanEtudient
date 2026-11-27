{{-- resources/views/listings/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Rechercher un logement')

@section('content')
    @php
        $filterKeys = ['q', 'establishment', 'city', 'type', 'min_price', 'max_price', 'sort'];
        $hasFilters = collect(request()->only($filterKeys))->filter()->isNotEmpty();
    @endphp

    <h1 class="section-title" style="margin-top:0">Rechercher un logement</h1>

    <form method="GET" action="{{ route('listings.index') }}" class="filters">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Titre ou quartier">

        <select name="city" id="city">
            <option value="">Toutes les villes ({{ $cities->count() }})</option>
            @foreach ($cities as $c)
                <option value="{{ $c }}" @selected(request('city') === $c)>{{ $c }}</option>
            @endforeach
        </select>

        {{-- Rempli aussi côté serveur (sans JavaScript) puis filtré par ville avec le script plus bas --}}
        <select name="establishment" id="establishment">
            <option value="">Tous les établissements ({{ $establishments->count() }})</option>
            @foreach ($establishments->groupBy('city') as $city => $group)
                <optgroup label="{{ $city }}">
                    @foreach ($group as $e)
                        <option value="{{ $e->id }}" @selected((string) request('establishment') === (string) $e->id)>{{ $e->name }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>

        <select name="type">
            <option value="">Tous les types</option>
            @foreach (['chambre' => 'Chambre', 'studio' => 'Studio', 'appartement' => 'Appartement', 'colocation' => 'Colocation'] as $v => $l)
                <option value="{{ $v }}" @selected(request('type') === $v)>{{ $l }}</option>
            @endforeach
        </select>

        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Budget min (MAD)" min="0">
        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Budget max (MAD)" min="0">

        <select name="sort">
            <option value="">Plus récentes</option>
            <option value="price_asc"  @selected(request('sort') === 'price_asc')>Prix croissant</option>
            <option value="price_desc" @selected(request('sort') === 'price_desc')>Prix décroissant</option>
        </select>

        <button type="submit" class="btn">Filtrer</button>

        @if ($hasFilters)
            <a href="{{ route('listings.index') }}" class="btn btn-ghost">Réinitialiser</a>
        @endif
    </form>

    {{-- Parcourir par ville (affiché tant qu'aucun filtre n'est actif) --}}
    @unless ($hasFilters)
        <h2 class="section-title" style="margin-top:2rem">Parcourir par ville</h2>
        <div class="city-grid">
            @foreach ($cities as $c)
                @php
                    $nbEst = $establishments->where('city', $c)->count();
                    $nbAds = $listingCounts[$c] ?? 0;
                @endphp
                <a href="{{ route('listings.index', ['city' => $c]) }}" class="city-card">
                    <strong>{{ $c }}</strong>
                    <span>{{ $nbEst }} établissement{{ $nbEst > 1 ? 's' : '' }}</span>
                    <span class="city-ads">{{ $nbAds }} annonce{{ $nbAds > 1 ? 's' : '' }}</span>
                </a>
            @endforeach
        </div>
    @endunless

    {{-- Établissements de la ville choisie --}}
    @if (request()->filled('city'))
        @php $cityEst = $establishments->where('city', request('city')); @endphp
        @if ($cityEst->isNotEmpty())
            <div class="chips">
                <span class="muted">Établissements à {{ request('city') }} :</span>
                @foreach ($cityEst as $e)
                    <a href="{{ route('listings.index', ['city' => request('city'), 'establishment' => $e->id]) }}"
                       class="chip {{ (string) request('establishment') === (string) $e->id ? 'is-on' : '' }}">{{ $e->name }}</a>
                @endforeach
            </div>
        @endif
    @endif

    <p class="results-count">
        <strong>{{ $listings->total() }}</strong> logement{{ $listings->total() > 1 ? 's' : '' }} trouvé{{ $listings->total() > 1 ? 's' : '' }}
    </p>

    <div class="cards">
        @forelse ($listings as $l)
            <article class="card">
                <div class="card-top">
                    <span class="tag tag-soft">{{ ucfirst($l->type) }}</span>

                    @auth
                        <form method="POST" action="{{ route('favorites.toggle', $l->id) }}">
                            @csrf
                            <button type="submit" class="heart {{ in_array($l->id, $favoriteIds) ? 'is-on' : '' }}"
                                    aria-label="Ajouter aux favoris">
                                <svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg>
                            </button>
                        </form>
                    @endauth
                </div>

                <h3><a href="{{ route('listings.show', $l->id) }}">{{ $l->title }}</a></h3>
                <p class="muted">{{ $l->neighborhood }}, {{ $l->city }}</p>

                @if ($l->establishment_name)
                    <p class="muted">Près de : {{ $l->establishment_name }}</p>
                @endif

                <p class="muted">
                    @if ($l->surface) {{ $l->surface }} m² @endif
                    @if ($l->surface && $l->rooms) · @endif
                    @if ($l->rooms) {{ $l->rooms }} pièce(s) @endif
                </p>

                <strong class="price">{{ number_format($l->price, 0, ',', ' ') }} MAD <span class="muted">/ mois</span></strong>

                <a href="{{ route('listings.show', $l->id) }}" class="card-link">Voir le détail</a>
            </article>
        @empty
            <p class="empty">Aucun logement ne correspond à votre recherche.</p>
        @endforelse
    </div>

    <div style="margin-top:2rem">{{ $listings->links('vendor.pagination.sakan') }}</div>

    {{-- La liste des établissements suit la ville choisie --}}
    <script>
        const ests = @json($establishments);
        const citySel = document.getElementById('city');
        const estSel = document.getElementById('establishment');
        const initial = @json((string) request('establishment'));

        function fillEstablishments(keepSelection) {
            const city = citySel.value;
            const current = keepSelection ? initial : '';
            const list = ests.filter(e => !city || e.city === city);

            estSel.innerHTML = '';
            const first = document.createElement('option');
            first.value = '';
            first.textContent = 'Tous les établissements (' + list.length + ')';
            estSel.appendChild(first);

            list.forEach(e => {
                const o = document.createElement('option');
                o.value = e.id;
                o.textContent = city ? e.name : e.name + ' — ' + e.city;
                if (String(e.id) === current) o.selected = true;
                estSel.appendChild(o);
            });
        }

        citySel.addEventListener('change', () => fillEstablishments(false));
        fillEstablishments(true);
    </script>
@endsection
