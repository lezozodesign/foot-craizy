<?php

use App\Models\Team;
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
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->onDelete('cascade'); // clé étrangère
            $table->string("full_name");
            $table->integer("age");
            $table->integer("bib")->default(0);
            $table->unsignedSmallInteger("height")->default(1);
            $table->unsignedSmallInteger("weight")->default(50);
            $table->text("description")->nullable();
            $table->string("position")->nullable();
            $table->float("speed")->default(10);
            $table->string("image")->nullable();
            $table->date("creation_date");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
