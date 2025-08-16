<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = [
        'name',
        'creation_date',
        'description',
        'logo',
    ];

    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    public function teamGames(): HasMany
    {
        return $this->hasMany(TeamsGame::class);
    }

    public function homeGames()
    {
        return $this->hasMany(Game::class, 'home_team_id');
    }
}
