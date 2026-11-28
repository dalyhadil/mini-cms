<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos</title>
</head>
<body>
    <h1>À propos de Mini CMS</h1>

    <p>Bienvenue dans mon projet Mini CMS réalisé avec Laravel.</p>

    <h2>À propos de moi</h2>
    <p>Je suis {{ $auteur }}, étudiante en Développement Web et Multimédia à l'ISET Sidi Bouzid.</p>
    <p>Groupe : {{ $groupe }}</p>

    <h2>Objectif du projet</h2>
    <p>Découvrir le framework Laravel, les routes et les vues Blade.</p>

    <nav>
        <a href="/">Accueil</a> |
        <a href="/bienvenue">Bienvenue</a> |
        <a href="/heure">Heure</a>
    </nav>
</body>
</html>