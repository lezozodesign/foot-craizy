@extends('layouts.app')

@section('content')
<style>
    .form-container {
        max-width: 600px;
        margin: 2rem auto;
        background: #0d1b2a;
        padding: 2rem;
        border-radius: 12px;
        color: #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }
    .form-container h2 {
        text-align: center;
        margin-bottom: 1.5rem;
        color: #00b4d8;
    }
    .form-container input, .form-container select, .form-container button {
        width: 100%;
        padding: 0.8rem;
        margin-bottom: 1rem;
        border-radius: 8px;
        border: none;
    }
    .form-container button {
        background-color: #00b4d8;
        color: #fff;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }
    .form-container button:hover {
        background-color: #0096c7;
    }
</style>

<div class="form-container">
    <h2>Modifier le Match</h2>

    @if ($errors->any())
        <div style="background-color:#d00000; padding:10px; margin-bottom:1rem; border-radius:6px;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('games.update', $game->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Date</label>
        <input type="date" name="date" value="{{ $game->date->format('Y-m-d') }}" required>

        <label>Heure</label>
        <input type="time" name="time" value="{{ $game->date->format('H:i') }}" required>

        <label>Lieu</label>
        <input type="text" name="place" value="{{ $game->place }}">

        <label>Status</label>
        <select name="status">
            <option value="A_VENIR" {{ $game->status=='A_VENIR'?'selected':'' }}>À venir</option>
            <option value="EN_COURS" {{ $game->status=='EN_COURS'?'selected':'' }}>En cours</option>
            <option value="TERMINE" {{ $game->status=='TERMINE'?'selected':'' }}>Terminé</option>
            <option value="REPPORTER" {{ $game->status=='REPPORTER'?'selected':'' }}>Reporté</option>
            <option value="ANNULE" {{ $game->status=='ANNULE'?'selected':'' }}>Annulé</option>
        </select>

        <label>Arbitre</label>
        <input type="text" name="referer" value="{{ $game->referer }}">

        <label>Compétition</label>
        <input type="text" name="competition" value="{{ $game->competition }}">

        <label>Équipe à domicile</label>
        <select name="home_team_id" required>
            @foreach($teams as $team)
                <option value="{{ $team->id }}" {{ $game->home_team_id==$team->id?'selected':'' }}>{{ $team->name }}</option>
            @endforeach
        </select>

        <label>Équipe à l'extérieur</label>
        <select name="away_team_id" required>
            @foreach($teams as $team)
                <option value="{{ $team->id }}" {{ $game->away_team_id==$team->id?'selected':'' }}>{{ $team->name }}</option>
            @endforeach
        </select>

        <button type="submit">Mettre à jour</button>
    </form>
</div>
@endsection
