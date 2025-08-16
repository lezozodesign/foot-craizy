@extends('layouts.app')
@section('content')
<div class="welcome-container">
    <h1>Bienvenue sur Foot Craizy</h1>
    <p>Votre plateforme dédiée au monde du football.</p>
</div>

<style>
.welcome-container {
    text-align: center;
    margin: 4rem auto;
    color: #fff;
}
.welcome-container h1 {
    font-size: 2.5rem;
    color: #00b4d8;
}
.welcome-container p {
    font-size: 1.2rem;
}
</style>

<!-- Tableau des équipes -->
<table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse;">
    <thead style="background-color:#0d1b2a; color:#fff;">
        <tr>
            <th>Logo</th>
            <th>Nom</th>
            <th>Description</th>
            <th>Date de création</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($teams as $team)
            <tr>
                <td style="text-align:center;">
                    @if ($team->logo && file_exists(public_path('storage/' . $team->logo)))
                        <img src="{{ asset('storage/' . $team->logo) }}" alt="{{ $team->name }}" style="width:50px; border-radius:6px;">
                    @else
                        <span>Aucune image</span>
                    @endif
                </td>
                <td>{{ $team->name }}</td>
                <td>{{ $team->description ?? '-' }}</td>
                <td>{{ $team->creation_date ?? '-' }}</td>
                <td style="text-align:center;">
                    <a href="{{ route('teams.show', $team->id) }}">
                        <button style="background-color:#00b4d8; color:#fff; border:none; padding:0.3rem 0.6rem; border-radius:6px;">Voir</button>
                    </a>

                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <a href="{{ route('teams.edit', $team->id) }}">
                            <button style="background-color:#0096c7; color:#fff; border:none; padding:0.3rem 0.6rem; border-radius:6px;">Éditer</button>
                        </a>
                        <form action="{{ route('teams.destroy', $team->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background-color:#e63946; color:#fff; border:none; padding:0.3rem 0.6rem; border-radius:6px;"
                                    onclick="return confirm('Voulez-vous vraiment supprimer cette équipe ?')">Supprimer</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align:center;">Aucune équipe disponible.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<!-- Tableau des matchs -->
<table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse; margin-top:2rem;">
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
            <td style="text-align:center;">
                <a href="{{ route('games.show', $game->id) }}">
                    <button style="background-color:#00b4d8; color:#fff; border:none; padding:0.3rem 0.6rem; border-radius:6px;">Voir</button>
                </a>

                @if(auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('games.edit', $game->id) }}">
                        <button style="background-color:#0096c7; color:#fff; border:none; padding:0.3rem 0.6rem; border-radius:6px;">Éditer</button>
                    </a>
                    <form action="{{ route('games.destroy', $game->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background-color:#e63946; color:#fff; border:none; padding:0.3rem 0.6rem; border-radius:6px;"
                                onclick="return confirm('Voulez-vous vraiment supprimer ce match ?')">Supprimer</button>
                    </form>
                @endif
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
