# Retour d'expérience – TP Docker

Ce TP m'a permis de mieux comprendre le fonctionnement de Docker et son importance dans le développement et le déploiement des applications. J'ai notamment compris la différence entre une image et un conteneur : l'image représente un modèle contenant les éléments nécessaires à l'exécution d'une application, tandis que le conteneur est une instance de cette image en cours d'exécution.

J'ai également appris à installer Docker sur Windows et à comprendre le rôle de WSL (Windows Subsystem for Linux), qui permet notamment à Docker Desktop d'utiliser un environnement Linux pour exécuter les conteneurs Linux. Durant les manipulations, j'ai pu découvrir comment créer, télécharger, démarrer, arrêter et supprimer des images et des conteneurs à l'aide des commandes Docker.

Une autre étape importante a été la publication de mes images sur Docker Hub. Cela m'a permis de comprendre comment distribuer une application sous forme d'image et la rendre accessible à d'autres utilisateurs sans leur transmettre nécessairement le code source.

Enfin, j'ai découvert Docker Compose pour orchestrer les services à partir d'un fichier YAML, ainsi que les volumes de type *bind mount*, qui permettent de synchroniser les fichiers du projet avec le conteneur pendant le développement. Cette fonctionnalité est particulièrement intéressante puisqu'elle permet de voir les modifications du code sans reconstruire systématiquement l'image.

En conclusion, ce TP m'a permis d'acquérir des bases pratiques sur la conteneurisation et de mieux comprendre son utilité pour rendre les environnements de développement et de déploiement plus reproductibles et faciles à partager.