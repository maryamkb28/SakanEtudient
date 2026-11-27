@extends('layouts.app')

@section('title', 'Mes demandes')

@section('content')
    <h1 class="section-title" style="margin-top:0">Mes demandes de visite</h1>

    @if (session('status'))
        <p class="alert">{{ session('status') }}</p>
    @endif

    @php
        $labels = ['pending' => 'En attente', 'accepted' => 'Acceptée', 'rejected' => 'Refusée'];
    @endphp

    <section class="panel" style="margin-top:1.25rem">
        @forelse ($requests as $r)
            <article class="row">
                <div class="row-main">
                    <h3><a href="{{ route('listings.show', $r->listing_id) }}">{{ $r->listing_title }}</a></h3>
                    <p>
                        {{ $r->neighborhood }}, {{ $r->city }} ·
                        visite souhaitée le {{ \Carbon\Carbon::parse($r->proposed_date)->format('d/m/Y') }}
                    </p>
                    @if ($r->message)
                        <p>« {{ $r->message }} »</p>
                    @endif
                </div>
                <div class="row-side">
                    <span class="status status-{{ $r->status }}">{{ $labels[$r->status] ?? $r->status }}</span>

                    @if ($r->status === 'pending')
                        <form method="POST" action="{{ route('requests.destroy', $r->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="link-danger">Annuler</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <p class="empty">
                Aucune demande pour le moment. Ouvrez une annonce et utilisez « Demander une visite ».<br>
                <a href="{{ route('listings.index') }}" class="card-link">Parcourir les logements</a>
            </p>
        @endforelse
    </section>
@endsection
