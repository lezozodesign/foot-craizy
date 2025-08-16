<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'home_team_id',
        'away_team_id',
        'date',
        'place',
        'status',
        'referer',
        'competition',
    ];

    // Relation avec l'équipe à domicile
    public function homeTeam()
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    // Relation avec l'équipe extérieure
    public function awayTeam()
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }
}
