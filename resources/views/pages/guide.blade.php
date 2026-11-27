@extends('layouts.app')

@section('title', 'Guide de la ville')

@section('content')
    @php
        $typeLabels = ['chambre' => 'Chambre', 'studio' => 'Studio', 'appartement' => 'Appartement', 'colocation' => 'Colocation'];
    @endphp

    <h1 class="section-title" style="margin-top:0">Guide de la ville</h1>
    <p class="muted" style="margin-top:.5rem">Choisissez une ville pour voir ses établissements et les prix constatés sur SakanEtudiant.</p>

    <div class="chips">
        @foreach ($cities as $c)
            <a href="{{ route('guide.index', ['city' => $c]) }}" class="chip {{ $c === $city ? 'is-on' : '' }}">{{ $c }}</a>
        @endforeach
    </div>

    @if ($city)
        <div class="split" style="margin-top:1.5rem">
            <section class="panel">
                <h2 class="panel-title">{{ $city }}</h2>

                <p><strong>{{ $listingCount }}</strong> logement{{ $listingCount > 1 ? 's' : '' }} disponible{{ $listingCount > 1 ? 's' : '' }} sur la plateforme.</p>

                @if ($byType->isNotEmpty())
                    <h3 class="sub-title">Prix par type de logement</h3>
                    @foreach ($byType as $t)
                        <article class="row">
                            <div class="row-main">
                                <h3>{{ $typeLabels[$t->type] ?? ucfirst($t->type) }}</h3>
                                <p>{{ $t->total }} annonce{{ $t->total > 1 ? 's' : '' }} · à partir de {{ number_format($t->min_price, 0, ',', ' ') }} MAD</p>
                            </div>
                            <div class="row-side">
                                <strong>{{ number_format($t->avg_price, 0, ',', ' ') }} MAD</strong>
                                <span class="muted">prix moyen / mois</span>
                            </div>
                        </article>
                    @endforeach
                @else
                    <p class="empty">Pas encore d'annonce dans cette ville.</p>
                @endif

                <p style="margin-top:1.25rem">
                    <a href="{{ route('listings.index', ['city' => $city]) }}" class="btn">Voir les logements à {{ $city }}</a>
                </p>
            </section>

            <aside class="panel">
                <h2 class="panel-title">Établissements ({{ $establishments->count() }})</h2>
                <ul class="tips">
                    @foreach ($establishments as $e)
                        <li><a href="{{ route('listings.index', ['city' => $city, 'establishment' => $e->id]) }}">{{ $e->name }}</a></li>
                    @endforeach
                </ul>
            </aside>
        </div>
    @endif

    <section class="panel" style="margin-top:1.5rem">
        <h2 class="panel-title">Avant de choisir un logement</h2>
        <div class="form-grid">
            <div>
                <h3 class="sub-title">À vérifier</h3>
                <ul class="tips">
                    <li>La distance à pied jusqu'à votre établissement.</li>
                    <li>L'eau chaude, l'humidité, la serrure, la connexion internet.</li>
                    <li>Les charges : sont-elles incluses dans le loyer ?</li>
                </ul>
            </div>
            <div>
                <h3 class="sub-title">À demander</h3>
                <ul class="tips">
                    <li>Un contrat écrit.</li>
                    <li>Le montant de la caution et ses conditions de retour.</li>
                    <li>Les règles de la maison (visites, horaires).</li>
                </ul>
            </div>
            <div>
                <h3 class="sub-title">À éviter</h3>
                <ul class="tips">
                    <li>Payer avant d'avoir visité.</li>
                    <li>Les annonces sans adresse précise.</li>
                    <li>Les prix très inférieurs au marché.</li>
                </ul>
            </div>
        </div>
    </section>
@endsection
