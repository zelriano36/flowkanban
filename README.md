# FlowProject

Gestionnaire de projets collaboratif en PHP et MySQL : tableau kanban, sous-tâches, images, liens partagés, chat de projet, équipes et administration.

## Fonctionnalités

- Projets privés ou publics (lecture seule pour les utilisateurs connectés), bannières de projet
- Tableau kanban avec déplacement des tâches, sous-tâches et images
- Membres et rôles (gestionnaire, membre), ajout par e-mail ou pseudo
- Chat de projet et liens importants
- Administration : utilisateurs, projets, annonces, apparence du site, mode maintenance
- Thèmes clair, sombre et saisonniers (Noël, Halloween, Pâques)
- CGU, politique de confidentialité et avis cookies

## Thème Noël (vidéo de cheminée)

Le thème Noël peut afficher une vidéo en boucle. Les fichiers ne sont pas fournis dans le dépôt, car leur licence est propre à leur auteur. Placez-les vous-même :

- `public/assets/themes/noel/fireplace.mp4` : vidéo muette, 10 Mo maximum de préférence
- `public/assets/themes/noel/fireplace.jpg` : image fixe de secours

Sans ces fichiers, le thème garde ses couleurs sans vidéo. La vidéo ne se lance pas automatiquement sur petit écran, en mode économie de données ou si le système demande de réduire les animations ; un bouton permet de la mettre en pause ou de la lancer.

## Structure du projet

```text
flowproject/
├── config/        Configuration (config.php n'est pas versionné)
├── includes/      Initialisation, en-tête et pied de page, fonctions utilitaires
├── public/        Racine web : pages, API du chat, ressources (css, js)
├── sql/           schema.sql : schéma de la base et données par défaut
├── src/           Classes (User, Project, Task, Subtask, TaskImage, ProjectLink,
│                  ProjectMessage, SiteSetting...)
├── storage/       Fichiers envoyés (hors du dossier public, non versionnés)
└── install.sh     Installation automatique pour Debian / Ubuntu
```

## Installation

Installation automatique (Debian / Ubuntu) : lancez `install.sh`.

Installation manuelle :

1. PHP 8 avec les extensions PDO MySQL et GD, et un serveur MySQL ou MariaDB.
2. Créez une base et importez `sql/schema.sql`.
3. Copiez le fichier de configuration d'exemple vers `config/config.php` et renseignez la base.
4. Dirigez la racine web du serveur vers le dossier `public/`.
5. Donnez les droits d'écriture au dossier `storage/`.
6. Si besoin, augmentez `upload_max_filesize`, `post_max_size` et `memory_limit` pour les images.

## Sécurité

- Mots de passe hachés avec `password_hash`, requêtes préparées PDO, jetons CSRF sur les formulaires.
- Politique de sécurité du contenu (CSP) restrictive : pas de script ni de style en ligne, pas de ressource externe.
- Les fichiers envoyés sont contrôlés (type réel, taille, dimensions) et ré-encodés ; ils sont stockés hors du dossier public.
- Les administrateurs n'ont pas accès au contenu des projets dont ils ne sont pas membres.
- Ne publiez jamais `config/config.php` ni d'export de base contenant des comptes utilisateurs.
- Pour un usage public, placez le site derrière HTTPS (par exemple avec Certbot).

## Vie privée et cookies

Le site n'utilise qu'un cookie de session, nécessaire à la connexion, et mémorise le thème choisi dans le navigateur. Aucun suivi publicitaire ni outil de mesure d'audience. Voir les pages CGU et Confidentialité du site.

## Licence

FlowProject est distribué sous licence [GNU AGPL-3.0](LICENSE).
Copyright (C) 2026 VOTRE NOM OU PSEUDO.

Si vous hébergez une version modifiée de ce logiciel, la licence vous oblige à proposer le code source de votre version aux utilisateurs de votre service. Les contenus tiers (images, vidéos) gardent leur propre licence.
