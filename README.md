# Touche pas au klaxon

Application web de covoiturage inter-sites réalisée en PHP avec une architecture MVC.

---

# Fonctionnalités

## Visiteur

* Consultation des trajets disponibles
* Consultation des détails d’un trajet
* Accès au formulaire de connexion

## Utilisateur connecté

* Création d’un trajet
* Modification de ses propres trajets
* Suppression de ses propres trajets
* Messages flash Bootstrap

## Administrateur

* Dashboard administrateur
* Gestion des agences
* Liste des utilisateurs
* Gestion des trajets
* Suppression des trajets

---

# Technologies utilisées

* PHP 8
* MySQL / MariaDB
* PDO
* Architecture MVC
* Bootstrap
* Sass
* Composer
* PHPStan
* PHPUnit

---

# Installation

## 1. Cloner le projet

```bash
git clone https://github.com/Opokup/Touche-pas-au-klaxon.git
cd touche-pas-au-klaxon
```

## 2. Installer les dépendances PHP

```bash
composer install
```

## 3. Installer les dépendances front

```bash
npm install
```

## 4. Compiler Sass

```bash
npx sass public/assets/scss/style.scss public/assets/css/style.css
```

---

# Base de données

## Scripts SQL

Les scripts SQL se trouvent dans le dossier :

```txt
database/
```

### Création de la base

```txt
database/01_create_database.sql
```

### Insertion des données de test

```txt
database/02_seed_database.sql
```

## Nom de la base

```txt
touche_pas_au_klaxon
```

---

# Configuration

Le fichier de configuration de la base de données se trouve ici :

```txt
config/database.php
```

Configuration locale avec XAMPP :

```php
<?php

return [
    'host' => 'localhost',
    'dbname' => 'touche_pas_au_klaxon',
    'username' => 'root',
    'password' => '',
];
```

---

# Lancement du projet

Depuis la racine du projet :

```bash
php -S localhost:8000 -t public
```

Puis ouvrir dans le navigateur :

```txt
http://localhost:8000
```

---

# Comptes de test

## Administrateur

```txt
Email : admin@klaxon.fr
Mot de passe : password
```

## Utilisateur

```txt
Email : alexandre.martin@email.fr
Mot de passe : password
```

---

# Qualité du code

## PHPStan

Lancer l’analyse statique :

```bash
vendor/bin/phpstan analyse
```

## PHPUnit

Lancer les tests :

```bash
vendor/bin/phpunit
```

---

# Architecture du projet

```txt
app/
 ├── Controllers/
 ├── Core/
 ├── Models/
 └── Views/

config/
database/
public/
tests/
vendor/
```

---

# Sécurité

Le projet utilise :

* des middlewares d’authentification
* des middlewares administrateur
* des requêtes préparées PDO
* la protection des accès utilisateurs
* des messages flash sécurisés
* htmlspecialchars() pour l’affichage

---

# Livrables

Le projet contient :

* le code source de l’application
* les scripts SQL
* les tests PHPUnit
* la configuration PHPStan
* le README d’installation
* les captures d’écran
* le PDF final
