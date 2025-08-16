@extends('layouts.app')

@section('content')
<h2>⚽ Liste des Buts</h2>

<a href="{{ route('goals.create') }}">
    <button style="margin-bottom:1rem; background:#007f5f; color:#fff; border:none; padding:0.6rem 1rem; border-radius:8px;">
        ➕ Ajouter un But
    </button>
</a>

<table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse;">
    <thead style="background-color:#0d1b2a; color:#fff;">
        <tr>
            <th>Match</th>
            <th>Joueur</th>
            <th>Minute</th>
            <th>Commentaire</th>
            <th>Date d’ajout</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($goals as $goal)
        <tr>
            <td>{{ $goal->game->homeTeam->name }} vs {{ $goal->game->awayTeam->name }}</td>
            <td>{{ $goal->player->full_name }}</td>
            <td>{{ $goal->minute }}’</td>
            <td>{{ $goal->comment ?? '—' }}</td>
            <td>{{ $goal->created_at->format('d/m/Y H:i') }}</td>
            <td>
                <!-- Modifier -->
                <a href="{{ route('goals.edit', $goal->id) }}">
                    <button style="background:#00b4d8; color:#fff; border:none; padding:0.3rem 0.6rem; border-radius:6px; margin-right:5px;">
                        Modifier
                    </button>
                </a>

                <!-- Supprimer -->
                <form action="{{ route('goals.destroy', $goal->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background:#e63946; color:#fff; border:none; padding:0.3rem 0.6rem; border-radius:6px;"
                            onclick="return confirm('Voulez-vous vraiment supprimer ce but ?')">
                        Supprimer
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align:center;">Aucun but enregistré.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
