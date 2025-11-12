---
title: Guide d'Installation du Projet
author: T. KARCHER
creator: Typora inc.
subject: Documentation
header:
footer: Guide d'Installation du Projet - T. KARCHER - Page "${pageNo}" / "${totalPages}"

---

# Guide d'Installation du Projet

---

**Date de création :** 01/09/2025 - T. KARCHER
**Date de modification :** 12/11/2025 - T. KARCHER
**Matière :** Documentation

---

## Sommaire

> [TOC]

<div style="page-break-after:always"></div>

## Prérequis
- PHP 7.4+
- Composer
- Node.js & npm
- VSCode avec l'extension "Live Sass Compiler"

## Installation

### 1. Installer les dépendances PHP
```bash
composer install
```

### 2. Installer les dépendances Node
```bash
npm install
```

### 3. Configurer l'environnement
```bash
cp .env.exemple .env
# Éditer .env avec votre configuration
```

### 4. Compiler le SCSS (VSCode)
1. Ouvrir VSCode
2. Installer l'extension "Live Sass Compiler" (Glenn Marks)
3. Ouvrir `public/assets/css/main.scss`
4. Cliquer sur "Watch Sass" dans la barre d'état en bas
5. L'extension compilera automatiquement `main.scss` vers `main.css`

**Note :** Le fichier `.vscode/settings.json` contient la configuration du Live Sass Compiler.

## Structure du Projet

```
projet-ran/
├── app/              # Code de l'application
├── config/           # Fichiers de configuration
├── public/           # Racine web publique
│   ├── assets/
│   │   ├── css/
│   │   │   ├── main.scss     # Utilitaires Bootstrap (source)
│   │   │   ├── main.css      # Bootstrap compilé (généré)
│   │   │   └── style.css     # Styles personnalisés
│   │   ├── js/
│   │   └── fonts/
│   └── index.php
├── vendor/           # Dépendances PHP (gitignored)
├── node_modules/     # Dépendances Node (gitignored)
├── .env              # Configuration environnement (gitignored)
└── composer.json     # Dépendances PHP
```

## Architecture CSS

### Utilitaires Bootstrap
- **Source :** `public/assets/css/main.scss`
- **Compilé :** `public/assets/css/main.css`
- Inclut uniquement les utilitaires Bootstrap (spacing, flexbox, display, etc.)
- Aucun composant Bootstrap pour garder un fichier léger

### Styles Personnalisés
- **Fichier :** `public/assets/css/style.css`
- Système de boutons personnalisé (`.cta`, `.cta-primary`, etc.)
- Variables CSS personnalisées dans `:root`

## Workflow de Développement

1. Éditer le SCSS : `public/assets/css/main.scss`
2. Live Sass Compiler compile automatiquement vers `main.css`
3. Éditer les styles personnalisés : `public/assets/css/style.css`
4. Rafraîchir le navigateur pour voir les changements

## Déploiement

### Option A : Avec le CSS compilé dans Git
Déployer simplement les fichiers - le CSS est déjà compilé.

### Option B : Sans le CSS compilé dans Git
Décommenter les lignes dans `.gitignore` :
```
/public/assets/css/main.css
/public/assets/css/main.css.map
```

Puis compiler le CSS lors du déploiement :
```bash
npm install
npm run build  # (vous devrez ajouter ce script)
```
