<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class teamsgame extends Model
{
     protected $fillable = [
        'team_id',
        'game_id',
    ];

    public function games():BelongsTo {
        return $this->belongsTo[game::class];
    }

     public function team(): BelongsTo
    {
        return $this->belongsTo(team::class);
    }
}
