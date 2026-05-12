<?php

namespace App\Models;


use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Personne;
use App\Models\Recu;
use Illuminate\Database\Eloquent\Builder;
class Candidat extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'idCandidat';

    protected $fillable = [
        'idPersonne',
        'dateNaissance',
        'lieuNaissance',
        'numeroPermisC',
        'dateDelivrancePermisC',
        'lieuDelivrancePermisC',
        'statut',
    ];

    protected $casts = [
        'dateNaissance'         => 'date',
        'dateDelivrancePermisC' => 'date',
        'created_at'            => 'datetime',
        'updated_at'            => 'datetime',
        'deleted_at'            => 'datetime',
    ];

    // -------------------------------------------------------
    // Accesseurs
    // -------------------------------------------------------

    /** Nom complet depuis la relation personne */
    public function getNomCompletAttribute(): string
    {
        return $this->personne ? $this->personne->nom_complet : '';
    }

    /** Âge du candidat */
    public function getAgeAttribute(): int
    {
        return Carbon::parse($this->dateNaissance)->age;
    }

    /** Vérifie que le candidat a au moins 21 ans (règle permis E) */
    public function getAgeValideAttribute(): bool
    {
        return $this->age >= 21;
    }

    // -------------------------------------------------------
    // Relations
    // -------------------------------------------------------

    public function personne(): BelongsTo
    {
        return $this->belongsTo(Personne::class, 'idPersonne', 'idPersonne');
    }

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class, 'idCandidat', 'idCandidat');
    }

    /** Dernière inscription active */
    public function inscriptionActive(): HasOne
    {
        return $this->hasOne(Inscription::class, 'idCandidat', 'idCandidat')
            ->whereIn('statutInscription', ['en_attente', 'active'])
            ->latestOfMany('dateInscription');
    }

    public function attestations(): HasMany
    {
        return $this->hasMany(Attestation::class, 'idCandidat', 'idCandidat');
    }

    public function recu(): HasMany
    {
        return $this->hasMany(Recu::class, 'idCandidat', 'idCandidat');
    }

    // -------------------------------------------------------
    // Scopes
    // -------------------------------------------------------

    public function scopeActifs(Builder $query) // Ajoute Builder ici
{
    return $query->where('statut', 'actif');
}

public function scopeAdmis(Builder $query) // Ajoute Builder ici
{
    return $query->where('statut', 'admis');
}

    // -------------------------------------------------------
    // Règles de validation
    // -------------------------------------------------------

    public static function rules(int $id = null): array
    {
        return [
            // Champs Personne
            'nom'                    => 'required|string|max:100',
            'prenom'                 => 'required|string|max:100',
            'telephone'              => 'nullable|string|max:20',
            'email'                  => 'nullable|email|max:150|unique:personnes,email,' . $id . ',idPersonne',
            'adress'                 => 'nullable|string|max:255',

            // Champs Candidat
            'dateNaissance'          => 'required|date|before:' . now()->subYears(21)->format('Y-m-d'),
            'lieuNaissance'          => 'required|string|max:150',
            'numeroPermisC'          => 'required|string|max:50',
            'dateDelivrancePermisC'  => 'required|date|before:today',
            'lieuDelivrancePermisC'  => 'required|string|max:150',
        ];
    }

    public static function messages(): array
    {
        return [
            'dateNaissance.before'   => 'Le candidat doit avoir au moins 21 ans révolus.',
            'numeroPermisC.required' => 'Le numéro du permis C est obligatoire.',
        ];
    }
}
