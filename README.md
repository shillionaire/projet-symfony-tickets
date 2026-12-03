# Agence — gestion des tickets

## Installation
PHP 8.2+, Composer 2, extensions pdo_sqlite, sqlite3, mbstring, intl et XML. Symfony 7.4 LTS, SQLite et Bootstrap 5 (CDN).

```bash
composer install
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console doctrine:fixtures:load --no-interaction
php -S 127.0.0.1:8000 -t public public/index.php
```

Ouvrir http://127.0.0.1:8000. Les fixtures effacent les données existantes : uniquement en développement.

## Comptes de démonstration
- Administrateur : admin@agence.test
- Personnel : staff@agence.test
- Mot de passe commun : DemoTickets2026!

## Choix techniques
Les états Nouveau et Fermé possèdent un code interne stable, indépendant du libellé modifiable. La clôture est datée automatiquement lors du passage à Fermé ; une réouverture efface cette date. Le responsable est facultatif à la création. Les comptes sont distincts des responsables. Les formulaires publics et personnel exposent uniquement les champs autorisés.

## Vérifications à effectuer après installation
```bash
php bin/console lint:twig templates
php bin/console lint:yaml config
php bin/console doctrine:schema:validate
php bin/console debug:router
```
Voir TESTS.md. Les dépendances et la base n'ont pas pu être exécutées dans l'environnement de génération.

## Publication GitHub
Créer un dépôt vide nommé projet-symfony-tickets sur GitHub (sans README initial), puis depuis ce dossier :
```bash
git remote add origin https://github.com/VOTRE_COMPTE/projet-symfony-tickets.git
git push -u origin main
```
L'historique Git est fourni dans l'archive. Donner accès au formateur si le dépôt est privé. Compléter le PDF avec l'URL réelle avant remise. Les identifiants sont réservés à une démonstration locale.
