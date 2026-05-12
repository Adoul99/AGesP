<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table des examens (sessions d'examen organisées)
        Schema::create('examens', function (Blueprint $table) {
            $table->id('idExamen');
            $table->string('libelle', 150); // Ex: "Examen code session mars 2025"
            $table->date('dateDebut');
            $table->date('dateFin')->nullable();
            $table->enum('typeExamen', [
                'code',
                'creneau',
                'conduite'
            ]);
            $table->enum('statutExamen', [
                'programme',
                'en_cours',
                'termine',
                'annule'
            ])->default('programme');

            // Un examen est lié à une programmation
            $table->unsignedBigInteger('idProgrammation')->nullable();
            // FK ajoutée après création de la table programmations

            $table->timestamps();
        });

        // Table des évaluations individuelles (résultat d'un candidat à un examen)
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id('idEvaluation');
            $table->date('dateEvaluation');
            $table->decimal('resultat', 5, 2)->nullable(); // Note obtenue
            $table->enum('statut', [
                'admis',
                'ajourne',
                'abandon',
                'absent',
                'elimine'
            ]);

            // Lié à une inscription (le candidat via son inscription)
            $table->unsignedBigInteger('idInscription');
            $table->foreign('idInscription')->references('idInscription')->on('inscriptions')->onDelete('cascade');

            // Lié à un examen
            $table->unsignedBigInteger('idExamen');
            $table->foreign('idExamen')->references('idExamen')->on('examens')->onDelete('cascade');

            // Type d'examen évalué (redondant avec examen mais pratique pour requêtes)
            $table->enum('typeEvaluation', ['code', 'creneau', 'conduite']);

            // Pour le code : date d'expiration (18 mois de validité)
            $table->date('dateExpirationCode')->nullable();

            $table->text('observations')->nullable();
            $table->timestamps();

            // Un candidat ne peut avoir qu'une évaluation par examen
            $table->unique(['idInscription', 'idExamen']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
        Schema::dropIfExists('examens');
    }
};
