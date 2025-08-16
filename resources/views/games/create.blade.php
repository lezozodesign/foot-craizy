@extends('layouts.app')

@section('content')
    <style>
        .form-container {
            max-width: 600px;
            margin: 2rem auto;
            background: #0d1b2a;
            padding: 2rem;
            border-radius: 12px;
            color: #fff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #00b4d8;
        }

        .form-container input,
        .form-container select,
        .form-container button {
            width: 100%;
            padding: 0.8rem;
            margin-bottom: 1rem;
            border-radius: 8px;
            border: none;
        }

        .form-container button {
            background-color: #00b4d8;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .form-container button:hover {
            background-color: #0096c7;
        }
    </style>

    <div class="form-container">
        <h2>Créer un Match</h2>

        @if ($errors->any())
            <div style="background-color:#d00000; padding:10px; margin-bottom:1rem; border-radius:6px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('games.store') }}" method="POST">
            @csrf
            <label>Date</label>
            <input type="date" name="date" required>

            <label>Heure</label>
            <input type="time" name="time" required>

            <label>Lieu</label>
            <input type="text" name="place">

            <label>Status</label>
            <select name="status" required>
                <option value="A_VENIR">À venir</option>
                <option value="EN_COURS">En cours</option>
                <option value="TERMINE">Terminé</option>
                <option value="REPPORTER">Reporté</option>
                <option value="ANNULE">Annulé</option>
            </select>


            <label>Arbitre</label>
            <input type="text" name="referer">

            <label>Compétition</label>
            <input type="text" name="competition">

            <label>Équipe à domicile</label>
            <select name="home_team_id" required>
                @foreach ($teams as $team)
                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                @endforeach
            </select>

            <label>Équipe à l'extérieur</label>
            <select name="away_team_id" required>
                @foreach ($teams as $team)
                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                @endforeach
            </select>

            <button type="submit">Créer</button>
        </form>
    </div>
@endsection
