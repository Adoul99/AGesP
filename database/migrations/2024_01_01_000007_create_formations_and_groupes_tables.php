<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table des formations
        Schema::create('formations', function (Blueprint $table) {
            $table->id('idFormation');
            $table->date('dateDebut');
            $table->date('dateFin')->nullable();
            $table->enum('typeFormation', [
                'theorique',  // Cours théoriques
                'code',       // Examen du code
                'creneau',    // Examen du créneau
                'conduite'    // Conduite en circulation
            ]);
            $table->string('lieu', 255)->nullable();

            // Lien vers la session de formation
            $table->unsignedBigInteger('idSession')->nullable();
            $table->foreign('idSession')->references('idSession')->on('session_formations')->onDelete('set null');

            // Véhicule utilisé (optionnel pour les théoriques)
            $table->unsignedBigInteger('idVehicule')->nullable();
            $table->foreign('idVehicule')->references('idVehicule')->on('vehicules')->onDelete('set null');

            $table->timestamps();
        });

        // Table des groupes de candidats
        Schema::create('groupes', function (Blueprint $table) {
            $table->id('idGroupe');
            $table->string('nomGroupe', 100);
            $table->date('dateDebutFormation')->nullable();

            // Un groupe appartient à une session de formation
            $table->unsignedBigInteger('idSession');
            $table->foreign('idSession')->references('idSession')->on('session_formations')->onDelete('cascade');

            $table->timestamps();
        });

        // Table pivot : moniteurs <-> sessions (1,2 moniteurs par session)
        Schema::create('moniteur_session', function (Blueprint $table) {
            $table->unsignedBigInteger('idMoniteur');
            $table->unsignedBigInteger('idSession');
            $table->foreign('idMoniteur')->references('idMoniteur')->on('moniteurs')->onDelete('cascade');
            $table->foreign('idSession')->references('idSession')->on('session_formations')->onDelete('cascade');
            $table->primary(['idMoniteur', 'idSession']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('moniteur_session');
        Schema::dropIfExists('groupes');
        Schema::dropIfExists('formations');
    }
};
