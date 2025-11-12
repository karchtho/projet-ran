---
title: Loisirs&Co
author: T. KARCHER
creator: Typora inc.
subject: Documentation
header:
footer: Loisirs&Co - T. KARCHER - Page "${pageNo}" / "${totalPages}"

---

# Loisirs&Co

---

**Date de création :** 01/09/2025 - T. KARCHER
**Date de modification :** 12/11/2025 - T. KARCHER
**Matière :** Documentation

---

## Sommaire

> [TOC]

<div style="page-break-after:always"></div>

## 1. Présentation du Projet

Loisirs&Co est une application web de gestion d'activités et d'adhérents pour une association. Elle permet de gérer les séances d'activités, le planning, les participants et leurs appréciations sur les séances.

L'application offre une interface simple et intuitive pour :
- Consulter les activités disponibles et leur planning
- Voir la liste complète des adhérents
- Gérer les participations aux séances
- Noter les séances selon son appréciation (système d'étoiles 1-5)
- Accéder aux statistiques basiques via le tableau de bord

## 2. Stack Technique

### Backend
- **PHP 8.3** - Langage de programmation serveur
- **MariaDB 10.11** - Base de données
- **Architecture MVC personnalisée** - Sans framework lourd
- **Système de routing personnalisé** - URL rewriting via Apache

### Frontend
- **HTML5** - Structure
- **CSS3** - Styles (Grid, Flexbox, variables CSS)
- **JavaScript ES6+** - Interactivité
- **Bootstrap 5** - Utilitaires (spacing, responsive)
- **FontAwesome 7.0.1** - Icônes

### Infrastructure
- **Apache 2.4** - Serveur web
- **Session PHP** - Gestion de l'authentification
- **Git** - Gestion de version

## 3. Fonctionnalités Principales

- ✅ Authentification complète (vérification en base de données)
- ✅ Base de données MySQL/MariaDB (PDO avec prepared statements)
- ✅ 5 modèles de données avec requêtes SQL sécurisées
- ✅ API REST complète (CRUD, validation, gestion d'erreurs JSON)
- ✅ Tableau de bord avec statistiques (activités, adhérents, satisfactions)
- ✅ Consultation des activités avec calendrier des séances
- ✅ Liste complète des adhérents avec édition
- ✅ Système de notation par étoiles (1-5)
- ✅ Gestion des modales (CRUD via fetch API)
- ✅ Responsive design (mobile-friendly)
- ✅ Gestion d'erreurs complète (404/500 avec logging)

## 4. Structure du Projet

```
projet-ran/
├── app/                          # Code applicatif
│   ├── core/                     # Classes centrales
│   │   ├── Router.php            # Système de routing avec gestion d'erreurs
│   │   ├── Auth.php              # Gestion authentification & sessions
│   │   ├── BaseController.php    # Classe parente des contrôleurs
│   │   └── ApiController.php     # API REST (CRUD, validation, JSON)
|   |   
│   ├── controllers/              # 4 contrôleurs web
│   │   ├── AuthController.php    # Login/logout
│   │   ├── HomeController.php    # Tableau de bord
│   │   ├── ActivitesController.php
│   │   └── AdherentsController.php
│   ├── models/                   # 5 modèles avec requêtes SQL
│   │   ├── Users.php
│   │   ├── Activites.php
│   │   ├── Adherents.php
│   │   ├── Seances.php
│   │   └── Participants.php
│   ├── views/                    # Vues HTML organisées par contrôleur
│   │   ├── layout/               # Header, footer, layout commun
│   │   ├── auth/, home/, activites/, adherents/
│   │   └── errors/               # Pages 404 et 500
│   └── logs/                     # Logs d'erreurs (app/logs/errors.log)
├── public/                       # Racine web publique
│   ├── index.php                 # Point d'entrée unique
│   ├── .htaccess                 # Routing URL rewriting Apache
│   └── assets/                   # CSS, JS, images, fonts
├── config/                       # Configuration (constants PHP)
├── database/                     # Base de données
│   ├── schema.sql                # Schéma complet (tables, FK, constraints)
│   ├── small_seeds.sql           # 7KB données test
│   └── big_seeds.sql             # 134KB données mockaroo
├── docs/                         # Documentation complète
│   ├── technique/                # 7 docs techniques
│   │   ├── configurationEnvironnement.md
│   │   ├── architecture-application.md
│   │   ├── API.md                # Documentation REST API
│   │   ├── SECURITY.md           # Enjeux & recommandations sécurité
│   │   ├── gestion-erreurs.md
│   │   ├── gestion-modales.md
│   │   └── REQUETES_SQL.md       # Documentation des 30+ requêtes SQL
│   ├── projet/                   # Gestion de projet & conception
│   └── utilisateur/              # Manuels utilisateur (à remplir)
├── .env.exemple                  # Template variables d'environnement
├── .gitignore                    # Fichiers ignorés par Git
├── README.md                     # Ce fichier
└── composer.json                 # Dépendances PHP (future intégration)
```

## 5. Démarrage Rapide

### Cloner le projet
```bash
git clone git@gitlab.com:votre-username/projet-ran.git
cd projet-ran
```

### Installation dans une VM
- Suivre le [Guide de Configuration de l'Environnement](docs/technique/configurationEnvironnement.md)
- Stack LAMP : Ubuntu Server, Apache 2.4, PHP 8.3, MariaDB 10.11

### Accéder à l'application
```
http://projet-ran.local/
```

### Authentification
L'application requiert une authentification. Les identifiants de test sont disponibles dans les données de seed :

```php
// Exemple (voir database/small_seeds.sql)
Email: test@example.com
Password: password123
```

Les mots de passe sont hachés avec `password_hash()` (bcrypt) et vérifiés avec `password_verify()`.

## 6. Documentation Complète

Retrouvez la documentation complète dans le dossier `docs/` :

### Documentation Technique (7 fichiers)
- [Configuration de l'environnement](docs/technique/configurationEnvironnement.md) - Setup VM LAMP complet
- [Architecture de l'application](docs/technique/architecture-application.md) - MVC, routing, auth, modèles
- [API REST](docs/technique/API.md) - Endpoints CRUD, validation, exemples
- [Gestion des erreurs](docs/technique/gestion-erreurs.md) - Système 2-niveaux, logging, pages d'erreur
- [Gestion des modales](docs/technique/gestion-modales.md) - Système JS pour CRUD
- [Requêtes SQL](docs/technique/REQUETES_SQL.md) - Documentation des 30+ requêtes par modèle
- [Sécurité](docs/technique/SECURITY.md) - Enjeux critiques et recommandations
- [Setup PHP, Docs, CSS](docs/technique/setupPhpDocsCss.md) - Installation dépendances

### Documentation Projet
- [Conception & Diagrammes](docs/projet/conception.md) - MER, modèle relationnel
- [Gestion du Projet GitLab](docs/projet/gestionProjetGitLab.md) - Workflow Git

## 7. Statut du Projet

Ce projet est en **phase finale de développement** avant présentation orale.

### ✅ Complètement Implémenté
- Architecture MVC personnalisée avec routing intelligent
- Base de données MySQL complète (schema + seeds)
- 5 modèles avec requêtes SQL sécurisées (Prepared Statements)
- Authentification avec hachage bcrypt des mots de passe
- Système de gestion d'erreurs (404/500 avec logging)
- API REST complète (CRUD, validation côté serveur)
- Système de modales JavaScript avec fetch API
- Responsive design optimisé mobile

### ⚠️ Avant Production
**Points de sécurité à adresser :**
- [ ] Migrer identifiants BD vers `.env` (voir [SECURITY.md](docs/technique/SECURITY.md))
- [ ] Ajouter tokens CSRF sur formulaires
- [ ] Implémenter rate limiting sur login
- [ ] Configurer headers de sécurité HTTP

Voir [Notes de Sécurité](docs/technique/SECURITY.md) pour les détails et plan de sécurisation.

---

*Document réalisé dans le cadre d'une formation en développement web*
