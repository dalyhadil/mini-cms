# Mini-CMS

Projet fil rouge de l'Atelier Framework Côté Serveur (Laravel 13, PHP 8.3+), 3e année MDW, ISET Sidi Bouzid.

Auteur : Hadil Daly, groupe MDW32.

Mini-CMS évoluera au fil du semestre vers une petite plateforme de publication : pages publiques, back-office authentifié, API JSON et tests Pest.



## État actuel (tag lab-05b)

- CRUD complet des articles : liste, détail, création, modification et suppression.
- Modèles `Category` et `Tag` reliés à `Post` : un article a une catégorie et un auteur (1:N) et plusieurs tags (N:N, table pivot `post_tag`).
- Formulaire des articles : sélection d'une catégorie et de plusieurs tags avec synchronisation via `sync()`.
- Pages publiques des articles par catégorie et par tag, avec liaison par slug.
- Accueil : affichage des catégories et tags populaires avec le nombre d'articles publiés.
- Fabriques `PostFactory`, `CategoryFactory`, `TagFactory` et seeders.
- Chargement anticipé avec `with()` pour éviter les problèmes N+1.
- Articles liés : affichage de trois autres articles publiés de la même catégorie.
- Validation des articles dans `StorePostRequest` et `UpdatePostRequest` avec `$request->validated()`.
- Messages flash après création, modification, suppression et publication, affichés par le layout avec `x-alert`.
- Middleware `EnsureSiteIsWritable` (alias `writable`) : avec `SITE_READ_ONLY=true`, les requêtes d'écriture reçoivent une erreur 503.
- Page « Article introuvable » (404) pour un article inexistant ; les autres 404 gardent la page standard.
- Tests Pest : `PostPagesTest`, `PostWriteTest`, `PostRelationsTest`, `PostTaxonomyTest` et `PostFeedbackTest`.
- Suite de tests : 36 tests réussis.
- Back-office des catégories et des tags sous `/admin`, avec Form Requests et messages flash.
- Messages de validation en français (`lang/fr/validation.php`, `APP_LOCALE=fr`).
- Pages 404 et 503 personnalisées dans le layout du site.
- Page « Catégorie introuvable » avec la liste des catégories disponibles.
- Tests Pest : `CategoryAdminTest`, `TagAdminTest`, `ErrorPagesTest` et `CategoryNotFoundTest`.
- Suite de tests : 52 tests réussis.

## Données de démonstration

Après un clone, reconstruire la base avec `php artisan migrate:fresh --seed`. Attention : cette commande vide la base avant de la remplir.

## Routes disponibles

| Méthode | URI | Nom | Action |
|---|---|---|---|
| GET | `/` | `home` | `PageController@home` |
| GET | `/a-propos` | `about` | `PageController@about` |
| GET | `/heure` | `time` | `PageController@time` |
| GET | `/posts` | `posts.index` | `PostController@index` |
| GET | `/posts/archive/{year}` | `posts.archive` | `PostController@archive` |
| GET | `/posts/categorie/{category:slug}` | `posts.category` | `PostController@byCategory` |
| GET | `/posts/tag/{tag:slug}` | `posts.tag` | `PostController@byTag` |
| GET | `/posts/create` | `posts.create` | `PostController@create` |
| POST | `/posts` | `posts.store` | `PostController@store` |
| GET | `/posts/{post}` | `posts.show` | `PostController@show` |
| GET | `/posts/{post}/edit` | `posts.edit` | `PostController@edit` |
| PUT | `/posts/{post}` | `posts.update` | `PostController@update` |
| DELETE | `/posts/{post}` | `posts.destroy` | `PostController@destroy` |
| PATCH | `/posts/{post}/publication` | `posts.publication` | `PostController@togglePublication` |
| GET | `/admin/categories` | `admin.categories.index` | `CategoryController@index` |
| GET | `/admin/categories/create` | `admin.categories.create` | `CategoryController@create` |
| POST | `/admin/categories` | `admin.categories.store` | `CategoryController@store` |
| GET | `/admin/categories/{category}/edit` | `admin.categories.edit` | `CategoryController@edit` |
| PUT | `/admin/categories/{category}` | `admin.categories.update` | `CategoryController@update` |
| DELETE | `/admin/categories/{category}` | `admin.categories.destroy` | `CategoryController@destroy` |
| GET | `/admin/tags` | `admin.tags.index` | `TagController@index` |
| GET | `/admin/tags/create` | `admin.tags.create` | `TagController@create` |
| POST | `/admin/tags` | `admin.tags.store` | `TagController@store` |
| GET | `/admin/tags/{tag}/edit` | `admin.tags.edit` | `TagController@edit` |
| PUT | `/admin/tags/{tag}` | `admin.tags.update` | `TagController@update` |
| DELETE | `/admin/tags/{tag}` | `admin.tags.destroy` | `TagController@destroy` |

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

### Liste des routes

![Liste des routes](screenshots/s01-route-list.png)

### Page À propos

![Page À propos](screenshots/s02-a-propos.png)

### Accueil avec le layout

![Page d'accueil avec le layout](screenshots/s03-accueil.png)

### Liste des articles

![Liste des articles](screenshots/s03-articles.png)

### Détail d'un article

![Détail d'un article](screenshots/s03-article.png)
### Session 05

![Liste paginée des articles](screenshots/s05-articles.png)

![Formulaire avec erreurs de validation](screenshots/s05-formulaire.png)
### Session 06

![Formulaire de modification prérempli](screenshots/s06-modification.png)

![Confirmation de suppression](screenshots/s06-suppression.png)

### Session 07

![Liste des articles avec leur catégorie, leur auteur et leurs tags](screenshots/s07-liste-relations.png)

![Page d'un article avec ses tags et les articles de la même catégorie](screenshots/s07-detail-tags.png)
### Session 08

![Formulaire avec catégorie et tags](screenshots/s08-formulaire-relations.png)

![Page des articles par catégorie](screenshots/s08-page-categorie.png)
### Session 09

![Page d'un article avec le message flash « Article créé. »](screenshots/s09-message-flash.png)

![Page Article introuvable avec les articles récents](screenshots/s09-article-introuvable.png)
### Session 10

Back-office des catégories et des tags, validation en français et pages d'erreur personnalisées.

![Validation française du formulaire catégorie](screenshots/s10-validation.png)

![Page 404 personnalisée](screenshots/s10-404.png)
### Session 11 — Authentification et autorisations

- Inscription manuelle avec `Hash::make()`.
- Connexion avec `Auth::attempt()` et régénération de session.
- Déconnexion avec `Auth::logout()`.
- Gestion des rôles `author` et `admin`.
- Middleware `auth` pour protéger les opérations d'écriture.
- Chaque article est associé à son auteur.
- Gate `manage-categories` : gestion des catégories réservée aux administrateurs.
- `PostPolicy` : seul l'auteur ou un administrateur peut modifier ou supprimer un article.
- Tests Pest d'authentification et d'autorisation.