
@extends('layouts.app')

@section('title', 'Mon espace')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')

@php
    $roleLabels = [
        'student' => 'Étudiant',
        'owner' => 'Propriétaire',
        'admin' => 'Administrateur',
    ];

    $roleLabel = $roleLabels[$user->role] ?? 'Étudiant';
    $firstName = explode(' ', trim($user->name))[0];

    $actions = match ($user->role) {
        'owner' => [
            [
                'route' => 'listings.create',
                'icon' => '＋',
                'title' => 'Publier une annonce',
                'text' => 'Ajoutez votre logement et trouvez des étudiants.',
                'color' => 'green',
            ],
            [
                'route' => 'owner.listings.index',
                'icon' => '⌂',
                'title' => 'Mes annonces',
                'text' => 'Gérez vos logements et suivez leur statut.',
                'color' => 'sand',
            ],
            [
                'route' => 'conversations.index',
                'icon' => '✉',
                'title' => 'Messages',
                'text' => 'Répondez aux demandes des étudiants.',
                'color' => 'peach',
            ],
        ],
        'admin' => [
            [
                'route' => 'admin.listings.index',
                'icon' => '✓',
                'title' => 'Valider les annonces',
                'text' => 'Examinez les annonces en attente.',
                'color' => 'green',
            ],
            [
                'route' => 'admin.users.index',
                'icon' => '♙',
                'title' => 'Utilisateurs',
                'text' => 'Consultez et gérez les comptes.',
                'color' => 'sand',
            ],
            [
                'route' => 'admin.reports.index',
                'icon' => '⚑',
                'title' => 'Signalements',
                'text' => 'Consultez les contenus signalés.',
                'color' => 'peach',
            ],
        ],
        default => [
            [
                'route' => 'listings.index',
                'icon' => '⌕',
                'title' => 'Trouver un logement',
                'text' => 'Découvrez les logements disponibles.',
                'color' => 'green',
            ],
            [
                'route' => 'favorites.index',
                'icon' => '♡',
                'title' => 'Mes favoris',
                'text' => 'Retrouvez vos logements préférés.',
                'color' => 'sand',
            ],
            [
                'route' => 'conversations.index',
                'icon' => '✉',
                'title' => 'Messages',
                'text' => 'Échangez avec les propriétaires.',
                'color' => 'peach',
            ],
        ],
    ];

    $statIcons = [
        'Mes annonces' => '⌂',
        'Mes favoris' => '♡',
        'Messages' => '✉',
        'Utilisateurs' => '♙',
    ];
@endphp

<div class="dashboard-page">

    {{-- En-tête --}}
    <header class="dashboard-topbar">
        <div>
            <p class="dashboard-eyebrow">SAKANETUDIANT / ESPACE PERSONNEL</p>
            <h1>Bonjour, {{ $firstName }} <span>✦</span></h1>
            <p class="dashboard-subtitle">
                Bienvenue dans votre espace {{ strtolower($roleLabel) }}.
            </p>
        </div>

        <div class="dashboard-profile">
            <div class="profile-avatar">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="profile-info">
                <strong>{{ $user->name }}</strong>
                <span>{{ $roleLabel }}</span>
            </div>
        </div>
    </header>

    {{-- Bannière --}}
    <section class="welcome-banner">
        <div class="welcome-content">
            <span class="welcome-tag">VOTRE ESPACE SAKANETUDIANT</span>
            <h2>Votre prochain logement<br>commence ici.</h2>
            <p>
                Retrouvez vos activités, gérez votre compte et accédez
                rapidement aux fonctionnalités de la plateforme.
            </p>

            @if ($user->role === 'owner' && Route::has('listings.create'))
                <a href="{{ route('listings.create') }}" class="welcome-button">
                    Publier un logement <span>→</span>
                </a>
            @elseif ($user->role === 'student' && Route::has('listings.index'))
                <a href="{{ route('listings.index') }}" class="welcome-button">
                    Explorer les logements <span>→</span>
                </a>
            @endif
        </div>

        <div class="welcome-decoration">
            <div class="decoration-circle circle-one"></div>
            <div class="decoration-circle circle-two"></div>
            <div class="house-illustration">
                <span>⌂</span>
            </div>
            <span class="decoration-star star-one">✦</span>
            <span class="decoration-star star-two">✧</span>
        </div>
    </section>

    {{-- Statistiques --}}
    <section class="dashboard-section">
        <div class="section-heading">
            <div>
                <span class="section-kicker">VUE D'ENSEMBLE</span>
                <h2>Vos statistiques</h2>
            </div>
        </div>

        <div class="stats-grid">
            @forelse(($stats ?? []) as $label => $value)
                <article class="stat-card">
                    <div class="stat-icon">
                        {{ $statIcons[$label] ?? '◈' }}
                    </div>
                    <div>
                        <p>{{ $label }}</p>
                        <strong>{{ $value }}</strong>
                    </div>
                    <span class="stat-decoration">✦</span>
                </article>
            @empty
                <article class="stat-card">
                    <div class="stat-icon">◈</div>
                    <div>
                        <p>Activités</p>
                        <strong>0</strong>
                    </div>
                </article>
            @endforelse
        </div>
    </section>

    {{-- Actions rapides --}}
    <section class="dashboard-section">
        <div class="section-heading">
            <div>
                <span class="section-kicker">ACCÈS RAPIDE</span>
                <h2>Que souhaitez-vous faire ?</h2>
            </div>
            <span class="section-note">Vos fonctionnalités</span>
        </div>

        <div class="actions-grid">
            @foreach($actions as $action)
                @if(Route::has($action['route']))
                    <a href="{{ route($action['route']) }}"
                       class="action-card">

                        <div class="action-icon {{ $action['color'] }}">
                            {{ $action['icon'] }}
                        </div>

                        <h3>{{ $action['title'] }}</h3>
                        <p>{{ $action['text'] }}</p>

                        <span class="action-arrow">→</span>
                    </a>
                @endif
            @endforeach
        </div>
    </section>

    {{-- Activité récente --}}
    <section class="dashboard-section recent-section">
        <div class="section-heading">
            <div>
                <span class="section-kicker">VOTRE ACTIVITÉ</span>
                <h2>Activité récente</h2>
            </div>
        </div>

        <div class="recent-card">
            @forelse(($recent ?? collect()) as $item)
                <div class="recent-item">
                    <div class="recent-dot"></div>
                    <div class="recent-content">
                        <strong>
                            {{ data_get($item, 'title', data_get($item, 'name', 'Activité')) }}
                        </strong>
                        <p>
                            {{ data_get($item, 'description', 'Votre activité récente.') }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="empty-activity">
                    <div class="empty-icon">✧</div>
                    <h3>Aucune activité pour le moment</h3>
                    <p>
                        Vos nouvelles activités apparaîtront ici.
                        Commencez à explorer SakanEtudiant !
                    </p>
                </div>
            @endforelse
        </div>
    </section>

    <footer class="dashboard-footer">
        <span>© {{ date('Y') }} SakanEtudiant</span>
        <span>Votre logement, votre tranquillité. ♡</span>
    </footer>

</div>
@endsection
