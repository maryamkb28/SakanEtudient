<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') – SakanEtudiant</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="top">
        <a href="{{ url('/') }}" class="brand" aria-label="SakanEtudiant, accueil">
            <span class="brand-mark">SE</span> SakanEtudiant
        </a>
    </div>

    <main>
        <div class="card">
            @yield('content')
        </div>
    </main>
</body>
</html>
