# Fichiers Backend — Rôle de chaque fichier

Tableau de référence pour présenter le projet en soutenance. Vérifié à partir du code réel (imports, routes et appels).

## Controllers

| Fichier | Type | Rôle | Méthodes | Utilisé par |
|---|---|---|---|---|
| `app/Http/Controllers/Controller.php` | Base | Classe de base des contrôleurs ; fournit `AuthorizesRequests` (Policies) | — | Tous les contrôleurs |
| `app/Http/Controllers/AuthController.php` | API | Authentification par token Sanctum | `register()`, `login()`, `logout()` | Routes `/api/register`, `/api/login`, `/api/logout` |
| `app/Http/Controllers/ContractController.php` | API | Gestion des contrats via l'API | `index()`, `store()`, `destroy()`, `analyze()` | Routes `/api/contracts*` |
| `app/Http/Controllers/AnalysisController.php` | API | Consultation des analyses et génération du rapport PDF | `index()`, `show()`, `report()` | Routes `/api/analyses*` et web `/analyses/{analysis}/report` |
| `app/Http/Controllers/Web/AuthController.php` | Web | Authentification par sessions (pages Blade) | `showLogin()`, `showRegister()`, `login()`, `register()`, `logout()` | Routes `/login`, `/register`, `/logout` |
| `app/Http/Controllers/Web/ContractController.php` | Web | Gestion des contrats côté Blade | `index()`, `create()`, `store()`, `show()`, `analyze()`, `destroy()` | Routes `/contracts*` |
| `app/Http/Controllers/Web/AnalysisController.php` | Web | Affichage des résultats d'une analyse | `show()` | Route `/analyses/{analysis}` |
| `app/Http/Controllers/Web/DashboardController.php` | Web | Tableau de bord avec statistiques | `index()` | Route `/dashboard` |

## Models

| Fichier | Type | Rôle | Relations | Utilisé par |
|---|---|---|---|---|
| `app/Models/User.php` | Model | Utilisateur (Authenticatable + Sanctum `HasApiTokens`) | `contracts()`, `analyses()` | AuthController, Web\AuthController, DashboardController, Policies |
| `app/Models/Contract.php` | Model | Contrat importé (PDF ou texte) | `user()` (BelongsTo), `analyses()` (HasMany) | ContractController (API/Web), ContractImporter, Job, Policy |
| `app/Models/Analysis.php` | Model | Analyse IA d'un contrat ; `results` casté en `AnalysisResult` | `contract()`, `user()`, `clauses()` | AnalyzeContractJob, AnalysisStarter, AnalysisController, Web\AnalysisController, DashboardController |
| `app/Models/Clause.php` | Model | Clause identifiée par l'IA (type, contenu, risque, explication) | `analysis()` (BelongsTo) | AnalyzeContractJob, Web\AnalysisController |

## Jobs

| Fichier | Type | Rôle | Utilisé par |
|---|---|---|---|
| `app/Jobs/AnalyzeContractJob.php` | Job (file `database`) | Analyse IA asynchrone d'un contrat via OpenRouter | `AnalysisStarter` (dispatch) |

**Déroulé de `AnalyzeContractJob` :**
1. Statut de l'analyse → `processing` ;
2. Récupère `contract->raw_text` ;
3. Appelle l'endpoint OpenRouter (`config/ai.php`) avec le texte et un schéma JSON strict ;
4. Valide la réponse (champs requis : `duree`, `preavis`, `penalites`, `conditions_resiliation`, `clauses`) ;
5. Transforme la réponse en `AnalysisResult` (Value Object) ;
6. En transaction : insère les `Clause`, met à jour `analyses.results` et le statut → `done` ;
7. En cas d'échec : statut → `failed` + `Log::error`.

## Services

| Fichier | Type | Rôle | Pourquoi un Service | Utilisé par |
|---|---|---|---|---|
| `app/Services/ContractImporter.php` | Service | Création d'un contrat à partir d'un PDF ou d'un texte (extraction du texte, titre dérivé) | Logique partagée entre API et Web, évite la duplication | ContractController (API) et Web\ContractController |
| `app/Services/AnalysisStarter.php` | Service | Crée une `Analysis` et dispatche le job ; refuse si une analyse est déjà en cours | Logique partagée entre API et Web | ContractController (API) et Web\ContractController |

## Form Requests

| Fichier | Rôle | Règles | Utilisé par |
|---|---|---|---|
| `app/Http/Requests/RegisterRequest.php` | Validation inscription | `name` requis ≤255, `email` requis/unique, `password` requis min 8 + confirmation | AuthController (API) et Web\AuthController |
| `app/Http/Requests/LoginRequest.php` | Validation connexion | `email` requis/format email, `password` requis | AuthController (API) et Web\AuthController |
| `app/Http/Requests/StoreContractRequest.php` | Validation import de contrat | `contract` : fichier PDF max 10 Mo, `prohibits:content` ; `content` : texte ≤100 000 car., `prohibits:contract` | ContractController (API) et Web\ContractController |

## Resources (API)

| Fichier | Rôle | Données retournées | Utilisé par |
|---|---|---|---|
| `app/Http/Resources/UserResource.php` | Formate un utilisateur | `id`, `name`, `email`, `created_at` (+ `token` ajouté dans le contrôleur) | AuthController (API) |
| `app/Http/Resources/ContractResource.php` | Formate un contrat | `id`, `title`, `source_type`, `status`, `created_at` | ContractController (API) |
| `app/Http/Resources/AnalysisResource.php` | Formate une analyse | `id`, `contract_title`, `status`, `results`, `clauses`, `created_at` | ContractController et AnalysisController (API) |
| `app/Http/Resources/ClauseResource.php` | Formate une clause | `id`, `type`, `content`, `risk_level`, `explanation` | AnalysisResource (imbriqué) |

## Policies

| Fichier | Rôle | Règles | Utilisé par |
|---|---|---|---|
| `app/Policies/ContractPolicy.php` | Autorisation sur les contrats | `view`/`delete`/`analyze` : `user->id === contract->user_id` | ContractController (API/Web), Web\ContractController |
| `app/Policies/AnalysisPolicy.php` | Autorisation sur les analyses | `view` : `user->id === analysis->user_id` | AnalysisController (API/Web) |

Enregistrement : `app/Providers/AuthServiceProvider.php` (`$policies`).

## Casts et Value Objects

| Fichier | Type | Rôle | Utilisé par |
|---|---|---|---|
| `app/Casts/AnalysisResultCast.php` | Cast Eloquent | Sérialise/désérialise le JSON `analyses.results` en `AnalysisResult` | Model `Analysis` |
| `app/ValueObjects/AnalysisResult.php` | Value Object | Résumé structuré de l'analyse (`duree`, `preavis`, `penalites`, `conditions_resiliation`, `clauses`) | Cast, Job, vues Blade |
| `app/ValueObjects/ClauseItem.php` | Value Object | Une clause du résumé IA | AnalysisResult |

## Providers

| Fichier | Rôle |
|---|---|
| `app/Providers/AppServiceProvider.php` | Provider par défaut (vide) |
| `app/Providers/AuthServiceProvider.php` | Enregistrement explicite des Policies |

## Factories et Seeder

| Fichier | Rôle |
|---|---|
| `database/factories/UserFactory.php` | Génère des utilisateurs de test |
| `database/factories/ContractFactory.php` | Génère des contrats de test |
| `database/factories/AnalysisFactory.php` | Génère des analyses de test |
| `database/factories/ClauseFactory.php` | Génère des clauses de test (états `lowRisk`, `mediumRisk`, `highRisk`) |
| `database/seeders/DatabaseSeeder.php` | Crée un utilisateur de démonstration (`test@example.com`) |

## Vues Blade

| Fichier | Rôle |
|---|---|
| `resources/views/layouts/app.blade.php` | Layout principal (navbar, flash, erreurs) |
| `resources/views/layouts/guest.blade.php` | Layout des pages de connexion/inscription |
| `resources/views/welcome.blade.php` | Page d'accueil publique |
| `resources/views/auth/login.blade.php` | Page de connexion |
| `resources/views/auth/register.blade.php` | Page d'inscription |
| `resources/views/dashboard.blade.php` | Tableau de bord |
| `resources/views/contracts/index.blade.php` | Liste des contrats |
| `resources/views/contracts/create.blade.php` | Formulaire d'import (PDF ou texte) |
| `resources/views/contracts/show.blade.php` | Détail d'un contrat + historique des analyses |
| `resources/views/analyses/show.blade.php` | Résultats d'une analyse (auto-refresh si en cours) |
| `resources/views/components/status-badge.blade.php` | Badge de statut d'analyse |
| `resources/views/components/risk-badge.blade.php` | Badge de niveau de risque |
| `resources/views/errors/404.blade.php` | Page 404 |
| `resources/views/reports/analysis.blade.php` | Template du rapport PDF (DomPDF) |

## Configuration

| Fichier | Rôle |
|---|---|
| `config/ai.php` | Clé, modèle, endpoint et timeout OpenRouter |
| `config/pdf-to-text.php` | Chemin du binaire `pdftotext` |
| `config/sanctum.php` | Configuration Sanctum |
| `config/dompdf.php` | Configuration DomPDF |
