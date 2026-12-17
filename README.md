# Critikgame

## Présentation

Critikgame est un site de critiques de jeux vidéo, réalisé pour la soutenance de projet.
Les visiteurs parcourent les critiques par catégorie. Les membres inscrits publient, modifient et likent des critiques. Un administrateur gère les catégories, les utilisateurs et les critiques.

Technologies : PHP (PDO), MySQL, HTML, CSS, JavaScript.

<p>
  <img src="Images/Page%20principale.png" alt="Page principale" width="400">
  <img src="Images/Page%20critique.png" alt="Page critique" width="400">
</p>

## Lancer le site

Prérequis : un serveur local avec PHP 8 et MySQL, par exemple WampServer.

1. Placer le dossier `Critikgame` dans le dossier web du serveur (`C:\wamp64\www\` avec Wamp).
2. Importer la base de données :
   - ouvrir phpMyAdmin (`http://localhost/phpmyadmin`) ;
   - aller dans l'onglet **Importer** ;
   - choisir le fichier `Base/critikgame_database.sql` et cliquer sur **Importer**.

   Le script crée la base `critikgame_data` avec ses tables et des données de test.
3. Ouvrir `index.php` dans le navigateur : `http://localhost/Critikgame/index.php`.
   Cette page redirige vers l'accueil du site (`Pages/index.php`).

La connexion à MySQL se règle dans `Pages/includes/db.php` (par défaut : hôte `localhost`, port `3306`, utilisateur `root`, sans mot de passe).

## Utiliser le compte admin de test

La base importée contient un compte administrateur :

| Champ        | Valeur                  |
|--------------|-------------------------|
| Email        | `admintest@example.com` |
| Mot de passe | `12345678`              |

1. Cliquer sur **Connexion** et se connecter avec l'email et le mot de passe ci-dessus.
2. Ouvrir la page **Administration** depuis le menu. Elle n'est accessible qu'aux comptes admin.
3. Depuis cette page, l'administrateur peut :
   - ajouter ou supprimer une catégorie ;
   - supprimer un utilisateur ;
   - supprimer n'importe quelle critique.

<img src="Images/Page%20admin.png" alt="Page admin" width="400">

Les suppressions demandent une confirmation et sont définitives.
<sub>Formatage fait par IA par souci de clarté</sub>