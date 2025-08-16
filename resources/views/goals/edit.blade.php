@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Modifier le But</h2>

    <form action="{{ route('goals.update', $goal->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom:1rem;">
            <label for="player_id">Joueur :</label><br>
            <select name="player_id" id="player_id" style="padding:0.5rem; border-radius:6px; border:none; width:100%;">
                @foreach($players as $player)
                    <option value="{{ $player->id }}" {{ $goal->player_id == $player->id ? 'selected' : '' }}>
                        {{ $player->full_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom:1rem;">
            <label for="minute">Minute :</label><br>
            <input type="number" name="minute" id="minute" value="{{ $goal->minute }}" min="0" style="padding:0.5rem; border-radius:6px; border:none; width:100%;">
        </div>

        <div style="margin-bottom:1rem;">
            <label for="game_id">Match :</label><br>
            <select name="game_id" id="game_id" style="padding:0.5rem; border-radius:6px; border:none; width:100%;">
                @foreach($games as $game)
                    <option value="{{ $game->id }}" {{ $goal->game_id == $game->id ? 'selected' : '' }}>
                        {{ $game->homeTeam->name }} vs {{ $game->awayTeam->name }} - {{ $game->date }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn">Modifier le But</button>
    </form>
</div>
@endsection
