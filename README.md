# DossierClair

**DossierClair** est un assistant web qui aide un usager à vérifier la complétude de son dossier administratif (passeport, carte d'identité nationale, dossier de location) avant de le déposer. L'usager choisit une démarche, décrit sa situation, coche les pièces dont il dispose et obtient en direct le statut de chaque pièce et le pourcentage de complétude. Un espace d'administration permet de gérer le contenu (démarches, pièces, questions) sans modifier le code.

Projet réalisé dans le cadre du stage de Licence Professionnelle en Informatique Générale (École Nationale d'Informatique, Toliara) pour la société ORION SARL.

## Fonctionnalités

- Choix d'une démarche et questions de situation
- Liste des pièces à fournir calculée selon les réponses de l'usager
- Vérification des pièces et de leurs points de contrôle, avec résultat instantané
- Récapitulatif du dossier (statut et pièces manquantes) et historique des vérifications
- Authentification des utilisateurs et réinitialisation du mot de passe
- Espace administrateur : gestion des démarches, des pièces, des questions et testeur de l'assistant
- Le calcul de la complétude est refait côté serveur à l'enregistrement (`MoteurReglesService`)

## Technologies

| Outil | Version |
|---|---|
| PHP | 8.2 |
| Laravel | 12 |
| PostgreSQL | 18 |
| Node.js et npm | 24 (LTS) |
| Vite | 7 |
| Bootstrap | 5.3 |

## Prérequis

PHP 8.2 ou plus, Composer, Node.js et npm, PostgreSQL, Git.

## Installation

```bash
# 1. Récupérer le projet
git clone https://github.com/Charles-Ryan18/DossierClair.git
cd DossierClair

# 2. Installer les dépendances
composer install
npm install

# 3. Configurer l'environnement
cp .env.example .env
php artisan key:generate
```

Sous Windows (PowerShell), remplace `cp` par `copy` :
```
copy .env.example .env
```

## Base de données

Crée une base PostgreSQL vide, puis renseigne ses paramètres dans le fichier `.env` :

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=nom_de_la_base
DB_USERNAME=ton_utilisateur
DB_PASSWORD=ton_mot_de_passe
```

Puis crée les tables et charge les données de départ :

```bash
php artisan migrate --seed
```

## Lancement

```bash
npm run build      # compile les styles et scripts
php artisan serve  # démarre l'application
```

L'application est alors disponible sur http://127.0.0.1:8000.

Pour le développement, `npm run dev` recompile automatiquement les ressources à chaque modification.

## Compte administrateur

Le compte administrateur est créé par `php artisan migrate --seed` :

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | admin@dossierclair.com | admin123 |

Il donne accès à l'espace d'administration (démarches, pièces, questions, testeur de l'assistant).

Les usagers n'ont pas de compte prédéfini : chacun crée son propre compte depuis la page de connexion.

## Tests

```bash
php artisan test
```

## Structure du projet

- `app/Http/Controllers/` : contrôleurs (authentification, démarches, administration)
- `app/Models/` : modèles Eloquent (démarche, pièce, question, règle, vérification…)
- `app/Services/MoteurReglesService.php` : calcul des pièces requises et de la complétude
- `database/migrations/` : structure de la base de données
- `resources/views/` : pages Blade (espace usager et espace administrateur)
- `routes/web.php` : routes de l'application
- `tests/` : tests automatisés

## Auteur

RAZAFIMANANTSOA Charles Ryan, ENI Toliara, Licence Professionnelle en Informatique Générale.
