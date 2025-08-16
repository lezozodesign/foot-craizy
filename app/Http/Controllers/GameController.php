<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Team;
use Illuminate\Http\Request;
use Carbon\Carbon;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::with(['homeTeam', 'awayTeam'])->get();
        return view('games.index', compact('games'));
    }

    public function create()
    {
        $teams = Team::all();
        return view('games.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'home_team_id' => 'required|exists:teams,id',
            'away_team_id' => 'required|exists:teams,id|different:home_team_id',
            'date' => 'required|date',
            'time' => 'required',
            'place' => 'nullable|string|max:255',
            'status' => 'nullable|in:EN_COURS,TERMINE,A_VENIR,REPPORTER,ANNULE',
            'referer' => 'nullable|string|max:255',
            'competition' => 'nullable|string|max:255',
        ]);

        $datetime = Carbon::parse($request->date . ' ' . $request->time);

        Game::create([
            'home_team_id' => $request->home_team_id,
            'away_team_id' => $request->away_team_id,
            'date' => $datetime,
            'place' => $request->place,
            'status' => $request->status,
            'referer' => $request->referer,
            'competition' => $request->competition,
        ]);

        return redirect()->route('games.index')->with('success', 'Match créé avec succès.');
    }

    public function edit(Game $game)
    {
        $teams = Team::all();
        return view('games.edit', compact('game', 'teams'));
    }

    public function update(Request $request, Game $game)
    {
        $request->validate([
            'home_team_id' => 'required|exists:teams,id',
            'away_team_id' => 'required|exists:teams,id',
            'date' => 'required|date',
            'place' => 'nullable|string',
            'status' => 'required|in:A_VENIR,EN_COURS,TERMINE',
            'referer' => 'nullable|string',
            'competition' => 'nullable|string',
        ]);

        $datetime = Carbon::parse($request->date . ' ' . $request->time);

        $game->update([
            'home_team_id' => $request->home_team_id,
            'away_team_id' => $request->away_team_id,
            'date' => $datetime,
            'place' => $request->place,
            'status' => $request->status,
            'referer' => $request->referer,
            'competition' => $request->competition,
        ]);

        return redirect()->route('games.index')->with('success', 'Match mis à jour avec succès.');
    }

    public function destroy(Game $game)
    {
        $game->delete();
        return redirect()->route('games.index')->with('success', 'Match supprimé avec succès.');
    }
}
