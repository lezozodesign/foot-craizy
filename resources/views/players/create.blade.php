@extends('layouts.app')

@section('content')
    <h2>Ajouter un joueur</h2>
    <form action="{{ route('players.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label>Nom complet</label>
        <input type="text" name="full_name" required>

        <label>Équipe</label>
        <select name="team_id" required>
            @foreach($teams as $team)
                <option value="{{ $team->id }}">{{ $team->name }}</option>
            @endforeach
        </select>

        <label>Age</label>
        <input type="number" name="age" required>

        <label>Numéro (Bib)</label>
        <input type="number" name="bib">

        <label>Position</label>
        <input type="text" name="position">

        <label>Description</label>
        <textarea name="description"></textarea>

        <label>Photo du joueur</label>
        <input type="file" name="image">

        <label>Date de création</label>
        <input type="date" name="creation_date" required>

        <button type="submit">Enregistrer</button>
    </form>
@endsection
