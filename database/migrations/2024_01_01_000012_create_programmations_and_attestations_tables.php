<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table des programmations (planning des examens)
        Schema::create('programmations', function (Blueprint $table) {
            $table->id('idProgrammation');
            $table->date('dateDebut');
            $table->date('dateFin')->nullable();
            $table->enum('typeExamen', ['code', 'creneau', 'conduite']);
            $table->text('description')->nullable();

            // Lié à un moniteur (1..*)
            $table->unsignedBigInteger('idMoniteur');
            $table->foreign('idMoniteur')->references('idMoniteur')->on('moniteurs')->onDelete('restrict');

            // Lié à un examen (1..*)
            $table->unsignedBigInteger('idExamen')->nullable();
            $table->foreign('idExamen')->references('idExamen')->on('examens')->onDelete('set null');

            $table->timestamps();
        });

        // Maintenant on peut ajouter la FK sur examens -> programmations
        Schema::table('examens', function (Blueprint $table) {
            $table->foreign('idProgrammation')->references('idProgrammation')->on('programmations')->onDelete('set null');
        });

        // Table des attestations de succès
        Schema::create('attestations', function (Blueprint $table) {
            $table->id('idAttestation');
            $table->date('dateDelivrance');
            $table->string('numeroAttestation', 100)->unique(); // Numéro officiel
            $table->enum('statut', [
                'generee',
                'imprimee',
                'delivree'
            ])->default('generee');

            // Lié à un candidat (via Personne dans le diagramme)
            $table->unsignedBigInteger('idCandidat');
            $table->foreign('idCandidat')->references('idCandidat')->on('candidats')->onDelete('cascade');

            // Lié à l'inscription correspondante
            $table->unsignedBigInteger('idInscription')->nullable();
            $table->foreign('idInscription')->references('idInscription')->on('inscriptions')->onDelete('set null');

            // Enregistré par
            $table->unsignedBigInteger('genereePar')->nullable();
            $table->foreign('genereePar')->references('id')->on('users')->onDelete('set null');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('examens', function (Blueprint $table) {
            $table->dropForeign(['idProgrammation']);
        });
        Schema::dropIfExists('attestations');
        Schema::dropIfExists('programmations');
    }
};
