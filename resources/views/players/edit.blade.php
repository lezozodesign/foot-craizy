@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Modifier le Joueur</h2>

    <form action="{{ route('players.update', $player->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom:1rem;">
            <label for="full_name">Nom Complet :</label><br>
            <input type="text" name="full_name" id="full_name" value="{{ $player->full_name }}" style="padding:0.5rem; border-radius:6px; border:none; width:100%;">
        </div>

        <div style="margin-bottom:1rem;">
            <label for="age">Âge :</label><br>
            <input type="number" name="age" id="age" value="{{ $player->age }}" min="0" style="padding:0.5rem; border-radius:6px; border:none; width:100%;">
        </div>

        <div style="margin-bottom:1rem;">
            <label for="bib">Numéro de Maillot :</label><br>
            <input type="number" name="bib" id="bib" value="{{ $player->bib }}" style="padding:0.5rem; border-radius:6px; border:none; width:100%;">
        </div>

        <div style="margin-bottom:1rem;">
            <label for="height">Taille (cm) :</label><br>
            <input type="number" name="height" id="height" value="{{ $player->height }}" style="padding:0.5rem; border-radius:6px; border:none; width:100%;">
        </div>

        <div style="margin-bottom:1rem;">
            <label for="weight">Poids (kg) :</label><br>
            <input type="number" name="weight" id="weight" value="{{ $player->weight }}" style="padding:0.5rem; border-radius:6px; border:none; width:100%;">
        </div>

        <div style="margin-bottom:1rem;">
            <label for="position">Position :</label><br>
            <input type="text" name="position" id="position" value="{{ $player->position }}" style="padding:0.5rem; border-radius:6px; border:none; width:100%;">
        </div>

        <div style="margin-bottom:1rem;">
            <label for="speed">Vitesse :</label><br>
            <input type="number" name="speed" id="speed" value="{{ $player->speed }}" step="0.1" style="padding:0.5rem; border-radius:6px; border:none; width:100%;">
        </div>

        <div style="margin-bottom:1rem;">
            <label for="team_id">Équipe :</label><br>
            <select name="team_id" id="team_id" style="padding:0.5rem; border-radius:6px; border:none; width:100%;">
                @foreach($teams as $team)
                    <option value="{{ $team->id }}" {{ $player->team_id == $team->id ? 'selected' : '' }}>
                        {{ $team->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom:1rem;">
            <label for="image">Photo du Joueur :</label><br>
            <input type="file" name="image" id="image">
            @if($player->image)
                <div style="margin-top:0.5rem;">
                    <img src="{{ asset('storage/'.$player->image) }}" alt="{{ $player->full_name }}" style="width:120px; border-radius:6px;">
                </div>
            @endif
        </div>

        <div style="margin-bottom:1rem;">
            <label for="description">Description :</label><br>
            <textarea name="description" id="description" rows="3" style="padding:0.5rem; border-radius:6px; border:none; width:100%;">{{ $player->description }}</textarea>
        </div>

        <button type="submit" class="btn">Modifier le Joueur</button>
    </form>
</div>
@endsection
