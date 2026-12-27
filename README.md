# CovoitGo – Application de covoiturage

## Présentation

CovoitGo est une application web de covoiturage permettant aux utilisateurs de publier des trajets, rechercher des destinations, réserver des places et partager des avis.

Ce projet a pour objectif de développer une application Back-End avec PHP et MySQL, en respectant les bonnes pratiques de sécurité et la gestion d'une base de données relationnelle.

## Technologies utilisées

- HTML5, CSS3 et JavaScript
- PHP – MySQLi
- MySQL
- Docker et Docker Compose
- Git et GitHub
- Draw.io (conception UML et ERD)

## Fonctionnalités principales

### Authentification

- Inscription et connexion des utilisateurs.
- Déconnexion et gestion des sessions PHP.
- Sécurisation des mots de passe avec `password_hash()` et `password_verify()`.

### Gestion des trajets

- Publication, consultation, modification et suppression des trajets.
- Recherche par ville de départ et ville d'arrivée.
- Gestion du prix, de la date, de l'heure et du nombre de places.

### Gestion des réservations

- Réservation d'une ou plusieurs places.
- Consultation des réservations et de leurs statuts.
- Vérification des places disponibles.
- Interdiction de réserver son propre trajet.

### Gestion des avis

- Publication d'une note et d'un commentaire après un trajet effectué.
- Consultation des avis des passagers.
- Vérification de l'existence d'une réservation valide.

## Aperçu de l'interface

![Interface de CovoitGo](assets/images/interface.png)

## Conception UML

### Diagramme de cas d'utilisation (Use Case)

![Diagramme de cas d'utilisation](assets/images/use_case%20.png)

### Diagramme ERD

![Diagramme ERD](assets/images/ERD.png)

## Base de données

La base de données MySQL contient les quatre tables suivantes :

| Table | Description |
| --- | --- |
| `users` | Informations des utilisateurs. |
| `trips` | Trajets publiés par les conducteurs. |
| `reservations` | Réservations effectuées par les passagers. |
| `reviews` | Notes et commentaires associés aux réservations. |

Un même utilisateur peut être conducteur ou passager selon le trajet.

Les fichiers SQL se trouvent dans le dossier `databases/` :

- `base.sql` : création des tables, relations et contraintes.
- `insert.sql` : insertion des données de test.

## Structure du projet

```text
CovoitGo/
├── assets/
│   ├── css/
│   ├── images/
│   └── js/
├── config/
│   └── database.php
├── databases/
│   ├── base.sql
│   └── insert.sql
├── includes/
│   ├── auth.php
│   ├── footer.php
│   └── header.php
├── pages/
│   ├── details.php
│   ├── login.php
│   ├── logout.php
│   ├── mes-trajets.php
│   ├── publier.php
│   ├── reservations.php
│   ├── search.php
│   ├── signup.php
│   ├── trips.php
│   └── update.php
├── .env
├── .gitignore
├── compose.yaml
├── Dockerfile
├── index.php
└── README.md
```

## Installation et lancement

### 1. Cloner le projet

```bash
git clone https://github.com/HafssaBoukniter/CovoitGo.git
cd CovoitGo
```

### 2. Configurer les variables d'environnement

Créer un fichier `.env` contenant les paramètres de connexion MySQL utilisés par Docker Compose. Ne pas publier les identifiants et mots de passe sur GitHub.

### 3. Lancer les conteneurs Docker

```bash
docker compose up -d --build
```

### 4. Vérifier les conteneurs

```bash
docker ps
```

### 5. Initialiser la base de données

Si les scripts SQL ne sont pas exécutés automatiquement par Docker, importer `databases/base.sql`, puis `databases/insert.sql` dans la base MySQL.

### 6. Accéder à l'application

Ouvrir l'adresse suivante dans le navigateur :

```text
http://localhost:8080
```


Créer un fichier `.env` à la racine du projet et renseigner les variables suivantes :

```env
MYSQL_HOST=
MYSQL_PORT=
MYSQL_DATABASE=
MYSQL_USER=
MYSQL_PASSWORD=
MYSQL_ROOT_PASSWORD=
```


## Sécurité

- Requêtes préparées avec MySQLi pour prévenir les injections SQL.
- Validation des données reçues en PHP.
- Utilisation de `htmlspecialchars()` lors de l'affichage des données.
- Hachage des mots de passe.
- Protection des pages privées avec les sessions PHP.
- Vérification des autorisations avant les opérations de modification et de suppression.

## Auteur

**Hafssa Boukniter**

Développeuse Full Stack & Mobile – YouCode Safi