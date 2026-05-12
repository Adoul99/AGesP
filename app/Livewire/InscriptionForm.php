class InscriptionForm extends Component
{
    public $candidat_id;
    public array $pieces = [
        'cin'            => false,
        'photo'          => false,
        'certificat_medical' => false,
        'extrait_naissance'  => false,
        'justif_domicile'    => false,
        'paiement_initial'   => false,
    ];

    public function validerDossier()
    {
        if (collect($this->pieces)->every(fn($v) => $v)) {
            Inscription::where('candidat_id', $this->candidat_id)
                ->update(['dossier_complet' => true]);
        }
    }