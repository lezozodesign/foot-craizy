@extends('layouts.app')

@section('content')
<style>
    body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #0d1b2a, #1b4332);
    color: #fff;
    margin: 0;
    padding: 0;
}

.form-container {
    max-width: 600px;
    margin: 50px auto;
    background: rgba(255, 255, 255, 0.08);
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
}

h2 {
    text-align: center;
    color: #00ff87;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
}

select,
input,
textarea {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: none;
    outline: none;
    font-size: 15px;
}

select, input {
    background: #fff;
    color: #000;
}

textarea {
    background: #f8f8f8;
    color: #000;
    resize: none;
}

.btn-submit {
    width: 100%;
    background: #00ff87;
    color: #0d1b2a;
    border: none;
    padding: 12px;
    font-size: 16px;
    font-weight: bold;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-submit:hover {
    background: #06d6a0;
    transform: scale(1.03);
}

</style>

<div class="form-container">
    <h2>➕ Ajouter un But</h2>

    <form action="{{ route('goals.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="game">Match</label>
            <select name="game_id" id="game" required>
                @foreach($games as $game)
                    <option value="{{ $game->id }}">
                        {{ $game->homeTeam->name }} vs {{ $game->awayTeam->name }} - {{ $game->date }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="player">Joueur</label>
            <select name="player_id" id="player" required>
                @foreach($players as $player)
                    <option value="{{ $player->id }}">{{ $player->full_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="minute">Minute</label>
            <input type="number" id="minute" name="minute" placeholder="Ex: 45" min="0">
        </div>

        <div class="form-group">
            <label for="comment">Commentaire</label>
            <textarea id="comment" name="comment" rows="3" placeholder="Ex: But sur coup franc, penalty..."></textarea>
        </div>

        <button type="submit" style="background:#007f5f; color:#fff; border:none; padding:0.6rem 1rem; border-radius:8px;">
            Ajouter le But
        </button>
    </form>
</div>
@endsection
