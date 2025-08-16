@extends('layouts.app')

@section('content')
<h2>Liste des matchs</h2>

<a href="{{ route('games.create') }}">
    <button style="margin-bottom:1rem;">Créer un match</button>
</a>

@if(session('success'))
    <div style="color:green; margin-bottom:1rem;">
        {{ session('success') }}
    </div>
@endif

<table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse;">
    <thead style="background-color:#0d1b2a; color:#fff;">
        <tr>
            <th>Date et heure</th>
            <th>Lieu</th>
            <th>Équipe Domicile</th>
            <th>Équipe Extérieure</th>
            <th>Status</th>
            <th>Référé</th>
            <th>Compétition</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($games as $game)
        <tr>
            <td>{{ \Carbon\Carbon::parse($game->date)->format('d/m/Y H:i') }}</td>
            <td>{{ $game->place ?? '-' }}</td>
            <td>{{ $game->homeTeam->name ?? '-' }}</td>
            <td>{{ $game->awayTeam->name ?? '-' }}</td>
            <td>{{ $game->status ?? 'A_VENIR' }}</td>
            <td>{{ $game->referer ?? '-' }}</td>
            <td>{{ $game->competition ?? '-' }}</td>
            <td style="display:flex; gap:5px;">
                <a href="{{ route('games.edit', $game->id) }}">
                    <button style="background-color:#00b4d8; color:#fff; border:none; padding:0.3rem 0.6rem; border-radius:6px;">Éditer</button>
                </a>
                <form action="{{ route('games.destroy', $game->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background-color:#e63946; color:#fff; border:none; padding:0.3rem 0.6rem; border-radius:6px;"
                            onclick="return confirm('Voulez-vous vraiment supprimer ce match ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" style="text-align:center;">Aucun match disponible.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
