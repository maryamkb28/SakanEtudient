@extends('layouts.app')

@section('title', 'Mon espace')

@section('content')
    @php
        $roleLabel = ['student' => 'Étudiant', 'owner' => 'Propriétaire', 'admin' => 'Administrateur'][$user->role] ?? 'Étudiant';
        $firstName = explode(' ', trim($user->name))[0];

        $statusLabels = ['pending' => 'En attente', 'approved' => 'Approuvée', 'rejected' => 'Refusée'];

        $icons = [
            'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
            'heart'  => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>',
            'chat'   => '<path d="M21 12a8 8 0 0 1-11.7 7L4 20l1.1-4.6A8 8 0 1 1 21 12z"/>',
            'plus'   => '<path d="M12 5v14M5 12h14"/>',
            'list'   => '<path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"/>',
            'check'  => '<path d="M5 12l4 4 10-10"/>',
            'users'  => '<circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0M16 11a3 3 0 1 0 0-6M21 20a5 5 0 0 0-4-4.9"/>',
            'flag'   => '<path d="M5 21V4M5 4h11l-2 4 2 4H5"/>',
        ];

        $actions = match ($user->role) {
            'owner' => [
                ['route' => 'listings.create',      'icon' => 'plus',   'title' => 'Publier une annonce',    'text' => 'Ajoutez photos, prix et localisation de votre logement.'],
                ['route' => 'owner.listings.index', 'icon' => 'list',   'title' => 'Mes annonces',           'text' => 'Modifiez, supprimez et suivez le statut de vos annonces.'],
                ['route' => 'conversations.index',  'icon' => 'chat',   'title' => 'Messages',               'text' => 'Répondez aux demandes des étudiants.'],
            ],
            'admin' => [
                ['route' => 'admin.listings.index', 'icon' => 'check',  'title' => 'Valider les annonces',   'text' => 'Approuvez ou refusez les annonces en attente.'],
                ['route' => 'admin.users.index',    'icon' => 'users',  'title' => 'Gérer les utilisateurs', 'text' => 'Consultez et modérez les comptes.'],
                ['route' => 'admin.reports.index',  'icon' => 'flag',   'title' => 'Signalements',           'text' => 'Traitez les annonces signalées par les étudiants.'],
            ],
            default => [
                ['route' => 'listings.index',       'icon' => 'search', 'title' => 'Rechercher un logement', 'text' => 'Filtrez par ville, établissement, type et budget.'],
                ['route' => 'favorites.index',      'icon' => 'heart',  'title' => 'Mes favoris',            'text' => 'Retrouvez les logements que vous avez enregistrés.'],
                ['route' => 'conversations.index',  'icon' => 'chat',   'title' => 'Messages',               'text' => 'Échangez avec les propriétaires.'],
            ],
        };

        $listTitle = match ($user->role) {
            'owner' => 'Mes dernières annonces',
            'admin' => 'Annonces en attente de validation',
            default => 'Dernières annonces publiées',
        };

        $emptyText = match ($user->role) {
            'owner' => "Vous n'avez pas encore publié d'annonce. Elle apparaîtra ici dès sa création.",
            'admin' => 'Aucune annonce en attente pour le moment.',
            default => "Aucune annonce n'est publiée pour le moment. Revenez bientôt.",
        };
    @endphp

    {{-- Bandeau d'accueil --}}
    <section class="banner">
        <div class="banner-text">
            <span class="badge">{{ $roleLabel }}</span>
            <h1>Bonjour {{ $firstName }}</h1>
            <p>Voici un aperçu de votre activité sur SakanEtudiant.</p>
        </div>
    </section>

    @if (empty($user->phone))
        <p class="notice">
            @if ($user->role === 'owner')
                Ajoutez votre numéro WhatsApp : les étudiants pourront vous contacter directement depuis vos annonces.
            @else
                Ajoutez votre numéro de téléphone pour faciliter le contact avec les propriétaires.
            @endif
        </p>
    @endif

    {{-- Chiffres clés --}}
    <dl class="tiles">
        @foreach ($stats as $label => $value)
            <div class="tile">
                <dt>{{ $label }}</dt>
                <dd>{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    {{-- Actions --}}
    <h2 class="section-title">Que souhaitez-vous faire ?</h2>

    <div class="actions">
        @foreach ($actions as $action)
            @if (Route::has($action['route']))
                <a href="{{ route($action['route']) }}" class="action">
                    <span class="action-icon"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons[$action['icon']] !!}</svg></span>
                    <h3>{{ $action['title'] }}</h3>
                    <p>{{ $action['text'] }}</p>
                </a>
            @else
                <div class="action soon" aria-disabled="true">
                    <span class="action-icon"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons[$action['icon']] !!}</svg></span>
                    <h3>{{ $action['title'] }} <span class="tag">Bientôt</span></h3>
                    <p>{{ $action['text'] }}</p>
                </div>
            @endif
        @endforeach
    </div>

    <div class="split">
        {{-- Liste des annonces --}}
        <section class="panel" aria-labelledby="list-title">
            <h2 id="list-title" class="panel-title">{{ $listTitle }}</h2>

            @forelse ($recent as $row)
                <article class="row">
                    <div class="row-main">
                        <h3>{{ $row->title }}</h3>
                        <p>
                            {{ ucfirst($row->type) }} · {{ $row->neighborhood }}, {{ $row->city }}
                            @if (! empty($row->created_at))
                                · publiée le {{ \Carbon\Carbon::parse($row->created_at)->format('d/m/Y') }}
                            @endif
                        </p>
                    </div>
                    <div class="row-side">
                        <strong>{{ number_format($row->price, 0, ',', ' ') }} MAD</strong>
                        <span class="muted">/ mois</span>
                        @if ($user->role !== 'student')
                            <span class="status status-{{ $row->status }}">{{ $statusLabels[$row->status] ?? $row->status }}</span>
                        @endif
                    </div>
                </article>
            @empty
                <p class="empty">{{ $emptyText }}</p>
            @endforelse
        </section>

        {{-- Profil --}}
        <aside class="panel" aria-labelledby="profile-title">
            <h2 id="profile-title" class="panel-title">Mon profil</h2>
            <dl class="profile">
                <div><dt>Nom</dt><dd>{{ $user->name }}</dd></div>
                <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
                <div><dt>Téléphone</dt><dd>{{ $user->phone ?: 'Non renseigné' }}</dd></div>
                <div><dt>Profil</dt><dd>{{ $roleLabel }}</dd></div>
                @if ($user->created_at)
                    <div><dt>Membre depuis</dt><dd>{{ $user->created_at->format('d/m/Y') }}</dd></div>
                @endif
            </dl>
        </aside>
    </div>
@endsection
