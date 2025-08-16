<?php

use App\Enums\GamestatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_team_id')->constrained('teams')->onDelete('cascade');
            $table->foreignId('away_team_id')->constrained('teams')->onDelete('cascade');
            $table->dateTime('date'); // datetime pour stocker date + heure
            $table->string('place')->nullable();
            $table->enum('status', ['EN_COURS', 'TERMINE', 'A_VENIR', 'REPPORTER', 'ANNULE'])->nullable();
            $table->string('referer')->nullable();
            $table->string('competition')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
