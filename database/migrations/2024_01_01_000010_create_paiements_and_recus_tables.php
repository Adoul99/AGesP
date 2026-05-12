<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table des paiements
        Schema::create('paiements', function (Blueprint $table) {
            $table->id('idPaiement');
            $table->decimal('montant', 12, 2);
            $table->date('datePaiement');
            $table->enum('modePaiement', [
                'especes',
                'cheque',
                'virement',
                'mobile_money'
            ])->default('especes');
            $table->string('referencePaiement', 100)->nullable(); // Numéro chèque ou référence virement
            $table->enum('statutPaiement', [
                'en_attente',
                'valide',
                'annule',
                'rembourse'
            ])->default('valide');

            // Lié à une inscription (1,2 paiements possible = acompte + solde)
            $table->unsignedBigInteger('idInscription');
            $table->foreign('idInscription')->references('idInscription')->on('inscriptions')->onDelete('cascade');

            // Enregistré par (utilisateur système)
            $table->unsignedBigInteger('enregistrePar')->nullable();
            $table->foreign('enregistrePar')->references('id')->on('users')->onDelete('set null');

            $table->text('observations')->nullable();
            $table->timestamps();
        });

        // Table des reçus
        Schema::create('recus', function (Blueprint $table) {
            $table->id('idRecus');
            $table->decimal('montant', 12, 2);
            $table->date('dateRecus');
            $table->string('numeroRecu', 50)->unique(); // Numéro séquentiel du reçu

            // Lié à un paiement
            $table->unsignedBigInteger('idPaiement');
            $table->foreign('idPaiement')->references('idPaiement')->on('paiements')->onDelete('cascade');

            // Lié aussi directement au candidat (via diagramme)
            $table->unsignedBigInteger('idCandidat');
            $table->foreign('idCandidat')->references('idCandidat')->on('candidats')->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recus');
        Schema::dropIfExists('paiements');
    }
};
