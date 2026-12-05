# Session 05 - Défi : articles récents sur l'accueil

latestPosts contient au plus 3 articles : oui

Seuls les articles publiés sont transmis à la vue : oui

home.blade.php utilise x-post-card et @forelse : oui

Le nouveau test passe et php artisan test est vert : oui

## Pourquoi get() et pas paginate(3) sur la page d'accueil ?

get() récupère directement une collection des trois derniers articles pour les afficher sur la page d'accueil, sans liens de pagination. paginate(3) est utilisé lorsqu'on souhaite répartir une liste sur plusieurs pages.