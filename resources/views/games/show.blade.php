@extends('layouts.app')

@section('content')
<style>
    .team-card {
        max-width: 700px;
        margin: 2rem auto;
        background: #0d1b2a;
        padding: 2rem;
        border-radius: 12px;
        color: #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        text-align: center;
    }
    .team-card h2 {
        margin-bottom: 1rem;
        color: #00b4d8;
    }
    .team-card img {
        max-width: 200px;
        border-radius: 12px;
        margin-bottom: 1rem;
    }
    .team-card p {
        margin: 0.5rem 0;
        font-size: 1.1rem;
    }
    .players-list {
        margin-top: 1.5rem;
    }
    .players-list h3 {
        color: #ff9f1c;
        margin-bottom: 1rem;
    }
    .players-list ul {
        list-style: none;
        padding: 0;
    }
    .players-list li {
        padding: 0.5rem 0;
        border-bottom: 1px solid #00b4d8;
    }
</style>

<div class="team-card">
    <h2>{{ $team->name }}</h2>

    @if($team->logo)
        <img src="{{ asset('storage/' . $team->logo) }}" alt="{{ $team->name }}">
    @endif

    <p><strong>Date de création:</strong> {{ $team->creation_date }}</p>
    <p><strong>Description:</strong> {{ $team->description }}</p>

    <div class="players-list">
        <h3>Joueurs</h3>
        <ul>
            @foreach($team->players as $player)
                <li>
                    {{ $player->full_name }} - {{ $player->position ?? 'Non défini' }}
                    @if($player->image)
                        <br><img src="{{ asset('storage/' . $player->image) }}" alt="{{ $player->full_name }}" style="width:80px; border-radius:6px; margin-top:0.3rem;">
                    @endif
                </li>
            @endforeach
        </ul>
    </div>

    <div style="margin-top:1rem;">
        <a href="{{ route('teams.edit', $team->id) }}"><button style="background-color:#0096c7; color:#fff; padding:0.5rem 1rem; border:none; border-radius:6px;">Éditer</button></a>

        <form action="{{ route('teams.destroy', $team->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" style="background-color:#e63946; color:#fff; padding:0.5rem 1rem; border:none; border-radius:6px;"
                    onclick="return confirm('Voulez-vous vraiment supprimer cette équipe ?')">Supprimer</button>
        </form>
    </div>
</div>
@endsection
