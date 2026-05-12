<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;
class Inscription extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'idInscription';

    protected $fillable = [
        'dateInscription',
        'statutInscription',
        'dataDebut_formation',
        'idCandidat',
        'idCategorie',
        'idDossier',
        'idGroupe',
        'observations',
    ];

    protected $casts = [
        'dateInscription'     => 'date',
        'dataDebut_formation' => 'date',
        'created_at'          => 'datetime',
        'updated_at'          => 'datetime',
        'deleted_at'          => 'datetime',
    ];

    const STATUTS = [
        'en_attente' => 'En attente',
        'active'     => 'Active',
        'suspendue'  => 'Suspendue',
        'terminee'   => 'Terminée',
        'abandonnee' => 'Abandonnée',
        'reportee'   => 'Reportée',
        'decedee'    => 'Décédée',
    ];

    // -------------------------------------------------------
    // Accesseurs
    // -------------------------------------------------------

    /** Statut lisible */
    public function getStatutLabelAttribute(): string
    {
        return self::STATUTS[$this->statutInscription] ?? $this->statutInscription;
    }

    /** Montant total payé */
    public function getMontantPayeAttribute(): float
    {
        return (float) $this->paiements()->where('statutPaiement', 'valide')->sum('montant');
    }

    /** Reste à payer */
    public function getResteAPayerAttribute(): float
    {
        $frais = $this->categorie?->fraisInscription ?? 135000;
        return max(0, $frais - $this->montantPaye);
    }

    /** Est-ce que le candidat est totalement payé ? */
    public function getEstSoldeAttribute(): bool
    {
        return $this->resteAPayer <= 0;
    }

    // -------------------------------------------------------
    // Relations
    // -------------------------------------------------------

    public function candidat(): BelongsTo
    {
        return $this->belongsTo(Candidat::class, 'idCandidat', 'idCandidat');
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(CategoriePermis::class, 'idCategorie', 'idCategorie');
    }

    public function dossier(): BelongsTo
    {
        return $this->belongsTo(Dossier::class, 'idDossier', 'idDossier');
    }

    public function groupe(): BelongsTo
    {
        return $this->belongsTo(Groupe::class, 'idGroupe', 'idGroupe');
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class, 'idInscription', 'idInscription');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'idInscription', 'idInscription');
    }

    /** Évaluation du code */
    public function evaluationCode(): HasOne
    {
        return $this->hasOne(Evaluation::class, 'idInscription', 'idInscription')
            ->where('typeEvaluation', 'code')
            ->latest();
    }

    /** Évaluation du créneau */
    public function evaluationCreneau(): HasOne
    {
        return $this->hasOne(Evaluation::class, 'idInscription', 'idInscription')
            ->where('typeEvaluation', 'creneau')
            ->latest();
    }

    /** Évaluation de la conduite */
    public function evaluationConduite(): HasOne
    {
        return $this->hasOne(Evaluation::class, 'idInscription', 'idInscription')
            ->where('typeEvaluation', 'conduite')
            ->latest();
    }

    public function attestation(): HasOne
    {
        return $this->hasOne(Attestation::class, 'idInscription', 'idInscription');
    }

    // -------------------------------------------------------
    // Méthodes métier
    // -------------------------------------------------------

    /** Vérifie si le candidat peut passer le créneau (admis au code et code non expiré) */
    public function peutPasserCreneau(): bool
    {
        $evalCode = $this->evaluationCode;
        return $evalCode
            && $evalCode->statut === 'admis'
            && $evalCode->dateExpirationCode
            && now()->lt($evalCode->dateExpirationCode);
    }

    /** Vérifie si le candidat peut passer la conduite (admis au créneau) */
    public function peutPasserConduite(): bool
    {
        $evalCreneau = $this->evaluationCreneau;
        return $evalCreneau && $evalCreneau->statut === 'admis';
    }

    /** Vérifie si le candidat peut avoir son attestation (admis à la conduite) */
    public function peutAvoirAttestation(): bool
    {
        $evalConduite = $this->evaluationConduite;
        return $evalConduite && $evalConduite->statut === 'admis';
    }

    // -------------------------------------------------------
    // Scopes
    // -------------------------------------------------------

    public function scopeActives(Builder $query)
    {
        return $query->where('statutInscription', 'active');
    }

    public function scopeEnAttente(Builder $query)
{
    return $query->where('statutInscription', 'en_attente');
}

    // -------------------------------------------------------
    // Règles de validation
    // -------------------------------------------------------

    public static function rules(): array
    {
        return [
            'dateInscription'     => 'required|date',
            'statutInscription'   => 'required|in:en_attente,active,suspendue,terminee,abandonnee,reportee,decedee',
            'dataDebut_formation' => 'nullable|date',
            'idCandidat'          => 'required|exists:candidats,idCandidat',
            'idCategorie'         => 'required|exists:categorie_permis,idCategorie',
            'idDossier'           => 'nullable|exists:dossiers,idDossier',
            'idGroupe'            => 'nullable|exists:groupes,idGroupe',
            'observations'        => 'nullable|string',
        ];
    }
}
