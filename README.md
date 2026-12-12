# DossierClair

Assistant web de vérification de la complétude des dossiers administratifs (Laravel 12, PostgreSQL, Blade, Bootstrap, Vite).

## Prérequis

- PHP 8.2+ et Composer
- Node.js 18+ et npm
- PostgreSQL

## Installation

1. Installer les dépendances PHP et JavaScript :
   ```bash
   composer install
   npm install
   ```

2. Configurer l'environnement (`.env`) pour PostgreSQL :
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Renseigner dans `.env` :
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=verif_dossier
   DB_USERNAME=postgres
   DB_PASSWORD=votre_mot_de_passe
   ```

3. Créer les tables et charger les données de démonstration :
   ```bash
   php artisan migrate --seed
   ```

4. Compiler les assets et lancer le serveur :
   ```bash
   npm run build
   php artisan serve
   ```

## Comptes de démonstration

- **Administrateur** : `admin@dossierclair.mg` / `admin123`
- **Usager** : `usager@dossierclair.mg` / `password123`
