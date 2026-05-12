<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
class SessionFormation extends Model
{
    protected $table      = 'session_formations';
    protected $primaryKey = 'idSession';

    protected $fillable = [
        'dateDebut',
        'dateFin',
        'statutSession',
        'idLieu',
        'idTypeSession',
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

    public function lieu(): BelongsTo
    {
        return $this->belongsTo(LieuFormation::class, 'idLieu', 'idLieu');
    }

    public function typeSession(): BelongsTo
    {
        return $this->belongsTo(TypeSession::class, 'idTypeSession', 'idSession');
    }

    public function moniteurs(): BelongsToMany
    {
        return $this->belongsToMany(
            Moniteur::class,
            'moniteur_session',
            'idSession',
            'idMoniteur'
        );
    }

    public function groupes(): HasMany
    {
        return $this->hasMany(Groupe::class, 'idSession', 'idSession');
    }

    public function formations(): HasMany
    {
        return $this->hasMany(Formation::class, 'idSession', 'idSession');
    }

    // -------------------------------------------------------
    // Scopes
    // -------------------------------------------------------

    public function scopeEnCours(Builder $query)
    {
        return $query->where('statutSession', 'en_cours');
    }

    public function scopePlanifiees(Builder $query)
    {
        return $query->where('statutSession', 'planifiee');

    }
    

    // -------------------------------------------------------
    // Règles de validation
    // -------------------------------------------------------

    public static function rules(): array
    {
        return [
            'dateDebut'      => 'required|date',
            'dateFin'        => 'nullable|date|after_or_equal:dateDebut',
            'statutSession'  => 'required|in:planifiee,en_cours,terminee,annulee',
            'idLieu'         => 'nullable|exists:lieu_formations,idLieu',
            'idTypeSession'  => 'nullable|exists:type_sessions,idSession',
        ];
    }
}
