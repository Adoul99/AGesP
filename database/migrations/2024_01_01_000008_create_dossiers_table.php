<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dossiers', function (Blueprint $table) {
            $table->id('idDossier');
            $table->string('nomDossier', 150)->nullable();
            $table->text('description')->nullable();
            $table->date('dateDepot');
            $table->enum('statutDossier', [
                'incomplet',
                'complet',
                'valide',
                'rejete'
            ])->default('incomplet');

            // Checklist des pièces obligatoires (6 pièces du cahier des charges)
            $table->boolean('formulaire_timbre')->default(false);   // Formulaire timbré DGTTM
            $table->boolean('visite_medicale')->default(false);     // Visite médicale OST (3 mois)
            $table->date('date_visite_medicale')->nullable();       // Pour contrôler la validité 3 mois
            $table->boolean('copie_cni')->default(false);           // Photocopie CIN
            $table->boolean('extrait_naissance')->default(false);   // Extrait de naissance légalisé
            $table->boolean('copie_permis_c')->default(false);      // Photocopie permis C
            $table->boolean('photos_identite')->default(false);     // 2 photos d'identité
            $table->tinyInteger('nb_photos')->default(0);           // Nombre de photos fournies

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dossiers');
    }
};
