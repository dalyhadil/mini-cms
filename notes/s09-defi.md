\# Session 09 - Défi



Le bandeau s'affiche sur toutes les pages quand SITE\_READ\_ONLY=true : oui

Le bandeau disparaît quand SITE\_READ\_ONLY=false : oui

La page Article introuvable propose au plus trois articles publiés, sans brouillon : oui

Aucune LazyLoadingViolationException sur /posts/999 : oui

Les deux nouveaux tests passent et php artisan test est vert : oui



\## Questions



Pourquoi le bandeau est-il dans le layout et pas dans chaque vue ?



Parce que le layout est partagé par toutes les pages : un seul affichage suffit.



Pourquoi le test du bandeau n'a-t-il pas besoin de modifier .env ?



Parce que le test modifie directement la configuration avec config(\['site.read\_only' => true]).

