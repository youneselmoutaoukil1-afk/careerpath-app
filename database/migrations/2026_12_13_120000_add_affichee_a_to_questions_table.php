<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Anti-triche : on enregistre l'heure où chaque question est affichée
// pour vérifier que l'étudiant répond en moins de 30 secondes.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->timestamp('affichee_a')->nullable()->after('reponse_etudiant');
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn('affichee_a');
        });
    }
};
