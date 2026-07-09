# TTES-ICG — Backend (Laravel API)

API REST pour l'application de gestion et d'allocation des salles de TTES-ICG Academy.

## Stack
- PHP / Laravel
- PostgreSQL
- Sanctum (authentification API)

## Prérequis
- PHP >= 8.2, Composer
- Docker (recommandé — voir le dépôt `ttes-icg-infra`)

## Démarrage rapide (via Docker, recommandé)
Ce dépôt est conçu pour être cloné **à côté** des dépôts `ttes-icg-frontend` et `ttes-icg-infra` :

```
mon-dossier-projet/
├── ttes-icg-backend/
├── ttes-icg-frontend/
└── ttes-icg-infra/
```

Ensuite, suivez les instructions du README du dépôt `ttes-icg-infra`.

## Démarrage sans Docker (dev local)
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Convention de branches
- `main` : code stable
- `develop` : intégration
- `feature/nom-de-la-tache` : une branche par tâche, PR vers `develop`

## Répartition des modules (équipe backend)
| Module | Responsable |
|---|---|
| Salles, Créneaux, Réservations | Étudiant A |
| Packs, Paiements, Auth | Étudiant B |

## Structure prévue
```
app/
├── Models/          # Salle, Reservation, Creneau, Pack, Paiement
├── Http/Controllers/Api/
├── Http/Requests/
routes/api.php
database/migrations/
database/seeders/
```

## Documentation API
Le contrat des routes (format OpenAPI/Postman) sera ajouté dans `docs/api-contract.md` dès la Semaine 1.
