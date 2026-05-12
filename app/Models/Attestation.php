<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attestation extends Model
{
    protected $primaryKey = 'idAttestation';

    protected $fillable = [
        'dateDelivrance',
        'numeroAttestation',
        'statut',
        'idCandidat',
        'idInscription',
        'genereePar',
    ];

    protected $casts = [
        'dateDelivrance' => 'date',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    // -------------------------------------------------------
    // Relations
    // -------------------------------------------------------

    public function candidat(): BelongsTo
    {
        return $this->belongsTo(Candidat::class, 'idCandidat', 'idCandidat');
    }

    public function inscription(): BelongsTo
    {
        return $this->belongsTo(Inscription::class, 'idInscription', 'idInscription');
    }

    public function generateur(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'genereePar', 'id');
    }

    // -------------------------------------------------------
    // Génération du numéro d'attestation (ATT-AAAA-XXXXX)
    // -------------------------------------------------------

    public static function genererNumero(): string
    {
        $annee   = now()->format('Y');
        $dernier = self::whereYear('created_at', $annee)->max('idAttestation') ?? 0;
        return 'ATT-' . $annee . '-' . str_pad($dernier + 1, 5, '0', STR_PAD_LEFT);
    }

    // -------------------------------------------------------
    // Règles de validation
    // -------------------------------------------------------

    public static function rules(): array
    {
        return [
            'dateDelivrance'    => 'required|date',
            'numeroAttestation' => 'required|string|max:100|unique:attestations,numeroAttestation',
            'statut'            => 'required|in:generee,imprimee,delivree',
            'idCandidat'        => 'required|exists:candidats,idCandidat',
            'idInscription'     => 'nullable|exists:inscriptions,idInscription',
        ];
    }
}
