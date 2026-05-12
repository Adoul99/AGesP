<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LieuFormation extends Model
{
    protected $table      = 'lieu_formations';
    protected $primaryKey = 'idLieu';

    protected $fillable = [
        'nomLieu',
        'localisation',
    ];

    // -------------------------------------------------------
    // Relations
    // -------------------------------------------------------

    public function sessions(): HasMany
    {
        return $this->hasMany(SessionFormation::class, 'idLieu', 'idLieu');
    }

    // -------------------------------------------------------
    // Règles de validation
    // -------------------------------------------------------

    public static function rules(): array
    {
        return [
            'nomLieu'      => 'required|string|max:150',
            'localisation' => 'nullable|string|max:255',
        ];
    }
}
