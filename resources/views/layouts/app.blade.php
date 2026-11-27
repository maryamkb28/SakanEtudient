<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SakanEtudiant') – SakanEtudiant</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600..800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    @stack('styles')
    @yield('styles')
</head>

<body>

@php
    $me = Auth::user();

    $meRole = $me
        ? ([
            'student' => 'Étudiant',
            'owner' => 'Propriétaire',
            'admin' => 'Administrateur'
        ][$me->role] ?? 'Étudiant')
        : null;
@endphp

@if ($me)

    {{-- ESPACE UTILISATEUR CONNECTÉ --}}

    <div class="shell">

        <aside class="side">

            <a href="{{ route('home') }}" class="side-brand" aria-label="SakanEtudiant, accueil">
                <img src="{{ asset('images/logo.png') }}" alt="" width="42" height="42">
                <span>SakanEtudiant</span>
            </a>

            <nav class="side-nav" aria-label="Navigation principale">
                @include('layouts.partials.sidebar-nav')
            </nav>

            <div class="side-user">

                <div class="avatar" aria-hidden="true">
                    {{ mb_strtoupper(mb_substr($me->name, 0, 1)) }}
                </div>

                <div class="side-who">
                    <strong>{{ $me->name }}</strong>
                    <span>{{ $meRole }}</span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="side-logout"
                            title="Se déconnecter"
                            aria-label="Se déconnecter">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9"/>
                        </svg>

                    </button>
                </form>

            </div>

        </aside>

        <main class="main">
            @yield('content')
        </main>

    </div>

@else

    {{-- ESPACE VISITEUR : LOGIN / REGISTER --}}

    <main class="guest-main">
        @yield('content')
    </main>

@endif

</body>
</html>
