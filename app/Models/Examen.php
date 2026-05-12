<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Examen extends Model
{
    protected $primaryKey = 'idExamen';

    protected $fillable = [
        'libelle',
        'dateDebut',
        'dateFin',
        'typeExamen',
        'statutExamen',
        'idProgrammation',
    ];

    protected $casts = [
        'dateDebut'  => 'date',
        'dateFin'    => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    const TYPES = [
        'code'     => 'Examen du code',
        'creneau'  => 'Examen du créneau',
        'conduite' => 'Examen de conduite',
    ];

    // -------------------------------------------------------
    // Relations
    // -------------------------------------------------------

    public function programmation(): BelongsTo
    {
        return $this->belongsTo(Programmation::class, 'idProgrammation', 'idProgrammation');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'idExamen', 'idExamen');
    }

    // -------------------------------------------------------
    // Règles de validation
    // -------------------------------------------------------

    public static function rules(): array
    {
        return [
            'libelle'         => 'required|string|max:150',
            'dateDebut'       => 'required|date',
            'dateFin'         => 'nullable|date|after_or_equal:dateDebut',
            'typeExamen'      => 'required|in:code,creneau,conduite',
            'statutExamen'    => 'required|in:programme,en_cours,termine,annule',
            'idProgrammation' => 'nullable|exists:programmations,idProgrammation',
        ];
    }
}
