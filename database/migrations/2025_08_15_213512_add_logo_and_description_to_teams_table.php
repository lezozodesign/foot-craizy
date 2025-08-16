<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            // Ajouter seulement si elles n'existent pas déjà
            if (!Schema::hasColumn('teams', 'logo')) {
                $table->string('logo')->nullable();
            }

            if (!Schema::hasColumn('teams', 'description')) {
                $table->text('description')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            if (Schema::hasColumn('teams', 'logo')) {
                $table->dropColumn('logo');
            }
            if (Schema::hasColumn('teams', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};
