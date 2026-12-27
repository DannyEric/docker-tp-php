# TP Docker -- Application PHP avec Apache

## Présentation

Ce projet contient une application PHP exécutée avec Apache dans un
conteneur Docker. Il permet de pratiquer la création d'une image Docker,
l'exécution d'un conteneur et l'orchestration avec Docker Compose.

L'application affiche sa version, le nom du conteneur, la date du
serveur et la version de PHP.

## Technologies utilisées

-   PHP 8.2
-   Apache
-   Docker
-   Docker Compose

## Contenu du projet

  -----------------------------------------------------------------------
  Fichier                             Rôle
  ----------------------------------- -----------------------------------
  `Dockerfile`                        Définit la construction de l'image
                                      Docker à partir de
                                      `php:8.2-apache`.

  `compose.yaml`                      Configure le service `web`, la
                                      construction de l'image et le port
                                      publié.

  `.env.example`                      Exemple de configuration des
                                      variables d'environnement.

  `index.php`                         Page principale de l'application.

  `health.php`                        Point de contrôle de santé de
                                      l'application.

  `.dockerignore`                     Définit les fichiers exclus du
                                      contexte de construction.

  `DEPLOIEMENT.md`                    Procédure détaillée de déploiement.
  -----------------------------------------------------------------------

## Prérequis

-   Docker installé et démarré.
-   Docker Compose disponible avec la commande `docker compose`.
-   Une connexion Internet lors de la première construction si l'image
    de base PHP/Apache n'est pas déjà disponible localement.

## Installation et démarrage

À la racine du projet, créer le fichier `.env` à partir de l'exemple.

Sous Linux/macOS :

``` bash
cp .env.example .env
```

Sous Windows PowerShell :

``` powershell
Copy-Item .env.example .env
```

Construire l'image et démarrer le service :

``` bash
docker compose up -d --build
```

Vérifier l'état du conteneur :

``` bash
docker compose ps
```

Ouvrir ensuite l'application dans un navigateur :

http://localhost:8080

Le point de contrôle de santé est accessible à l'adresse :

http://localhost:8080/health.php

## Configuration

Le fichier `.env` contient les variables suivantes :

``` env
APP_VERSION=1.0.0
APP_PORT=8080
```

-   `APP_VERSION` définit la version affichée par l'application et le
    tag de l'image construite.
-   `APP_PORT` définit le port utilisé sur la machine hôte. Apache
    écoute sur le port `80` dans le conteneur.

Après modification de ces valeurs, reconstruire et redémarrer le service
:

``` bash
docker compose up -d --build
```

## Commandes utiles

Afficher les journaux du service :

``` bash
docker compose logs -f web
```

Arrêter et supprimer le conteneur ainsi que le réseau du projet :

``` bash
docker compose down
```

## Image publiée sur Docker Hub

Dépôt public : https://hub.docker.com/r/rider0028/mon-app-php

Tags publiés :

-   `rider0028/mon-app-php:1.0.0`
-   `rider0028/mon-app-php:1.1.0`

**Remarque :** le `compose.yaml` fourni utilise `build`. La commande
`docker compose up -d --build` construit donc l'image à partir du
Dockerfile livré. Pour utiliser directement une image publiée sur Docker
Hub, il faut adapter Compose pour référencer
`image: rider0028/mon-app-php:<tag>` et retirer la section `build`.

Pour les étapes détaillées, consulter
[`procedure-deploiement.md`](/docs/procedure-deploiement.md).
