<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;

    protected $table = 'players'; // correspond au nom exact de la table

    protected $fillable = [
        'team_id',
        'full_name',
        'age',
        'bib',
        'height',
        'weight',
        'description',
        'position',
        'speed',
        'image',
        'creation_date',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
