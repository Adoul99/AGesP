<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Formation extends Model
{
    protected $primaryKey = 'idFormation';

    protected $fillable = [
        'dateDebut',
        'dateFin',
        'typeFormation',
        'lieu',
        'idSession',
        'idVehicule',
    ];

    protected $casts = [
        'dateDebut'  => 'date',
        'dateFin'    => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    const TYPES = [
        'theorique' => 'Cours théoriques',
        'code'      => 'Examen du code',
        'creneau'   => 'Examen du créneau',
        'conduite'  => 'Conduite en circulation',
    ];

    // -------------------------------------------------------
    // Relations
    // -------------------------------------------------------

    public function session(): BelongsTo
    {
        return $this->belongsTo(SessionFormation::class, 'idSession', 'idSession');
    }

    public function vehicule(): BelongsTo
    {
        return $this->belongsTo(Vehicule::class, 'idVehicule', 'idVehicule');
    }

    // -------------------------------------------------------
    // Règles de validation
    // -------------------------------------------------------

    public static function rules(): array
    {
        return [
            'dateDebut'     => 'required|date',
            'dateFin'       => 'nullable|date|after_or_equal:dateDebut',
            'typeFormation' => 'required|in:theorique,code,creneau,conduite',
            'lieu'          => 'nullable|string|max:255',
            'idSession'     => 'nullable|exists:session_formations,idSession',
            'idVehicule'    => 'nullable|exists:vehicules,idVehicule',
        ];
    }
}
