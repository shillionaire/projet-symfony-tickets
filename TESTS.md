# Recette manuelle (à exécuter)

| Test | Résultat attendu |
| --- | --- |
| Ticket avec e-mail valide, description de 20 à 250 caractères et catégorie | Création, état Nouveau, date d'ouverture automatique |
| E-mail invalide ou description de 19 / 251 caractères (contourner HTML) | Refus serveur |
| Envoyer un champ status supplémentaire depuis le formulaire public | Refus du formulaire |
| Visiteur ouvre /tickets ou /admin/categories | Redirection vers connexion |
| Connexion staff | Liste, détail et changement d'état accessibles |
| Staff ouvre /admin/categories | HTTP 403 |
| Staff envoie un champ author supplémentaire dans le formulaire d'état | Refus |
| Passage à Fermé puis réouverture | Date de clôture renseignée puis effacée |
| Admin ajoute/modifie catégorie, état, responsable et ticket | Données persistées |
| Admin renomme Nouveau | Nouveau ticket utilise toujours cet état |
| Déconnexion | Pages privées protégées |
| Jeton CSRF absent ou invalide | Refus du formulaire |
