<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    /**
     * Liste toutes les équipes
     */
    public function index()
    {
        $teams = Team::all();
        return view('teams.index', compact('teams'));
    }

    /**
     * Formulaire création équipe
     */
    public function create()
    {
        return view('teams.create');
    }

    /**
     * Sauvegarde nouvelle équipe
     */
    public function store(Request $request)

    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'creation_date' => 'nullable|date',
        ]);

        // Upload du logo si présent
        $logoPath = null;
        if ($request->hasFile('image')) {
            $logoPath = $request->file('image')->store('teams', 'public');
        }

        // Création de l'équipe
        Team::create([
            'name' => $request->name,
            'description' => $request->description,
            'logo' => $logoPath,
            'creation_date' => $request->creation_date,
        ]);

        return redirect()->route('teams.index')->with('success', 'Équipe créée avec succès.');
    }


    /**
     * Formulaire édition équipe
     */
    public function edit(Team $team)
    {
        return view('teams.edit', compact('team'));
    }

    /**
     * Met à jour une équipe
     */
    public function update(Request $request, Team $team)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'creation_date' => 'nullable|date',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // Supprimer l'ancien logo si existe
            if ($team->logo && Storage::disk('public')->exists($team->logo)) {
                Storage::disk('public')->delete($team->logo);
            }
            $data['logo'] = $request->file('logo')->store('teams', 'public');
        }

        $team->update($data);

        return redirect()->route('teams.index')->with('success', 'Équipe mise à jour avec succès.');
    }

    /**
     * Supprime une équipe
     */
    public function destroy(Team $team)
    {
        if ($team->logo && Storage::disk('public')->exists($team->logo)) {
            Storage::disk('public')->delete($team->logo);
        }

        $team->delete();

        return redirect()->route('teams.index')->with('success', 'Équipe supprimée avec succès.');
    }

    /**
     * Affiche les détails d'une équipe
     */
    public function show(Team $team)
    {
        return view('teams.show', compact('team'));
    }
}
