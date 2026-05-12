<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table des véhicules utilisés pour la formation
        Schema::create('vehicules', function (Blueprint $table) {
            $table->id('idVehicule');
            $table->string('nomVehicule', 100);
            $table->string('modeleVehicule', 100)->nullable();
            $table->string('immatriculation', 20)->unique();
            $table->boolean('disponible')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // Table des lieux de formation
        Schema::create('lieu_formations', function (Blueprint $table) {
            $table->id('idLieu');
            $table->string('nomLieu', 150);
            $table->string('localisation', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lieu_formations');
        Schema::dropIfExists('vehicules');
    }
};
