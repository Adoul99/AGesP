<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Personne;
use App\Models\Recu;

class Paiement extends Model
{
    protected $primaryKey = 'idPaiement';

    protected $fillable = [
        'montant',
        'datePaiement',
        'modePaiement',
        'referencePaiement',
        'statutPaiement',
        'idInscription',
        'enregistrePar',
        'observations',
    ];

    protected $casts = [
        'montant'      => 'decimal:2',
        'datePaiement' => 'date',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    const MODES = [
        'especes'      => 'Espèces',
        'cheque'       => 'Chèque',
        'virement'     => 'Virement',
        'mobile_money' => 'Mobile Money',
    ];

    // -------------------------------------------------------
    // Accesseurs
    // -------------------------------------------------------

    public function getMontantFormateAttribute(): string
    {
        return number_format($this->montant, 0, ',', ' ') . ' FCFA';
    }

    public function getModeLabelAttribute(): string
    {
        return self::MODES[$this->modePaiement] ?? $this->modePaiement;
    }

    // -------------------------------------------------------
    // Relations
    // -------------------------------------------------------

    public function inscription(): BelongsTo
    {
        return $this->belongsTo(Inscription::class, 'idInscription', 'idInscription');
    }

    public function enregistreur(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'enregistrePar', 'id');
    }

    public function recu(): HasOne
    {
        return $this->hasOne(Recu::class, 'idPaiement', 'idPaiement');
    }

    // -------------------------------------------------------
    // Règles de validation
    // -------------------------------------------------------

    public static function rules(): array
    {
        return [
            'montant'           => 'required|numeric|min:1',
            'datePaiement'      => 'required|date',
            'modePaiement'      => 'required|in:especes,cheque,virement,mobile_money',
            'referencePaiement' => 'nullable|string|max:100',
            'idInscription'     => 'required|exists:inscriptions,idInscription',
        ];
    }
}
