@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Détails du But</h2>

    <p><strong>Joueur :</strong> {{ $goal->player->full_name }}</p>
    <p><strong>Match :</strong> {{ $goal->game->homeTeam->name }} vs {{ $goal->game->awayTeam->name }}</p>
    <p><strong>Minute :</strong> {{ $goal->minute }}'</p>
    <p><strong>Équipe :</strong> {{ $goal->player->team->name }}</p>

    <a href="{{ route('goals.edit', $goal->id) }}" class="btn">Modifier</a>
</div>
@endsection
