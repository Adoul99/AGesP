<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Groupe extends Model
{
    protected $primaryKey = 'idGroupe';

    protected $fillable = [
        'nomGroupe',
        'dateDebutFormation',
        'idSession',
    ];

    protected $casts = [
        'dateDebutFormation' => 'date',
        'created_at'         => 'datetime',
        'updated_at'         => 'datetime',
    ];

    // -------------------------------------------------------
    // Relations
    // -------------------------------------------------------

    public function session(): BelongsTo
    {
        return $this->belongsTo(SessionFormation::class, 'idSession', 'idSession');
    }

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class, 'idGroupe', 'idGroupe');
    }

    /** Nombre de candidats dans ce groupe */
    public function getNombreCandidatsAttribute(): int
    {
        return $this->inscriptions()->count();
    }

    // -------------------------------------------------------
    // Règles de validation
    // -------------------------------------------------------

    public static function rules(): array
    {
        return [
            'nomGroupe'          => 'required|string|max:100',
            'dateDebutFormation' => 'nullable|date',
            'idSession'          => 'required|exists:session_formations,idSession',
        ];
    }
}
