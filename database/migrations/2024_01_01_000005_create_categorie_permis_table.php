<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorie_permis', function (Blueprint $table) {
            $table->id('idCategorie');
            $table->string('nomCategorie', 50); // Ex: Permis E, Permis C, etc.
            $table->text('description')->nullable();
            $table->decimal('fraisInscription', 10, 2)->default(135000.00); // 135 000 FCFA par défaut
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorie_permis');
    }
};
