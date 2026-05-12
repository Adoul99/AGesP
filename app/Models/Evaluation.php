<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluation extends Model
{
    protected $primaryKey = 'idEvaluation';

    protected $fillable = [
        'dateEvaluation',
        'resultat',
        'statut',
        'idInscription',
        'idExamen',
        'typeEvaluation',
        'dateExpirationCode',
        'observations',
    ];

    protected $casts = [
        'dateEvaluation'      => 'date',
        'dateExpirationCode'  => 'date',
        'resultat'            => 'decimal:2',
        'created_at'          => 'datetime',
        'updated_at'          => 'datetime',
    ];

    const STATUTS = [
        'admis'    => 'Admis',
        'ajourne'  => 'Ajourné',
        'abandon'  => 'Abandon',
        'absent'   => 'Absent',
        'elimine'  => 'Éliminé',
    ];

    // -------------------------------------------------------
    // Accesseurs
    // -------------------------------------------------------

    public function getStatutLabelAttribute(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    /** Vérifie si le code est encore valide (18 mois) */
    public function getCodeValideAttribute(): bool
    {
        if ($this->typeEvaluation !== 'code') return false;
        if (!$this->dateExpirationCode) return false;
        return $this->dateExpirationCode->isFuture();
    }

    /** Jours restants avant expiration du code */
    public function getJoursRestantsCodeAttribute(): int
    {
        if (!$this->dateExpirationCode) return 0;
        return max(0, (int) now()->diffInDays($this->dateExpirationCode, false));
    }

    // -------------------------------------------------------
    // Relations
    // -------------------------------------------------------

    public function inscription(): BelongsTo
    {
        return $this->belongsTo(Inscription::class, 'idInscription', 'idInscription');
    }

    public function examen(): BelongsTo
    {
        return $this->belongsTo(Examen::class, 'idExamen', 'idExamen');
    }

    // -------------------------------------------------------
    // Méthodes métier
    // -------------------------------------------------------

    /** Calcule et enregistre automatiquement la date d'expiration du code (+18 mois) */
    public static function boot(): void
    {
        parent::boot();

        static::creating(function (Evaluation $evaluation) {
            if ($evaluation->typeEvaluation === 'code' && $evaluation->statut === 'admis') {
                $evaluation->dateExpirationCode = Carbon::parse($evaluation->dateEvaluation)
                    ->addMonths(18);
            }
        });
    }

    // -------------------------------------------------------
    // Règles de validation
    // -------------------------------------------------------

    public static function rules(): array
    {
        return [
            'dateEvaluation' => 'required|date',
            'resultat'       => 'nullable|numeric|min:0|max:20',
            'statut'         => 'required|in:admis,ajourne,abandon,absent,elimine',
            'idInscription'  => 'required|exists:inscriptions,idInscription',
            'idExamen'       => 'required|exists:examens,idExamen',
            'typeEvaluation' => 'required|in:code,creneau,conduite',
            'observations'   => 'nullable|string',
        ];
    }
}
