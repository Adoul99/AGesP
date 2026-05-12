<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Dossier extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'idDossier';

    protected $fillable = [
        'nomDossier',
        'description',
        'dateDepot',
        'statutDossier',
        // Checklist des 6 pièces obligatoires
        'formulaire_timbre',
        'visite_medicale',
        'date_visite_medicale',
        'copie_cni',
        'extrait_naissance',
        'copie_permis_c',
        'photos_identite',
        'nb_photos',
    ];

    protected $casts = [
        'dateDepot'            => 'date',
        'date_visite_medicale' => 'date',
        'formulaire_timbre'    => 'boolean',
        'visite_medicale'      => 'boolean',
        'copie_cni'            => 'boolean',
        'extrait_naissance'    => 'boolean',
        'copie_permis_c'       => 'boolean',
        'photos_identite'      => 'boolean',
        'nb_photos'            => 'integer',
        'created_at'           => 'datetime',
        'updated_at'           => 'datetime',
        'deleted_at'           => 'datetime',
    ];

    // -------------------------------------------------------
    // Accesseurs métier
    // -------------------------------------------------------

    /** Vérifie si toutes les 6 pièces sont présentes */
    public function getEstCompletAttribute(): bool
    {
        return $this->formulaire_timbre
            && $this->visite_medicale
            && $this->visiteValide
            && $this->copie_cni
            && $this->extrait_naissance
            && $this->copie_permis_c
            && $this->photos_identite
            && $this->nb_photos >= 2;
    }

    /** La visite médicale est valide si elle date de moins de 3 mois */
    public function getVisiteValideAttribute(): bool
    {
        if (!$this->date_visite_medicale) return false;
        return Carbon::parse($this->date_visite_medicale)->addMonths(3)->isFuture();
    }

    /** Nombre de pièces fournies sur 6 */
    public function getNbPiecesFourniesAttribute(): int
    {
        return collect([
            $this->formulaire_timbre,
            $this->visite_medicale,
            $this->copie_cni,
            $this->extrait_naissance,
            $this->copie_permis_c,
            $this->photos_identite && $this->nb_photos >= 2,
        ])->filter()->count();
    }

    /** Liste des pièces manquantes */
    public function getPiecesManquantesAttribute(): array
    {
        $manquantes = [];
        if (!$this->formulaire_timbre)              $manquantes[] = 'Formulaire timbré DGTTM';
        if (!$this->visite_medicale)                $manquantes[] = 'Visite médicale OST';
        elseif (!$this->visiteValide)               $manquantes[] = 'Visite médicale expirée (+ 3 mois)';
        if (!$this->copie_cni)                      $manquantes[] = 'Photocopie CNI';
        if (!$this->extrait_naissance)              $manquantes[] = 'Extrait de naissance légalisé';
        if (!$this->copie_permis_c)                 $manquantes[] = 'Photocopie permis C';
        if (!$this->photos_identite || $this->nb_photos < 2) $manquantes[] = '2 photos d\'identité';
        return $manquantes;
    }

    // -------------------------------------------------------
    // Relations
    // -------------------------------------------------------

    public function inscription(): HasOne
    {
        return $this->hasOne(Inscription::class, 'idDossier', 'idDossier');
    }

    // -------------------------------------------------------
    // Méthodes métier
    // -------------------------------------------------------

    /** Met à jour le statut automatiquement selon la complétude */
    public function mettreAJourStatut(): void
    {
        $this->statutDossier = $this->estComplet ? 'complet' : 'incomplet';
        $this->save();
    }

    // -------------------------------------------------------
    // Règles de validation
    // -------------------------------------------------------

    public static function rules(): array
    {
        return [
            'dateDepot'            => 'required|date',
            'formulaire_timbre'    => 'boolean',
            'visite_medicale'      => 'boolean',
            'date_visite_medicale' => 'nullable|date|before_or_equal:today',
            'copie_cni'            => 'boolean',
            'extrait_naissance'    => 'boolean',
            'copie_permis_c'       => 'boolean',
            'photos_identite'      => 'boolean',
            'nb_photos'            => 'integer|min:0|max:10',
        ];
    }
}
