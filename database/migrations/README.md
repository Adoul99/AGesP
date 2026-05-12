# Migrations — Permis E CCI-BF

## Ordre d'exécution des migrations

Les fichiers sont numérotés dans le bon ordre de dépendances :

| # | Fichier | Tables créées |
|---|---------|--------------|
| 1 | `000001_create_personnes_table` | `personnes` |
| 2 | `000002_create_candidats_table` | `candidats` |
| 3 | `000003_create_moniteurs_table` | `moniteurs` |
| 4 | `000004_create_vehicules_and_lieux_tables` | `vehicules`, `lieu_formations` |
| 5 | `000005_create_categorie_permis_table` | `categorie_permis` |
| 6 | `000006_create_sessions_formation_table` | `type_sessions`, `session_formations` |
| 7 | `000007_create_formations_and_groupes_tables` | `formations`, `groupes`, `moniteur_session` |
| 8 | `000008_create_dossiers_table` | `dossiers` |
| 9 | `000009_create_inscriptions_table` | `inscriptions` |
| 10 | `000010_create_paiements_and_recus_tables` | `paiements`, `recus` |
| 11 | `000011_create_examens_and_evaluations_tables` | `examens`, `evaluations` |
| 12 | `000012_create_programmations_and_attestations_tables` | `programmations`, `attestations` |

## Installation

```bash
# 1. Copier les fichiers dans database/migrations/
cp *.php /votre-projet-laravel/database/migrations/

# 2. Copier le seeder
cp DatabaseSeeder.php /votre-projet-laravel/database/seeders/

# 3. Lancer les migrations
php artisan migrate

# 4. Lancer les seeders (données initiales)
php artisan db:seed

# OU tout en une commande
php artisan migrate:fresh --seed
```

## Schéma des relations

```
personnes (base)
  ├── candidats        → inscriptions → paiements → recus
  │                    → dossiers
  │                    → evaluations → examens → programmations
  │                    → attestations
  └── moniteurs        → moniteur_session ↔ session_formations
                        → programmations

session_formations → groupes → inscriptions
                  → formations (via idSession)

vehicules         → formations
lieu_formations   → session_formations
categorie_permis  → inscriptions
type_sessions     → session_formations
```

## Points importants

- **Validité du code** : Le champ `dateExpirationCode` dans `evaluations` est calculé
  à +18 mois depuis `dateEvaluation`. À vérifier lors de chaque passage en créneau.

- **Dossier incomplet** : Le statut `statutDossier` dans `dossiers` passe à `complet`
  seulement quand les 6 champs booléens sont à `true`.

- **Frais** : La catégorie Permis E est pré-configurée à **135 000 FCFA**.

- **Soft deletes** : `candidats`, `moniteurs`, `vehicules`, `inscriptions`, `dossiers`
  utilisent `softDeletes()` pour conserver l'historique.
