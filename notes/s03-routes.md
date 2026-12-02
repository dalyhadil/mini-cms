# Session 03 - Routes, contrôleurs et layout

## Défi

**URL produite par `route('about')` :**

`/a-propos`

**URL produite par `route('posts.show', 'routes-et-controleurs')` :**

`/posts/routes-et-controleurs`

**URL produite par `route('posts.archive', 2025)` :**

`/posts/archive/2025`

**Pourquoi `/posts/archive/abc` et `/posts/article-inconnu` répondent toutes deux 404, et quelle ligne de code en est responsable dans chaque cas ?**

- `/posts/archive/abc` répond 404 parce que l'année doit être numérique. La ligne responsable est `->whereNumber('year')`.
- `/posts/article-inconnu` répond 404 parce que le slug doit respecter le format `[a-z0-9-]+` et doit exister dans le tableau des articles. Les lignes responsables sont `->where('slug', '[a-z0-9-]+')` et `abort(404)`.

**Que se passe-t-il si une vue appelle `route('posts.show')` sans paramètre ?**

Laravel déclenche une exception `UrlGenerationException`, car la route `posts.show` exige un paramètre `slug`.