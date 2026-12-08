\# Session 08 - Défi



La route posts.tag utilise {tag:slug} : oui

La page d'un tag affiche uniquement les articles publiés de ce tag : oui

Les tags des cartes sont des liens : oui

L'accueil affiche uniquement les tags ayant au moins un article publié : oui

Les trois nouveaux tests passent : oui



Pourquoi exclure les tags sans article publié ?

Ils ne sont pas utiles dans la liste des tags populaires.



Combien de requêtes ajoute la liste des tags populaires ?

Une seule requête avec withCount, pour éviter une requête par tag.

