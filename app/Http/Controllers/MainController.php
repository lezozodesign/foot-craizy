<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Team;
use Illuminate\Http\Request;
class MainController extends Controller
{
    public function home()
    {
        $teams = Team::all();
        $games = Game::with(['homeTeam', 'awayTeam'])->get(); // Récupère tous les matchs avec les équipes liées

        return view('home', compact('teams', 'games'));
    }

    public function register() {
        return view('auth.register');
    }

    public function login() {
        return view('auth.login');
    }

    public function profile() {
        return view('profile');
    }
}
