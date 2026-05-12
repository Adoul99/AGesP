<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id('idInscription');
            $table->date('dateInscription');
            $table->enum('statutInscription', [
                'en_attente',   // Dossier déposé, paiement non fait
                'active',       // Inscrit et payé
                'suspendue',    // Temporairement suspendue
                'terminee',     // Formation terminée
                'abandonnee',   // Abandon volontaire
                'reportee',     // Report de session
                'decedee'       // Cas de décès
            ])->default('en_attente');
            $table->date('dataDebut_formation')->nullable(); // Date de début effective

            // Candidat
            $table->unsignedBigInteger('idCandidat');
            $table->foreign('idCandidat')->references('idCandidat')->on('candidats')->onDelete('cascade');

            // Catégorie de permis
            $table->unsignedBigInteger('idCategorie');
            $table->foreign('idCategorie')->references('idCategorie')->on('categorie_permis')->onDelete('restrict');

            // Dossier lié
            $table->unsignedBigInteger('idDossier')->nullable();
            $table->foreign('idDossier')->references('idDossier')->on('dossiers')->onDelete('set null');

            // Groupe assigné
            $table->unsignedBigInteger('idGroupe')->nullable();
            $table->foreign('idGroupe')->references('idGroupe')->on('groupes')->onDelete('set null');

            $table->text('observations')->nullable(); // Notes sur cas particuliers
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
