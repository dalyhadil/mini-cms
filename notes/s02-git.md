
# Session 02 - Git et GitHub

## 1. Index et commit

La commande `git add` permet de transférer les modifications du répertoire de travail vers l'index (staging).

La commande `git commit` permet d'enregistrer les modifications préparées dans l'historique du dépôt local.

## 2. Branche et tag

Une branche est une référence qui avance automatiquement vers le dernier commit.

Un tag est une référence fixe qui désigne un commit précis et ne change pas automatiquement.

## 3. Le fichier .env

Le fichier `.env` contient des informations personnelles et des paramètres propres à chaque ordinateur, comme les identifiants de la base de données et la clé de l'application.

Il ne faut jamais le publier sur GitHub pour protéger les informations sensibles.

Un autre développeur peut créer son propre fichier `.env` en copiant `.env.example`, puis générer sa clé avec `php artisan key:generate`.

## 4. Le dossier vendor/

Le dossier `vendor/` contient les dépendances PHP installées par Composer. Il n'est pas versionné parce qu'il contient des fichiers générés et volumineux.

Le fichier `composer.lock` permet de reconstruire les mêmes versions des dépendances avec la commande `composer install`.

## 5. Git Credential Manager

Git Credential Manager stocke le jeton GitHub dans le Gestionnaire d'identification Windows.

Sur un ordinateur personnel, on peut garder ce jeton.

Sur un ordinateur partagé à l'université, il faut le supprimer à la fin de la séance pour empêcher les autres utilisateurs de pousser des modifications avec notre compte.
## 6. Historique depuis lab-01

Nombre de commits depuis lab-01 : 6

Fichiers modifiés depuis lab-01 : README.md, screenshots/s02-a-propos.png, routes/web.php, resources/views/a-propos.blade.php, notes/s02-git.md

Ce que git tag -n affiche pour lab-01 : lab-01 suivi de son message.