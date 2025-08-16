@extends('layouts.app')

@section('content')
<h2>Liste des joueurs</h2>
<a href="{{ route('players.create') }}">
    <button style="margin-bottom:1rem;">Créer un joueur</button>
</a>

<table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse;">
    <thead style="background-color:#0d1b2a; color:#fff;">
        <tr>
            <th>Photo</th>
            <th>Nom complet</th>
            <th>Position</th>
            <th>Équipe</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($players as $player)
        <tr>
            <td>
                @if($player->image)
                    <img src="{{ asset('storage/' . $player->image) }}" alt="{{ $player->full_name }}" style="width:50px; border-radius:6px;">
                @else
                    <div style="width:50px; height:50px; background:#eee; border-radius:6px; display:flex; align-items:center; justify-content:center;">Pas de photo</div>
                @endif
            </td>
            <td>{{ $player->full_name }}</td>
            <td>{{ $player->position ?? 'Non défini' }}</td>
            <td>{{ $player->team->name ?? 'Non attribuée' }}</td>
            <td>
                <!-- Bouton Modifier -->
                <a href="{{ route('players.edit', $player->id) }}">
                    <button style="background-color:#00b4d8; color:#fff; border:none; padding:0.3rem 0.6rem; border-radius:6px; margin-right:5px;">Modifier</button>
                </a>

                <!-- Bouton Éditer (si tu veux un autre lien, par exemple show) -->
                <a href="{{ route('players.show', $player->id) }}">
                    <button style="background-color:#007f5f; color:#fff; border:none; padding:0.3rem 0.6rem; border-radius:6px; margin-right:5px;">Éditer</button>
                </a>

                <!-- Bouton Supprimer -->
                <form action="{{ route('players.destroy', $player->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background-color:#e63946; color:#fff; border:none; padding:0.3rem 0.6rem; border-radius:6px;"
                            onclick="return confirm('Voulez-vous vraiment supprimer ce joueur ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align:center;">Aucun joueur disponible.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
