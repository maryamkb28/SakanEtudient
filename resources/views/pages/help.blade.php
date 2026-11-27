@extends('layouts.app')

@section('title', 'Aide')

@section('content')
    <h1 class="section-title" style="margin-top:0">Aide</h1>
    <p class="muted" style="margin-top:.5rem">Les réponses aux questions les plus fréquentes.</p>

    <section class="panel faq" style="margin-top:1.5rem">
        <details>
            <summary>Comment trouver un logement près de mon établissement ?</summary>
            <p>Ouvrez « Logements », choisissez votre ville puis votre établissement, fixez votre budget et cliquez sur « Filtrer ».</p>
        </details>

        <details>
            <summary>Comment enregistrer un logement pour plus tard ?</summary>
            <p>Cliquez sur le cœur de l'annonce. Retrouvez-la ensuite dans « Mes favoris » pour comparer vos choix.</p>
        </details>

        <details>
            <summary>Comment contacter un propriétaire ?</summary>
            <p>Depuis la page de l'annonce, utilisez « Envoyer un message » (messagerie du site) ou « Écrire sur WhatsApp » si le propriétaire a donné son numéro.</p>
        </details>

        <details>
            <summary>Comment demander une visite ?</summary>
            <p>Sur la page de l'annonce, choisissez une date dans « Demander une visite ». Suivez la réponse dans « Mes demandes ».</p>
        </details>

        <details>
            <summary>Comment éviter les arnaques ?</summary>
            <p>Ne payez jamais avant d'avoir visité, demandez un contrat écrit et vérifiez que la personne qui vous répond est bien le propriétaire de l'annonce.</p>
        </details>

        <details>
            <summary>Comment trouver un colocataire ?</summary>
            <p>Ouvrez « Colocation », publiez votre recherche (ville, budget, préférences) ou contactez une annonce existante.</p>
        </details>

        <details>
            <summary>Comment modifier mon numéro de téléphone ?</summary>
            <p>Allez dans « Mon profil » et mettez à jour vos informations.</p>
        </details>
    </section>
@endsection
