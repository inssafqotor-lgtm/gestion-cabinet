# Gestion des Rendez-vous d'un Cabinet

## Description

Cette application web développée avec Laravel permet la gestion des rendez-vous d'un cabinet. Elle facilite l'organisation des consultations en permettant l'ajout, la modification, la suppression et la consultation des rendez-vous.

## Fonctionnalités

- Authentification des utilisateurs
- Gestion des patients
- Gestion des rendez-vous
- Ajout d'un rendez-vous
- Modification d'un rendez-vous
- Suppression d'un rendez-vous
- Consultation de la liste des rendez-vous
- Tableau de bord avec statistiques

## Technologies utilisées

- Laravel
- PHP
- MySQL
- Blade
- Bootstrap / Tailwind CSS
- JavaScript

## Installation

### Cloner le projet

```bash
git clone <url-du-projet>
```

### Installer les dépendances

```bash
composer install
```

### Configurer l'environnement

Copier le fichier `.env` :

```bash
cp .env.example .env
```

Configurer la base de données :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=laravel_1
DB_USERNAME=root
DB_PASSWORD=
```

### Générer la clé de l'application

```bash
php artisan key:generate
```

### Exécuter les migrations

```bash
php artisan migrate
```

### Lancer le serveur

```bash
php artisan serve
```

L'application sera disponible à l'adresse :

```text
http://127.0.0.1:8000
```

## Base de données

La base de données contient principalement :

- Utilisateurs
- Patients
- Rendez-vous

## Version

Version 1.0