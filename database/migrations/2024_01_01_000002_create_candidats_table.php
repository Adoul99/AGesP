<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidats', function (Blueprint $table) {
            $table->id('idCandidat');
            // Clé étrangère vers personnes (héritage)
            $table->unsignedBigInteger('idPersonne');
            $table->foreign('idPersonne')->references('idPersonne')->on('personnes')->onDelete('cascade');

            // Infos spécifiques au candidat permis E
            $table->date('dateNaissance');
            $table->string('lieuNaissance', 150);

            // Permis C (prérequis obligatoire)
            $table->string('numeroPermisC', 50);
            $table->date('dateDelivrancePermisC');
            $table->string('lieuDelivrancePermisC', 150);

            // Statut global du candidat
            $table->enum('statut', [
                'actif',
                'abandon',
                'ajourne',
                'decede',
                'reporte',
                'admis'
            ])->default('actif');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidats');
    }
};
