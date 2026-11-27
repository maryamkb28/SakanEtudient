@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
    @php
        $labels = ['accepted' => 'acceptée', 'rejected' => 'refusée'];
    @endphp

    <h1 class="section-title" style="margin-top:0">Notifications</h1>

    <section class="panel" style="margin-top:1.25rem">
        <h2 class="panel-title">Messages non lus</h2>
        @forelse ($messages as $m)
            <a href="{{ route('conversations.show', $m->conversation_id) }}" class="row">
                <div class="row-main">
                    <h3>{{ $m->sender_name }}</h3>
                    <p>{{ $m->listing_title }} — {{ \Illuminate\Support\Str::limit($m->content, 90) }}</p>
                </div>
                <div class="row-side">
                    <span class="muted">{{ \Carbon\Carbon::parse($m->created_at)->format('d/m H:i') }}</span>
                </div>
            </a>
        @empty
            <p class="empty">Aucun nouveau message.</p>
        @endforelse
    </section>

    <section class="panel" style="margin-top:1.5rem">
        <h2 class="panel-title">Réponses à vos demandes de visite</h2>
        @forelse ($updates as $u)
            <a href="{{ route('requests.index') }}" class="row">
                <div class="row-main">
                    <h3>{{ $u->listing_title }}</h3>
                    <p>Votre demande pour le {{ \Carbon\Carbon::parse($u->proposed_date)->format('d/m/Y') }} a été {{ $labels[$u->status] ?? $u->status }}.</p>
                </div>
                <div class="row-side">
                    <span class="status status-{{ $u->status }}">{{ ucfirst($labels[$u->status] ?? $u->status) }}</span>
                </div>
            </a>
        @empty
            <p class="empty">Aucune réponse pour le moment.</p>
        @endforelse
    </section>
@endsection
