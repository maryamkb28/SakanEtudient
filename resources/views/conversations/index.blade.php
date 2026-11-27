@extends('layouts.app')

@section('title', 'Messages')

@section('content')
    <section class="banner">
        <div class="banner-text">
            <h1>Messages</h1>
            <p>Échangez avec les propriétaires et les étudiants.</p>
        </div>
    </section>

    <div style="margin-top: 2rem; background: #fff; border-radius: 16px; border: 1px solid var(--line); overflow: hidden;">
        @forelse ($conversations as $conv)
            <a href="{{ route('conversations.show', $conv->id) }}" style="display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--line); text-decoration: none; color: inherit; transition: background 0.2s;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: var(--sun); display: flex; align-items: center; justify-content: center; font-weight: bold; color: #fff; font-size: 1.2rem;">
                        {{ mb_strtoupper(mb_substr($conv->other_name ?? 'Inconnu', 0, 1)) }}
                    </div>
                    <div>
                        <h3 style="margin: 0 0 0.25rem 0; font-size: 1.1rem; color: var(--ink);">{{ $conv->other_name ?? 'Utilisateur' }}</h3>
                        <p style="margin: 0; color: var(--muted); font-size: 0.9rem;">
                            {{ Str::limit($conv->last_message ?? 'Nouvelle conversation', 50) }}
                        </p>
                    </div>
                </div>
                <div style="text-align: right;">
                    <span style="font-size: 0.8rem; color: var(--muted);">{{ \Carbon\Carbon::parse($conv->updated_at)->diffForHumans() }}</span>
                    @if(($conv->unread_count ?? 0) > 0)
                        <span style="display: inline-block; margin-top: 0.5rem; background: #e74c3c; color: #fff; border-radius: 999px; padding: 0.2rem 0.5rem; font-size: 0.75rem; font-weight: bold;">
                            {{ $conv->unread_count }}
                        </span>
                    @endif
                </div>
            </a>
        @empty
            <div style="padding: 3rem; text-align: center;">
                <p style="color: var(--muted);">Vous n'avez aucune conversation pour le moment.</p>
                <a href="{{ route('listings.index') }}" style="display: inline-block; margin-top: 1rem; padding: 0.75rem 1.5rem; background: var(--ink); color: #fff; border-radius: 999px; text-decoration: none; font-weight: 600;">Trouver un logement</a>
            </div>
        @endforelse
    </div>
@endsection
