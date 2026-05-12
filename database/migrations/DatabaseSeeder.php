<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // -------------------------------------------------------
        // 1. Utilisateurs (rôles CCI-BF)
        // -------------------------------------------------------
        DB::table('users')->insert([
            ['name' => 'Administrateur',             'email' => 'admin@cci.bf',    'password' => Hash::make('Admin@2024'),    'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Jocelyne TRAORE/SANOU',       'email' => 'jocelyne@cci.bf', 'password' => Hash::make('Secr@2024'),     'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Roseline TUINA',              'email' => 'roseline@cci.bf', 'password' => Hash::make('Caisse@2024'),   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Daouda KONE',                 'email' => 'daouda@cci.bf',   'password' => Hash::make('Monit@2024'),    'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Edouard COULIBALY',           'email' => 'edouard@cci.bf',  'password' => Hash::make('Monit@2024'),    'created_at' => now(), 'updated_at' => now()],
        ]);

        // -------------------------------------------------------
        // 2. Catégorie permis
        // -------------------------------------------------------
        DB::table('categorie_permis')->insert([
            [
                'nomCategorie'    => 'Permis E',
                'description'     => 'Permis poids lourds avec remorque — Formation CFTRA CCI-BF',
                'fraisInscription'=> 135000.00,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
        ]);

        // -------------------------------------------------------
        // 3. Lieu de formation
        // -------------------------------------------------------
        DB::table('lieu_formations')->insert([
            ['nomLieu' => 'CFTRA Bobo-Dioulasso', 'localisation' => 'Bobo-Dioulasso, Hauts-Bassins, Burkina Faso', 'created_at' => now(), 'updated_at' => now()],
            ['nomLieu' => 'CFTRA Ouagadougou',    'localisation' => 'Ouagadougou, Centre, Burkina Faso',           'created_at' => now(), 'updated_at' => now()],
        ]);

        // -------------------------------------------------------
        // 4. Véhicules
        // -------------------------------------------------------
        DB::table('vehicules')->insert([
            ['nomVehicule' => 'Camion Poids Lourd 1', 'modeleVehicule' => 'Mercedes Actros', 'immatriculation' => 'BF-PL-001', 'disponible' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nomVehicule' => 'Camion Poids Lourd 2', 'modeleVehicule' => 'Renault T',       'immatriculation' => 'BF-PL-002', 'disponible' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // -------------------------------------------------------
        // 5. Types de session
        // -------------------------------------------------------
        DB::table('type_sessions')->insert([
            ['code' => 'CODE',     'creneau' => 'Matin',         'conduite' => 'theorique', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'CRENEAU',  'creneau' => 'Après-midi',    'conduite' => 'pratique',  'created_at' => now(), 'updated_at' => now()],
            ['code' => 'CONDUITE', 'creneau' => 'Matin/Soir',    'conduite' => 'examen',    'created_at' => now(), 'updated_at' => now()],
        ]);

        // -------------------------------------------------------
        // 6. Personnes (Moniteurs)
        // -------------------------------------------------------
        $p1 = DB::table('personnes')->insertGetId(['nom' => 'KONE',     'prenom' => 'Daouda',   'telephone' => '+22670000001', 'type' => 'moniteur', 'created_at' => now(), 'updated_at' => now()]);
        $p2 = DB::table('personnes')->insertGetId(['nom' => 'COULIBALY', 'prenom' => 'Edouard', 'telephone' => '+22670000002', 'type' => 'moniteur', 'created_at' => now(), 'updated_at' => now()]);

        DB::table('moniteurs')->insert([
            ['idPersonne' => $p1, 'specialite' => 'Conduite + Créneau', 'disponibilite' => true, 'created_at' => now(), 'updated_at' => now()],
            ['idPersonne' => $p2, 'specialite' => 'Code + Conduite',    'disponibilite' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('✅ Données initiales insérées avec succès !');
        $this->command->info('   → 1 catégorie permis (Permis E - 135 000 FCFA)');
        $this->command->info('   → 2 lieux de formation');
        $this->command->info('   → 2 véhicules');
        $this->command->info('   → 2 moniteurs');
        $this->command->info('   → 5 utilisateurs (admin, secrétaire, caissière, 2 moniteurs)');
    }
}
