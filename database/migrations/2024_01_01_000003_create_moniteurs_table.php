<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('moniteurs', function (Blueprint $table) {
            $table->id('idMoniteur');
            // Clé étrangère vers personnes (héritage)
            $table->unsignedBigInteger('idPersonne');
            $table->foreign('idPersonne')->references('idPersonne')->on('personnes')->onDelete('cascade');

            $table->string('specialite', 100)->nullable(); // Ex: conduite, code, créneau
            $table->boolean('disponibilite')->default(true);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('moniteurs');
    }
};
