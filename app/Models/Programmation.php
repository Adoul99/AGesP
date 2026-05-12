<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Programmation extends Model
{
    protected $primaryKey = 'idProgrammation';

    protected $fillable = [
        'dateDebut',
        'dateFin',
        'typeExamen',
        'description',
        'idMoniteur',
        'idExamen',
    ];

    protected $casts = [
        'dateDebut'  => 'date',
        'dateFin'    => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // -------------------------------------------------------
    // Relations
    // -------------------------------------------------------

    public function moniteur(): BelongsTo
    {
        return $this->belongsTo(Moniteur::class, 'idMoniteur', 'idMoniteur');
    }

    public function examen(): BelongsTo
    {
        return $this->belongsTo(Examen::class, 'idExamen', 'idExamen');
    }

    public function examens(): HasMany
    {
        return $this->hasMany(Examen::class, 'idProgrammation', 'idProgrammation');
    }

    // -------------------------------------------------------
    // Règles de validation
    // -------------------------------------------------------

    public static function rules(): array
    {
        return [
            'dateDebut'  => 'required|date',
            'dateFin'    => 'nullable|date|after_or_equal:dateDebut',
            'typeExamen' => 'required|in:code,creneau,conduite',
            'description'=> 'nullable|string',
            'idMoniteur' => 'required|exists:moniteurs,idMoniteur',
            'idExamen'   => 'nullable|exists:examens,idExamen',
        ];
    }
}
