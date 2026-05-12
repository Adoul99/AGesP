<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Types de session (code, créneau, conduite)
        Schema::create('type_sessions', function (Blueprint $table) {
            $table->id('idSession');
            $table->string('code', 30); // Ex: CODE, CRENEAU, CONDUITE
            $table->string('creneau', 50)->nullable(); // Plage horaire (matin, après-midi)
            $table->enum('conduite', ['theorique', 'pratique', 'examen'])->nullable();
            $table->timestamps();
        });

        // Sessions de formation
        Schema::create('session_formations', function (Blueprint $table) {
            $table->id('idSession');
            $table->date('dateDebut');
            $table->date('dateFin')->nullable();
            $table->enum('statutSession', [
                'planifiee',
                'en_cours',
                'terminee',
                'annulee'
            ])->default('planifiee');

            // Lien vers le lieu
            $table->unsignedBigInteger('idLieu')->nullable();
            $table->foreign('idLieu')->references('idLieu')->on('lieu_formations')->onDelete('set null');

            // Lien vers le type de session (optionnel)
            $table->unsignedBigInteger('idTypeSession')->nullable();
            $table->foreign('idTypeSession')->references('idSession')->on('type_sessions')->onDelete('set null');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_formations');
        Schema::dropIfExists('type_sessions');
    }
};
