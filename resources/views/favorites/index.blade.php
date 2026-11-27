@extends('layouts.app')

@section('title', 'Mes favoris')

@section('content')
    <section class="banner">
        <div class="banner-text">
            <h1>Mes favoris</h1>
            <p>Retrouvez ici les logements que vous avez enregistrés.</p>
        </div>
    </section>

    <div class="listings-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
        @forelse ($favorites as $listing)
            <article class="card" style="background: #fff; border: 1px solid var(--line); border-radius: 16px; padding: 1.5rem; display: flex; flex-direction: column;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                    <div>
                        <h3 style="margin: 0 0 0.5rem 0; font-size: 1.2rem; font-weight: 700;">{{ $listing->title }}</h3>
                        <p style="margin: 0; color: var(--muted); font-size: 0.9rem;">
                            {{ ucfirst($listing->type) }} · {{ $listing->neighborhood }}, {{ $listing->city }}
                        </p>
                    </div>
                    {{-- Bouton pour retirer des favoris --}}
                    <form method="POST" action="{{ route('favorites.toggle', $listing->id) }}">
                        @csrf
                        <button type="submit" style="background: none; border: none; cursor: pointer; color: #e74c3c; padding: 0.5rem;" title="Retirer des favoris">
                            <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" stroke="currentColor" stroke-width="2">
                                <path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>
                            </svg>
                        </button>
                    </form>
                </div>

                <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <strong style="font-size: 1.1rem;">{{ number_format($listing->price, 0, ',', ' ') }} MAD</strong>
                        <span style="color: var(--muted); font-size: 0.9rem;">/ mois</span>
                    </div>
                    <a href="{{ route('listings.show', $listing->id) }}" style="color: var(--ink); font-weight: 600; text-decoration: none;">Voir le détail →</a>
                </div>
            </article>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: #fff; border-radius: 16px; border: 1px solid var(--line);">
                <p style="color: var(--muted); font-size: 1.1rem;">Vous n'avez pas encore de favoris.</p>
                <a href="{{ route('listings.index') }}" style="display: inline-block; margin-top: 1rem; padding: 0.75rem 1.5rem; background: var(--ink); color: #fff; border-radius: 999px; text-decoration: none; font-weight: 600;">Parcourir les logements</a>
            </div>
        @endforelse
    </div>
@endsection
