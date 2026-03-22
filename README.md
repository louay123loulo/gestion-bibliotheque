# 📚 Gestion de Bibliothèque

**Auteur** : Louay  
**Projet** : Application web PHP/MySQL pour la gestion d'une bibliothèque

## Description

Application web complète permettant de gérer les livres et les catégories d'une bibliothèque. Le projet suit l'architecture **MVC** (Modèle-Vue-Contrôleur) et offre à la fois un espace d'administration (Back Office) et une interface publique (Front Office).

## Technologies utilisées

- **PHP 8** avec architecture MVC
- **MySQL** (MariaDB) via phpMyAdmin
- **Bootstrap 5** pour le design responsive
- **JavaScript** pour la validation côté client
- **PDO** pour les requêtes sécurisées

## Structure du projet

```
├── config.php              → Configuration et connexion BDD
├── index.php               → Point d'entrée (redirection)
├── projetweb.sql           → Script SQL de la base de données
├── Controllers/
│   ├── BookController.php      → Logique métier des livres
│   └── CategoryController.php  → Logique métier des catégories
├── Models/
│   ├── Book.php                → Modèle Livre
│   └── Category.php            → Modèle Catégorie
└── Views/
    ├── Backoffice/             → Interface administrateur (CRUD)
    └── Frontoffice/            → Interface publique (catalogue)
```

## Installation

### 1. Importer la base de données
- Ouvrir **phpMyAdmin**
- Créer une base de données nommée `projetweb`
- Importer le fichier `projetweb.sql`

### 2. Vérifier la configuration
Le fichier `config.php` contient les paramètres de connexion :
- **Serveur** : localhost
- **Utilisateur** : root
- **Mot de passe** : *(vide par défaut sur XAMPP)*
- **Base de données** : projetweb

### 3. Lancer le projet
1. Démarrer **Apache** et **MySQL** via XAMPP
2. Placer le projet dans le dossier `htdocs`
3. Accéder à : `http://localhost/gestion-bibliotheque/`

## Fonctionnalités

### Back Office (Administration)
- ✅ Ajouter / Modifier / Supprimer des **livres**
- ✅ Ajouter / Modifier / Supprimer des **catégories**
- ✅ Validation des formulaires (côté client et serveur)

### Front Office (Public)
- ✅ Consulter le catalogue de livres
- ✅ Voir les détails d'un livre
