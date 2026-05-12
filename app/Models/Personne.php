<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Personne extends Model
{
    protected $primaryKey = 'idPersonne';

    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'email',
        'adress',
        'type',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // -------------------------------------------------------
    // Accesseurs
    // -------------------------------------------------------

    public function getNomCompletAttribute(): string
    {
        return strtoupper($this->nom) . ' ' . ucfirst(strtolower($this->prenom));
    }

    // -------------------------------------------------------
    // Relations
    // -------------------------------------------------------

    public function candidat(): HasOne
    {
        return $this->hasOne(Candidat::class, 'idPersonne', 'idPersonne');
    }

    public function moniteur(): HasOne
    {
        return $this->hasOne(Moniteur::class, 'idPersonne', 'idPersonne');
    }

    // -------------------------------------------------------
    // Règles de validation (réutilisables dans les Form Requests)
    // -------------------------------------------------------

    public static function rules(int $id = null): array
    {
        return [
            'nom'       => 'required|string|max:100',
            'prenom'    => 'required|string|max:100',
            'telephone' => 'nullable|string|max:20',
            'email'     => 'nullable|email|max:150|unique:personnes,email,' . $id . ',idPersonne',
            'adress'    => 'nullable|string|max:255',
        ];
    }
}
