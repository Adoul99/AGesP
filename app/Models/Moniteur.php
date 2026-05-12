<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Moniteur extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'idMoniteur';

    protected $fillable = [
        'idPersonne',
        'specialite',
        'disponibilite',
    ];

    protected $casts = [
        'disponibilite' => 'boolean',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
        'deleted_at'    => 'datetime',
    ];

    // -------------------------------------------------------
    // Accesseurs
    // -------------------------------------------------------

    public function getNomCompletAttribute(): string
    {
        return $this->personne ? $this->personne->nom_complet : '';
    }

    // -------------------------------------------------------
    // Relations
    // -------------------------------------------------------

    public function personne(): BelongsTo
    {
        return $this->belongsTo(Personne::class, 'idPersonne', 'idPersonne');
    }

    public function sessions(): BelongsToMany
    {
        return $this->belongsToMany(
            SessionFormation::class,
            'moniteur_session',
            'idMoniteur',
            'idSession'
        );
    }

    public function programmations(): HasMany
    {
        return $this->hasMany(Programmation::class, 'idMoniteur', 'idMoniteur');
    }

    // -------------------------------------------------------
    // Scopes
    // -------------------------------------------------------

    public function scopeDisponibles(Builder $query)
    {
        return $query->where('disponibilite', true);
    }

    // -------------------------------------------------------
    // Règles de validation
    // -------------------------------------------------------

    public static function rules(): array
    {
        return [
            'nom'          => 'required|string|max:100',
            'prenom'       => 'required|string|max:100',
            'telephone'    => 'nullable|string|max:20',
            'specialite'   => 'nullable|string|max:100',
            'disponibilite'=> 'boolean',
        ];
    }
}
