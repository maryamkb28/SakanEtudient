<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SakanEtudiant – Le logement étudiant, près de votre établissement</title>
    <meta name="description" content="Trouvez une chambre, un studio ou un appartement près de votre établissement au Maroc. Annonces vérifiées, contact direct avec les propriétaires.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>

    {{-- ===== NAVBAR ===== --}}
    <div class="container">
        <header class="nav">
            <a href="{{ url('/') }}" class="brand" aria-label="SakanEtudiant, accueil">
                <span class="brand-mark">SE</span>
                SakanEtudiant
            </a>

            <nav class="nav-links" aria-label="Navigation principale">
                <a href="{{ url('/') }}">Accueil</a>
                <a href="{{ url('/logements') }}">Logements</a>
                <a href="#espaces">Espaces</a>
                <a href="#avantages">À propos</a>
            </nav>

            <div class="nav-actions">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn">Mon espace</a>
                    @else
                        <a href="{{ route('login') }}" class="link-quiet">Connexion</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn">S'inscrire</a>
                        @endif
                    @endauth
                @endif
            </div>
        </header>
    </div>

    <main>
        {{-- ===== HERO ===== --}}
        <div class="container">
            <div class="hero">
                <div class="hero-inner">
                    <h1>Un logement près de votre établissement, sans courir les annonces.</h1>
                    <p>Chambres, studios et appartements proposés directement par les propriétaires. Choisissez votre établissement, fixez votre budget, contactez par WhatsApp ou par messagerie.</p>
                </div>
            </div>
        </div>

        {{-- ===== RECHERCHE ===== --}}
        <div class="container search-wrap">
            <form class="search" action="{{ url('/logements') }}" method="GET" role="search">
                <div class="field">
                    <label for="city">Ville</label>
                    <select id="city" name="city">
                        <option value="">Toutes les villes</option>
                        @foreach (($cities ?? ['Sidi Bennour', 'El Jadida', 'Casablanca', 'Rabat', 'Fès', 'Marrakech', 'Settat']) as $city)
                            <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="establishment">Établissement</label>
                    <select id="establishment" name="establishment">
                        <option value="">Tous les établissements</option>
                        @foreach (($establishments ?? []) as $establishment)
                            <option value="{{ $establishment->id }}" @selected((string) request('establishment') === (string) $establishment->id)>
                                {{ $establishment->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="type">Type de logement</label>
                    <select id="type" name="type">
                        <option value="">Tous</option>
                        <option value="chambre" @selected(request('type') === 'chambre')>Chambre</option>
                        <option value="studio" @selected(request('type') === 'studio')>Studio</option>
                        <option value="appartement" @selected(request('type') === 'appartement')>Appartement</option>
                    </select>
                </div>

                <div class="field">
                    <label for="max_price">Budget max (MAD/mois)</label>
                    <input id="max_price" type="number" name="max_price" min="0" step="50" placeholder="1500" value="{{ request('max_price') }}">
                </div>

                <button type="submit" class="btn">Rechercher</button>
            </form>
            <p class="search-hint">Astuce : choisissez votre établissement pour voir les logements les plus proches.</p>
        </div>

        {{-- ===== AVANTAGES ===== --}}
        <section id="avantages">
            <div class="container">
                <div class="section-head">
                    <h2>Pensé pour l'étudiant qui arrive dans une nouvelle ville</h2>
                    <p>Vous ne connaissez pas les quartiers ? Vous voulez éviter les annonces douteuses ? Voici ce que SakanEtudiant change.</p>
                </div>

                <div class="features">
                    <article class="feature">
                        <div class="icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                        </div>
                        <h3>Recherche par établissement</h3>
                        <p>Indiquez votre école ou faculté : vous voyez les logements disponibles, leur prix mensuel et la distance à pied.</p>
                    </article>

                    <article class="feature">
                        <div class="icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>
                        </div>
                        <h3>Annonces vérifiées</h3>
                        <p>Chaque annonce est validée par un administrateur avant d'être publiée, et vous pouvez signaler toute annonce suspecte.</p>
                    </article>

                    <article class="feature">
                        <div class="icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-11.7 7L4 20l1.1-4.6A8 8 0 1 1 21 12z"/></svg>
                        </div>
                        <h3>Contact direct</h3>
                        <p>Écrivez au propriétaire par WhatsApp ou via la messagerie du site, et gardez vos favoris pour comparer.</p>
                    </article>
                </div>
            </div>
        </section>

        {{-- ===== TROIS ESPACES ===== --}}
        <section id="espaces">
            <div class="container">
                <div class="section-head">
                    <h2>Un espace pour chaque rôle</h2>
                    <p>Créez votre compte selon ce que vous venez faire sur la plateforme.</p>
                </div>

                <div class="roles">
                    <article class="role">
                        <h3>Étudiant</h3>
                        <ul>
                            <li>Rechercher et filtrer par budget, type et établissement</li>
                            <li>Consulter photos et détails</li>
                            <li>Enregistrer des logements en favoris</li>
                            <li>Contacter le propriétaire</li>
                        </ul>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn">Je cherche un logement</a>
                        @endif
                    </article>

                    <article class="role">
                        <h3>Propriétaire</h3>
                        <ul>
                            <li>Publier une annonce avec photos, prix et localisation</li>
                            <li>Modifier ou supprimer ses annonces</li>
                            <li>Recevoir les demandes des étudiants</li>
                            <li>Suivre ses annonces depuis un tableau de bord</li>
                        </ul>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-outline">Je publie un logement</a>
                        @endif
                    </article>

                    <article class="role">
                        <h3>Administrateur</h3>
                        <ul>
                            <li>Valider ou refuser les annonces</li>
                            <li>Gérer les comptes utilisateurs</li>
                            <li>Traiter les signalements</li>
                            <li>Consulter les statistiques</li>
                        </ul>
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-outline">Accès administration</a>
                        @endif
                    </article>
                </div>
            </div>
        </section>

        {{-- ===== BANDEAU PROPRIÉTAIRE ===== --}}
        <div class="container">
            <div class="cta">
                <div>
                    <h2>Vous avez une chambre ou un studio à louer ?</h2>
                    <p>Publiez votre annonce gratuitement et touchez directement les étudiants de votre ville.</p>
                </div>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn">Publier une annonce</a>
                @endif
            </div>
        </div>
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer>
        <div class="container footer-row">
            <span>© {{ date('Y') }} SakanEtudiant. Le logement étudiant au Maroc.</span>
            <nav class="footer-links" aria-label="Pied de page">
                <a href="{{ url('/logements') }}">Logements</a>
                <a href="#espaces">Espaces</a>
                <a href="#avantages">À propos</a>
            </nav>
        </div>
    </footer>

</body>
</html>
