@extends('layouts.app')

@section('content')
    <h2 style="text-align:center; margin:2rem 0;">Liste des équipes</h2>

    <div style="text-align:center; margin-bottom:2rem;">
        <a href="{{ route('teams.create') }}">
            <button style="padding:0.5rem 1rem; background-color:#00b4d8; color:#fff; border:none; border-radius:6px; cursor:pointer;">
                Créer une équipe
            </button>
        </a>
    </div>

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
                        <a href="{{ route('teams.edit', $team->id) }}">
                            <button style="background-color:#0096c7; color:#fff; border:none; padding:0.3rem 0.6rem; border-radius:6px;">Éditer</button>
                        </a>
                        <form action="{{ route('teams.destroy', $team->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background-color:#e63946; color:#fff; border:none; padding:0.3rem 0.6rem; border-radius:6px;"
                                    onclick="return confirm('Voulez-vous vraiment supprimer cette équipe ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">Aucune équipe disponible.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
