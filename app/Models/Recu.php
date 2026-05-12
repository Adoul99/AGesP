<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recu extends Model
{
    protected $primaryKey = 'idRecu';

    protected $fillable = [
        'montant',
        'dateRecus',
        'numeroRecu',
        'idPaiement',
        'idCandidat',
    ];

    protected $casts = [
        'montant'    => 'decimal:2',
        'dateRecus'  => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // -------------------------------------------------------
    // Accesseurs
    // -------------------------------------------------------

    public function getMontantFormateAttribute(): string
    {
        return number_format($this->montant, 0, ',', ' ') . ' FCFA';
    }

    // -------------------------------------------------------
    // Relations
    // -------------------------------------------------------

    public function paiement(): BelongsTo
    {
        return $this->belongsTo(Paiement::class, 'idPaiement', 'idPaiement');
    }

    public function candidat(): BelongsTo
    {
        return $this->belongsTo(Candidat::class, 'idCandidat', 'idCandidat');
    }

    // -------------------------------------------------------
    // Génération du numéro de reçu (REC-AAAA-XXXXX)
    // -------------------------------------------------------

    public static function genererNumero(): string
    {
        $annee   = now()->format('Y');
        $dernier = self::whereYear('created_at', $annee)->max('idRecu') ?? 0;
        return 'REC-' . $annee . '-' . str_pad($dernier + 1, 5, '0', STR_PAD_LEFT);
    }
}
