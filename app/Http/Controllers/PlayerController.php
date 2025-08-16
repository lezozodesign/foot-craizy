<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlayerController extends Controller
{
    // Liste des joueurs
    public function index()
    {
        $players = Player::with('team')->get(); // Charge les équipes pour affichage
        return view('players.index', compact('players'));
    }

    // Formulaire d'ajout
    public function create()
    {
        $teams = Team::all(); // Pour le select des équipes
        return view('players.create', compact('teams'));
    }

    // Enregistrement d'un joueur
    public function store(Request $request)
    {
        $request->validate([
            'full_name'     => 'required|string|max:255',
            'team_id'       => 'required|exists:teams,id',
            'age'           => 'nullable|integer',
            'bib'           => 'nullable|integer',
            'position'      => 'nullable|string|max:100',
            'description'   => 'nullable|string',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'creation_date' => 'required|date',
        ]);

        $data = $request->only([
            'full_name', 'team_id', 'age', 'bib', 'position', 'description', 'creation_date'
        ]);

        // Upload de la photo si fournie
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('players', 'public');
        }

        Player::create($data);

        return redirect()->route('players.index')->with('success', 'Joueur ajouté avec succès.');
    }

    // Voir un joueur
    public function show(Player $player)
    {
        return view('players.show', compact('player'));
    }

    // Formulaire d'édition
    public function edit(Player $player)
    {
        $teams = Team::all();
        return view('players.edit', compact('player', 'teams'));
    }

    // Mise à jour d'un joueur
    public function update(Request $request, Player $player)
    {
        $request->validate([
            'full_name'     => 'required|string|max:255',
            'team_id'       => 'required|exists:teams,id',
            'age'           => 'nullable|integer',
            'bib'           => 'nullable|integer',
            'position'      => 'nullable|string|max:100',
            'description'   => 'nullable|string',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'creation_date' => 'required|date',
        ]);

        $data = $request->only([
            'full_name', 'team_id', 'age', 'bib', 'position', 'description', 'creation_date'
        ]);

        if ($request->hasFile('image')) {
            if ($player->image && Storage::disk('public')->exists($player->image)) {
                Storage::disk('public')->delete($player->image);
            }
            $data['image'] = $request->file('image')->store('players', 'public');
        }

        $player->update($data);

        return redirect()->route('players.index')->with('success', 'Joueur mis à jour avec succès.');
    }

    // Suppression
    public function destroy(Player $player)
    {
        if ($player->image && Storage::disk('public')->exists($player->image)) {
            Storage::disk('public')->delete($player->image);
        }

        $player->delete();

        return redirect()->route('players.index')->with('success', 'Joueur supprimé avec succès.');
    }
}
