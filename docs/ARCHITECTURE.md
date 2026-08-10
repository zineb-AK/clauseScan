# Architecture de ClauseScan

ClauseScan est une application web **Laravel 13** qui analyse des contrats (baux de location, contrats de prestation) grâce à l'intelligence artificielle.

Le projet est organisé en deux parties complémentaires :

- **Backend API REST** (`/api`) — pour l'authentification par token (Sanctum) et la consommation programmatique.
- **Frontend Laravel Blade** — les pages web (connexion, tableau de bord, contrats, résultats d'analyse) pour une utilisation par un humain.

Le **cœur métier est partagé** entre les deux : les `Services`, les `Models` et les `Jobs` sont réutilisés par les contrôleurs API et les contrôleurs Web. Aucune duplication de la logique métier.

## Vue d'ensemble

```
┌─────────────────────────────────────────────────────────────┐
│                         NAVIGATEUR                          │
│                                                             │
│   Pages Blade (web)                 Consommation API        │
│   /login /dashboard /contracts      POST /api/login         │
│   /contracts/{id} /analyses/{id}    GET  /api/contracts      │
│                                     POST /api/contracts      │
└──────────────┬──────────────────────────────┬───────────────┘
               │                              │
               ▼                              ▼
┌─────────────────────────────────────────────────────────────┐
│                        Laravel 13                          │
│                                                             │
│  Routes web        Routes api (middleware auth:sanctum)     │
│  Controllers Web   Controllers API                          │
│        │                  │                                 │
│        └─────▶ Services ◀──┘      (logique métier partagée) │
│              │         │                                    │
│       Models  │         └──▶ AnalyzeContractJob ──▶ OpenRouter (IA)
│       Eloquent│                    │                        │
│              ▼                     ▼                        │
│        MySQL ◀────────────────── écriture des résultats     │
└─────────────────────────────────────────────────────────────┘
```

## Le parcours d'une analyse IA (flux complet)

1. **Import du contrat** — L'utilisateur upload un PDF ou colle du texte (`ContractImporter`).
   - Si PDF : le texte est extrait avec `spatie/pdf-to-text` (binaire `pdftotext`).
   - Le texte est stocké dans la colonne `contracts.raw_text`.
2. **Lancement de l'analyse** — `AnalysisStarter` crée une ligne `Analysis` (statut `pending`) et pousse le job `AnalyzeContractJob` dans la file (`QUEUE_CONNECTION=database`).
3. **Exécution asynchrone** — le worker (`php artisan queue:work`) exécute le job :
   - statut → `processing` ;
   - envoi du `raw_text` à l'API **OpenRouter** avec un schéma JSON strict (`response_format: json_schema`) qui garantit la structure de la réponse ;
   - l'IA renvoie : durée, préavis, pénalités, conditions de résiliation + une liste de clauses (type, contenu, risque, explication) ;
   - validation de la réponse (`AnalysisResult::fromArray`) ;
   - sauvegarde en transaction : les clauses dans la table `clauses`, le résumé dans `analyses.results` (cast JSON), statut → `done`.
   - En cas d'erreur : statut → `failed`, erreur journalisée.
4. **Consultation** — Le frontend Blade affiche le statut (auto-refresh tant que l'analyse est en cours) puis le résumé et les clauses avec leurs badges de risque. Un rapport PDF peut être généré avec **DomPDF**.

## Modèle de données

```
users ────────< contracts ────────< analyses ────────< clauses
  │                │                    │
  └────────────────┴────────────────────┘
              (user_id sur chaque table)
```

- `users` : comptes (name, email, password, remember_token) + tokens Sanctum.
- `contracts` : title, source_type (`pdf`|`text`), file_path, raw_text, status.
- `analyses` : contract_id, user_id, status (`pending`|`processing`|`done`|`failed`), results (JSON casté en `AnalysisResult`).
- `clauses` : analysis_id, type, content, risk_level (`low`|`medium`|`high`), explanation.

## Authentification (deux mécanismes)

| Mécanisme | Moyen | Usage |
|---|---|---|
| **Sessions** (web) | `Auth::attempt`, middleware `auth` | Pages Blade : `/login`, `/register`, `/logout` |
| **Sanctum** (API) | Bearer tokens, middleware `auth:sanctum` | Endpoints `/api/*` |

Les deux utilisent les mêmes `Users` et les mêmes `Form Requests` (`LoginRequest`, `RegisterRequest`). L'autorisation est renforcée par des **Policies** (`ContractPolicy`, `AnalysisPolicy`) qui vérifient la propriété (`user_id`).

## Frontend Blade

- `layouts/app.blade.php` — layout connecté (navbar, messages flash, erreurs de validation).
- `layouts/guest.blade.php` — layout des pages d'authentification.
- Pages : `welcome` (landing), `auth/login`, `auth/register`, `dashboard`, `contracts/index`, `contracts/create`, `contracts/show`, `analyses/show`, `errors/404`.
- Composants réutilisables : `components/status-badge`, `components/risk-badge`.
- Styles : **Tailwind CSS v4**, compilés par **Vite** (`resources/css/app.css`). Aucun JavaScript côté client n'est nécessaire.

## Sécurité

- Mots de passe hachés (`bcrypt`, cast `hashed`).
- `@csrf` sur tous les formulaires web.
- Validation par Form Requests (PDF : mime + taille max 10 Mo ; texte : 100 000 caractères max).
- Isolation des données : chaque utilisateur ne voit que ses contrats/analyses (Policies).
- Clés API dans `.env` (`OPENROUTER_API_KEY`), jamais commitées.

## Infrastructure et outillage

| Outil | Rôle |
|---|---|
| MySQL | Base de données (les tests utilisent SQLite en mémoire) |
| Laravel Sanctum | Authentification par token pour l'API |
| Laravel Queues/Jobs | Traitement asynchrone de l'analyse IA |
| OpenRouter | API d'IA (modèle configurable via `OPENROUTER_MODEL`) |
| spatie/pdf-to-text | Extraction du texte des PDF |
| barryvdh/laravel-dompdf | Génération du rapport PDF |
| Vite + Tailwind | Compilation des assets (CSS) |
| PHPUnit | Tests automatisés (102 tests) |
| Laravel Pint | Formatage du code |

## Démarrage en local

```bash
composer install
npm install
# copier .env.example → .env, configurer MySQL et OPENROUTER_API_KEY
php artisan key:generate
php artisan migrate

# développement (serveur + queue + logs + vite en parallèle)
composer run dev

# ou séparément
php artisan serve
php artisan queue:work
npm run dev
```

> Note : `pdftotext` doit être disponible dans le PATH, ou son chemin doit être renseigné dans `PDFTOTEXT_PATH`.
