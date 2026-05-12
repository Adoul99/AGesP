<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoriePermis extends Model
{
    protected $table      = 'categorie_permis';
    protected $primaryKey = 'idCategorie';

    protected $fillable = [
        'nomCategorie',
        'description',
        'fraisInscription',
    ];

    protected $casts = [
        'fraisInscription' => 'decimal:2',
    ];

    // -------------------------------------------------------
    // Accesseurs
    // -------------------------------------------------------

    /** Affiche les frais en FCFA formaté */
    public function getFraisFormatesAttribute(): string
    {
        return number_format($this->fraisInscription, 0, ',', ' ') . ' FCFA';
    }

    // -------------------------------------------------------
    // Relations
    // -------------------------------------------------------

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class, 'idCategorie', 'idCategorie');
    }

    // -------------------------------------------------------
    // Règles de validation
    // -------------------------------------------------------

    public static function rules(): array
    {
        return [
            'nomCategorie'     => 'required|string|max:50',
            'description'      => 'nullable|string',
            'fraisInscription' => 'required|numeric|min:0',
        ];
    }
}
