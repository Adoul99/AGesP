<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Candidat;
use App\Models\Personne;
use Illuminate\Support\Facades\DB;

class CandidatForm extends Component
{
    // Propriétés liées au formulaire (Saisie)
    public string $nom, $prenom, $telephone, $dateNaissance, $genre, $numeroPermisC;

    // Utilisation des règles de validation déjà définies dans ton modèle
    protected function rules()
    {
        return [
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'telephone' => 'required|string|max:20',
            'dateNaissance' => 'required|date|before:-21 years', // Obligatoire pour le permis E
            'genre' => 'required|in:M,F',
            'numeroPermisC' => 'required|string|unique:candidats,numeroPermisC',
        ];
    }

    public function save()
    {
        $this->validate();

        DB::transaction(function () {
            // 1. Création de la personne
            $personne = Personne::create([
                'nom' => $this->nom,
                'prenom' => $this->prenom,
                'telephone' => $this->telephone,
                'dateNaissance' => $this->dateNaissance,
                'genre' => $this->genre,
            ]);

            // 2. Création du candidat lié
            Candidat::create([
                'idPersonne' => $personne->idPersonne,
                'numeroPermisC' => $this->numeroPermisC,
                'statut' => 'actif',
            ]);
        });

        session()->flash('message', 'Candidat enregistré avec succès !');
        $this->reset(); // Vide le formulaire
    }

    public function render()
    {
        return view('livewire.candidat-form');
    }
}