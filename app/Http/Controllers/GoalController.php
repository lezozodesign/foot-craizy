<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use App\Models\Goal;
use App\Models\Player;
use App\Models\Match;

class GoalController extends Controller
{
    public function index()
    {
        $goals = Goal::with(['game.homeTeam', 'game.awayTeam', 'player'])->get();
        return view('goals.index', compact('goals'));
    }

    public function create()
    {
        $games = Game::with(['homeTeam', 'awayTeam'])->get();
        $players = Player::all();

        return view('goals.create', compact('games', 'players'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'game_id' => 'required|exists:games,id',
            'player_id' => 'required|exists:players,id',
            'minute' => 'nullable|integer',
            'comment' => 'nullable|string',
        ]);

        Goal::create($request->all());

        return redirect()->route('goals.index')->with('success', 'But ajouté avec succès.');
    }

    public function edit($id)
    {
        $goal = Goal::findOrFail($id); // récupère le but à éditer
        $games = Game::with(['homeTeam', 'awayTeam'])->get();
        $players = Player::all();

        return view('goals.edit', compact('goal', 'games', 'players'));
    }


    public function destroy($id)
    {
        $goal = Goal::findOrFail($id); // récupère le but
        $goal->delete();               // supprime la ligne
        return redirect()->route('goals.index')->with('success', 'But supprimé avec succès.');
    }
}
