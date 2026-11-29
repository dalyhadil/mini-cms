# Mini-CMS

Projet fil rouge de l'Atelier Framework Côté Serveur (Laravel 13, PHP 8.3+), 3e année MDW, ISET Sidi Bouzid.

Auteur : Hadil Daly, groupe MDW32.

Mini-CMS évoluera au fil du semestre vers une petite plateforme de publication : pages publiques, back-office authentifié, API JSON et tests Pest.

## État actuel (tag lab-01b)

- Routes : `/`, `/bonjour`, `/bonjour-court`, `/bienvenue`, `/version`, `/heure` et `/a-propos`.
- Vues Blade : `bienvenue`, `heure` et `a-propos`.

## Routes disponibles

| Méthode | URI | Réponse |
|---|---|---|
| GET | `/` | Page d'accueil |
| GET | `/bonjour` | Message Bonjour |
| GET | `/bonjour-court` | Message court |
| GET | `/bienvenue` | Vue bienvenue |
| GET | `/version` | Version Laravel |
| GET | `/heure` | Vue heure |
| GET | `/a-propos` | Vue `a-propos` avec le nom de l'auteur et le groupe |
## Prérequis

- PHP 8.3+ et Composer.
- Node.js LTS et npm.
- Git.

## Installation
### Bash (Git Bash, macOS, Linux)

git clone https://github.com/dalyhadil/mini-cms.git

cd mini-cms

composer install

npm install

cp .env.example .env

php artisan key:generate

touch database/database.sqlite

php artisan migrate

composer run dev

### PowerShell (Windows)

git clone https://github.com/dalyhadil/mini-cms.git

cd mini-cms

composer install

npm install

copy .env.example .env

php artisan key:generate

New-Item database\database.sqlite -ItemType File

php artisan migrate

composer run dev

Ouvrir ensuite http://localhost:8000.
## Captures d'écran

### Page d'accueil

![Page d'accueil](screenshots/s01-accueil.png)

### Page Bienvenue

![Page Bienvenue](screenshots/s01-bienvenue.png)

### Liste des routes

![Liste des routes](screenshots/s01-route-list.png)

### Page À propos

![Page À propos](screenshots/s02-a-propos.png)