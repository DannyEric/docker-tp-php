# Procédure de déploiement – TP Docker PHP

## 1. Présentation

Ce document décrit les étapes permettant de déployer l'application PHP du TP à partir du dossier fourni.

Le projet contient déjà les fichiers nécessaires à la construction et au démarrage de l'application :

- `Dockerfile` : décrit la construction de l'image Docker ;
- `compose.yaml` : définit le service et sa configuration ;
- `.env.example` : fournit les valeurs initiales des variables d'environnement ;
- `index.php` et `health.php` : fichiers de l'application.

Les images du projet sont également publiées sur Docker Hub dans le dépôt :

https://hub.docker.com/r/rider0028/mon-app-php

Tags publiés : `1.0.0` et `1.1.0`.

## 2. Prérequis

La machine de déploiement doit disposer de :

- Docker installé et démarré ;
- Docker Compose (commande `docker compose`) ;
- une connexion Internet pour télécharger l'image de base PHP/Apache lors de la construction, si elle n'est pas déjà présente localement.

## 3. Récupérer et ouvrir le dossier du projet

1. Récupérer l'archive du TP fournie.
2. Extraire son contenu dans un répertoire sur la machine.
3. Ouvrir un terminal dans le dossier qui contient `Dockerfile` et `compose.yaml`.

Exemple :

```bash
cd  S3_DOCKER_RALADSON_DANY_ERIC
```

Vérifier que les fichiers sont présents :

```bash
ls
```

Sous Windows PowerShell, la commande `dir` peut être utilisée à la place de `ls`.

## 4. Configurer l'environnement

Le fichier `.env.example` est fourni avec le projet. Le copier sous le nom `.env` :

Sous Linux/macOS :

```bash
cp .env.example .env
```

Sous Windows PowerShell :

```powershell
Copy-Item .env.example .env
```

Le fichier `.env` contient les paramètres suivants :

```env
APP_VERSION=1.0.0
APP_PORT=8080
```

- `APP_VERSION` définit le tag utilisé pour nommer l'image construite localement.
- `APP_PORT` définit le port de la machine hôte utilisé pour accéder à l'application. Le port Apache dans le conteneur est `80`.

Il est possible de modifier `APP_PORT` si le port `8080` est déjà utilisé.

## 5. Construire et démarrer l'application

Depuis le répertoire du projet, exécuter :

```bash
docker compose up -d --build
```

Cette commande :

- construit l'image à partir du `Dockerfile` ;
- crée le conteneur défini dans `compose.yaml` ;
- démarre le conteneur en arrière-plan.

Le service utilise le port `80` à l'intérieur du conteneur et le port `8080` sur la machine hôte par défaut.

## 6. Vérifier le déploiement

### Vérifier l'état du conteneur

```bash
docker compose ps
```

Le service `web` doit apparaître comme démarré.

### Consulter les journaux

```bash
docker compose logs
```

Pour suivre les journaux du service en temps réel :

```bash
docker compose logs -f web
```

Utiliser `Ctrl + C` pour quitter le suivi des journaux. Cela n'arrête pas le conteneur.

### Accéder à l'application

Ouvrir un navigateur et saisir :

```text
http://localhost:8080
```

Depuis un autre ordinateur du réseau, utiliser l'adresse IP de la machine qui héberge Docker :

```text
http://ADRESSE_IP_DU_SERVEUR:8080
```

### Tester le point de contrôle de santé

Ouvrir :

```text
http://localhost:8080/health.php
```

Ce point de contrôle doit retourner une réponse indiquant que l'application fonctionne.

## 7. Modifier la version de l'application

La variable `APP_VERSION` du fichier `.env` permet de définir le tag de l'image construite localement.

Par exemple :

```env
APP_VERSION=1.1.0
APP_PORT=8080
```

Après modification, reconstruire et redémarrer le service :

```bash
docker compose up -d --build
```

## 8. Arrêter l'application

Pour arrêter et supprimer le conteneur ainsi que le réseau créé par Docker Compose :

```bash
docker compose down
```

Cette commande ne supprime pas le Dockerfile, les fichiers du projet ni les images Docker locales.

## 9. Résolution des problèmes courants

| Problème | Vérification ou solution |
|---|---|
| La construction échoue | Vérifier que le Dockerfile et les fichiers PHP sont présents dans le dossier du projet. |
| Le téléchargement de l'image de base échoue | Vérifier la connexion Internet et relancer `docker compose up -d --build`. |
| Le port 8080 est déjà utilisé | Modifier `APP_PORT` dans `.env`, puis relancer `docker compose up -d --build`. |
| L'application ne s'affiche pas | Vérifier le conteneur avec `docker compose ps` et consulter `docker compose logs web`. |
| Accès impossible depuis un autre ordinateur | Utiliser l'adresse IP du serveur et vérifier que le pare-feu autorise le port configuré. |

## 10. Images publiées sur Docker Hub

Les images construites pour ce TP ont également été publiées dans le dépôt Docker Hub suivant :

https://hub.docker.com/r/rider0028/mon-app-php

Les tags disponibles sont :

- `rider0028/mon-app-php:1.0.0`
- `rider0028/mon-app-php:1.1.0`

**Remarque :** la commande `docker compose up -d --build` décrite dans cette procédure construit l'image à partir du Dockerfile livré. Elle ne télécharge pas les tags publiés sur Docker Hub. Pour déployer directement une image du registre sans reconstruire l'application, le fichier `compose.yaml` doit référencer `rider0028/mon-app-php:<tag>` dans sa propriété `image` et ne pas demander de construction locale avec `build`.