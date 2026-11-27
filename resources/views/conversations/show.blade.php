@extends('layouts.app')

@section('title', 'Conversation')

@section('content')
    <div style="max-width: 800px; margin: 0 auto; margin-top: 2rem;">
        {{-- En-tête --}}
        <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
            <a href="{{ route('conversations.index') }}" style="text-decoration: none; color: var(--muted); font-weight: 600;">← Retour</a>
            <h2 style="margin: 0;">Conversation</h2>
        </div>

        {{-- Zone des messages --}}
        <div style="background: #fff; border: 1px solid var(--line); border-radius: 16px; padding: 1.5rem; height: 500px; overflow-y: auto; display: flex; flex-direction: column; gap: 1rem;">
            @forelse ($messages as $m)
                @php
                    $isMe = $m->sender_id === auth()->id();
                @endphp
                <div style="display: flex; flex-direction: column; align-items: {{ $isMe ? 'flex-end' : 'flex-start' }};">
                    <div style="max-width: 75%; padding: 0.75rem 1rem; border-radius: 12px; background: {{ $isMe ? 'var(--ink)' : '#f0f2f0' }}; color: {{ $isMe ? '#fff' : 'inherit' }};">
                        {!! nl2br(e($m->content)) !!}
                    </div>
                    <span style="font-size: 0.75rem; color: var(--muted); margin-top: 0.25rem;">
                        {{ \Carbon\Carbon::parse($m->created_at)->format('H:i') }}
                    </span>
                </div>
            @empty
                <p style="text-align: center; color: var(--muted); margin: auto;">Envoyez le premier message !</p>
            @endforelse
        </div>

        {{-- Formulaire d'envoi --}}
        <form method="POST" action="{{ route('conversations.send', $conversation->id) }}" style="margin-top: 1rem; display: flex; gap: 1rem;">
            @csrf
            <input type="text" name="body" placeholder="Écrivez votre message..." required style="flex: 1; padding: 0.75rem 1rem; border: 1px solid var(--line); border-radius: 999px; font-family: inherit; font-size: 1rem;">
            <button type="submit" style="padding: 0.75rem 1.5rem; background: var(--ink); color: #fff; border: none; border-radius: 999px; font-weight: 600; cursor: pointer;">Envoyer</button>
        </form>
    </div>
@endsection
