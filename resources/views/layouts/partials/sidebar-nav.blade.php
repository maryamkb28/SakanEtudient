{{-- resources/views/layouts/partials/sidebar-nav.blade.php --}}
{{-- À inclure DANS <nav class="side-nav"> à la place des liens actuels : @include('layouts.partials.sidebar-nav') --}}
@php
    $role = auth()->user()->role ?? 'student';

    $icons = [
        'grid'   => '<rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5"/>',
        'home'   => '<path d="M4 11l8-7 8 7v9H4z"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
        'heart'  => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>',
        'chat'   => '<path d="M21 12a8 8 0 0 1-11.7 7L4 20l1.1-4.6A8 8 0 1 1 21 12z"/>',
        'user'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'list'   => '<path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"/>',
        'plus'   => '<path d="M12 5v14M5 12h14"/>',
        'check'  => '<path d="M5 12l4 4 10-10"/>',
        'users'  => '<circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0M16 11a3 3 0 1 0 0-6M21 20a5 5 0 0 0-4-4.9"/>',
        'flag'   => '<path d="M5 21V4M5 4h11l-2 4 2 4H5"/>',
        'school' => '<path d="M3 10l9-5 9 5-9 5z"/><path d="M7 12.5V17c0 1 2.2 2 5 2s5-1 5-2v-4.5"/>',
        'map'    => '<path d="M9 4L3 6v14l6-2 6 2 6-2V4l-6 2z"/><path d="M9 4v14M15 6v14"/>',
        'chart'  => '<path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/>',
        'calc'   => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8M8 12h.01M12 12h.01M16 12h.01M8 16h.01M12 16h.01M16 16h.01"/>',
        'bell'   => '<path d="M6 9a6 6 0 1 1 12 0c0 6 2 7 2 7H4s2-1 2-7zM10 20a2 2 0 0 0 4 0"/>',
        'help'   => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 .9-1 1.7M12 17h.01"/>',
    ];

    // [route, icône, libellé, motif de route pour l'état actif]
    $menus = [
        'student' => [
            ['dashboard',          'grid',   'Mon espace',        'dashboard'],
            ['home',               'home',   'Accueil',           'home'],
            ['listings.index',     'search', 'Logements',         'listings.*'],
            ['favorites.index',    'heart',  'Mes favoris',       'favorites.*'],
            ['conversations.index','chat',   'Messages',          'conversations.*'],
            ['requests.index',     'list',   'Mes demandes',      'requests.*'],
            ['roommates.index',    'users',  'Colocation',        'roommates.*'],
            ['guide.index',        'map',    'Guide de la ville', 'guide.*'],
            ['budget.index',       'calc',   'Mon budget',        'budget.*'],
            ['notifications.index','bell',   'Notifications',     'notifications.*'],
            ['profile.edit',       'user',   'Mon profil',        'profile.*'],
            ['help.index',         'help',   'Aide',              'help.*'],
        ],
        'owner' => [
            ['dashboard',               'grid',  'Mon espace',        'dashboard'],
            ['listings.create',         'plus',  'Publier une annonce','listings.create'],
            ['owner.listings.index',    'list',  'Mes annonces',      'owner.listings.*'],
            ['owner.requests.index',    'users', 'Demandes reçues',   'owner.requests.*'],
            ['conversations.index',     'chat',  'Messages',          'conversations.*'],
            ['owner.stats',             'chart', 'Statistiques',      'owner.stats'],
            ['profile.edit',            'user',  'Mon profil',        'profile.*'],
        ],
        'admin' => [
            ['dashboard',                  'grid',   'Tableau de bord',    'dashboard'],
            ['admin.listings.index',       'check',  'Valider les annonces','admin.listings.*'],
            ['admin.users.index',          'users',  'Utilisateurs',       'admin.users.*'],
            ['admin.establishments.index', 'school', 'Établissements',     'admin.establishments.*'],
            ['admin.reports.index',        'flag',   'Signalements',       'admin.reports.*'],
            ['admin.stats',                'chart',  'Statistiques',       'admin.stats'],
            ['profile.edit',               'user',   'Mon profil',         'profile.*'],
        ],
    ];

    $items = $menus[$role] ?? $menus['student'];
@endphp

@foreach ($items as [$route, $icon, $label, $active])
    {{-- Un lien n'apparaît que si sa page existe déjà : tu peux ajouter des pages une par une --}}
    @if (Route::has($route))
        <a href="{{ route($route) }}" class="{{ request()->routeIs($active) ? 'is-active' : '' }}">
            <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons[$icon] !!}</svg>
            {{ $label }}
        </a>
    @endif
@endforeach
