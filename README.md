# ClauseScan

Application de fin de formation **Développeur Web et Web Mobile (DWWM/Backend)** — Backend Laravel augmenté par l'intelligence artificielle.

ClauseScan analyse automatiquement des contrats (baux de location, contrats de prestation freelance) grâce à l'IA :

- extraction des informations importantes (durée, préavis, pénalités, conditions de résiliation) ;
- détection des clauses à risque (faible / moyen / élevé) ;
- explication de chaque clause en langage simple.

## Technologies

| Technologie | Usage |
|---|---|
| **Laravel 13** | Backend et API REST |
| **Blade** | Interfaces web (frontend) |
| **MySQL** | Base de données |
| **Laravel Sanctum** | Authentification par Bearer token (API) |
| **Sessions** | Authentification des pages web |
| **SDK laravel/ai + OpenRouter** | Analyse IA des contrats (agent avec structured output) |
| **Jobs & Queues** | Traitement asynchrone des analyses |
| **spatie/pdf-to-text** | Extraction du texte des PDF |
| **barryvdh/laravel-dompdf** | Génération de rapports PDF |
| **Vite + Tailwind CSS** | Compilation des assets |
| **PHPUnit** | Tests automatisés (102 tests) |
| **Laravel Pint** | Formatage du code |
| **GitHub Actions** | CI : tests, Pint et build Docker à chaque push |

## Fonctionnalités

- Inscription / connexion / déconnexion (pages web par sessions + API par tokens)
- Import d'un contrat au format **PDF** ou en **texte libre**
- Lancement d'une **analyse IA asynchrone** (statut : en attente → en cours → terminée / échec)
- Analyse structurée par un **agent IA** (`ContractAnalyzer`) avec schéma JSON garanti (laravel/ai structured output)
- Consultation des résultats : résumé + clauses à risque expliquées
- Téléchargement d'un **rapport PDF** d'analyse
- Historique des contrats et des analyses
- Tableau de bord avec statistiques
- Isolation des données par utilisateur (Policies)

## Architecture

Le projet est organisé en deux parties qui partagent le même cœur métier (Services, Models, Jobs) :

- **API REST** (`/api/*`) — authentification Sanctum, consommation programmatique ;
- **Frontend Blade** — pages web pour l'utilisateur final.

Parcours d'une analyse :

```
Contrat (PDF/texte)
   → ContractImporter (extraction du texte via pdftotext)
   → raw_text stocké dans contracts
   → AnalysisStarter (création de l'analyse + dispatch du job)
   → AnalyzeContractJob → ContractAnalyzer (agent IA OpenRouter, schéma JSON strict)
   → clauses + results sauvegardés, statut completed
   → affichage Blade / rapport PDF (DomPDF)
```

L'agent d'analyse (`app/Ai/Agents/ContractAnalyzer.php`) utilise le SDK `laravel/ai` avec un **structured output** : la réponse de l'IA est garantie conforme au schéma attendu, puis stockée via des Casts. La conversation de l'agent est persistée dans la table `agent_conversations` (audit et reproductibilité).

Voir [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) pour le détail de l'architecture et [docs/BACKEND-FILES.md](docs/BACKEND-FILES.md) pour le rôle de chaque fichier.

## Prérequis

- PHP ≥ 8.3
- Composer
- Node.js ≥ 20
- MySQL
- Binaire `pdftotext` (poppler-utils) — ou renseigner `PDFTOTEXT_PATH` dans `.env`
- Clé API OpenRouter (`OPENROUTER_API_KEY`)

## Installation

```bash
composer install
npm install

cp .env.example .env
# configurer MySQL (DB_DATABASE, DB_USERNAME, DB_PASSWORD)
# renseigner OPENROUTER_API_KEY et PDFTOTEXT_PATH

php artisan key:generate
php artisan migrate
```

## Démarrage en développement

```bash
composer run dev
```

ou séparément :

```bash
php artisan serve        # serveur web (http://localhost:8000)
php artisan queue:work   # worker pour les analyses IA
npm run dev              # compilation Vite (dev)
```

## Routes principales

### Web (Blade)

| Méthode | URL | Description |
|---|---|---|
| GET | `/` | Page d'accueil |
| GET/POST | `/login` | Connexion (sessions) |
| GET/POST | `/register` | Inscription |
| POST | `/logout` | Déconnexion |
| GET | `/dashboard` | Tableau de bord |
| GET | `/contracts` | Liste des contrats |
| GET | `/contracts/create` | Formulaire d'import |
| POST | `/contracts` | Import d'un contrat |
| GET | `/contracts/{contract}` | Détail d'un contrat |
| POST | `/contracts/{contract}/analyze` | Lancer une analyse |
| DELETE | `/contracts/{contract}` | Supprimer un contrat |
| GET | `/analyses/{analysis}` | Résultats d'une analyse |
| GET | `/analyses/{analysis}/report` | Rapport PDF |

### API (Sanctum)

| Méthode | URL | Description |
|---|---|---|
| POST | `/api/register` | Inscription (token) |
| POST | `/api/login` | Connexion (token) |
| POST | `/api/logout` | Déconnexion |
| GET | `/api/user` | Utilisateur connecté |
| GET/POST/DELETE | `/api/contracts` | Gestion des contrats |
| POST | `/api/contracts/{contract}/analyze` | Lancer une analyse (202) |
| GET | `/api/analyses` | Historique des analyses |
| GET | `/api/analyses/{analysis}` | Détail d'une analyse |
| GET | `/api/analyses/{analysis}/report` | Rapport PDF |

## Tests

```bash
php artisan test
```

102 tests couvrent : l'authentification (API et web), l'import PDF/texte, la protection des routes, le lancement des analyses (`Queue::fake`), l'affichage des résultats, le job d'analyse et la génération du rapport PDF.

## CI / CD

Un workflow **GitHub Actions** (`.github/workflows/ci.yml`) s'exécute à chaque push ou pull request sur les branches `main` et `develop` :

1. **Tests** : PHP 8.3 + MySQL 8.0 (service container), migrations, `vendor/bin/pint --test` puis la suite complète de tests.
2. **Build Docker** : construction de l'image `clausescan` (le push vers un registre est prévu pour une étape ultérieure).

## Qualité du code

```bash
vendor/bin/pint --dirty   # formatage du code
```

## Sécurité

- Mots de passe hachés (bcrypt)
- Form Requests de validation (PDF : mime + 10 Mo max ; texte : 100 000 caractères max)
- Policies : chaque utilisateur n'accède qu'à ses propres données
- Middleware anti-cache navigateur sur les pages protégées
- Clés API uniquement dans `.env` (jamais commitées)
- `@csrf` sur tous les formulaires web

## Licence

Projet pédagogique — MIT.
