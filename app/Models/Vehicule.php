<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
class Vehicule extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'idVehicule';

    protected $fillable = [
        'nomVehicule',
        'modeleVehicule',
        'immatriculation',
        'disponible',
    ];

    protected $casts = [
        'disponible'  => 'boolean',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
        'deleted_at'  => 'datetime',
    ];

    // -------------------------------------------------------
    // Relations
    // -------------------------------------------------------

    public function formations(): HasMany
    {
        return $this->hasMany(Formation::class, 'idVehicule', 'idVehicule');
    }

    // -------------------------------------------------------
    // Scopes
    // -------------------------------------------------------

    public function scopeDisponibles(Builder $query)
    {
        return $query->where('disponible', true);
    }

    // -------------------------------------------------------
    // Règles de validation
    // -------------------------------------------------------

    public static function rules(int $id = null): array
    {
        return [
            'nomVehicule'    => 'required|string|max:100',
            'modeleVehicule' => 'nullable|string|max:100',
            'immatriculation'=> 'required|string|max:20|unique:vehicules,immatriculation,' . $id . ',idVehicule',
            'disponible'     => 'boolean',
        ];
    }
}
