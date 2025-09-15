#!/bin/bash

source ./config.sh

echo "Ajout des templates dans les fichiers .md..."
# Fonction pour créer le template markdown
create_md_template() {
    local file_path="$1"
    local title="$2"
    local current_date
    current_date=$(date +%d/%m/%Y)

    cat > "$file_path" << EOF
---
title: [TITRE DU DOCUMENT]
author: T. KARCHER
creator: Typora inc.
subject: Documentation
header:
footer: [TITRE DU DOCUMENT] - T. KARCHER - Page "\${pageNo}" / "\${totalPages}"


---

# [TITRE DU DOCUMENT]

---

**Date de création :** [DATE] - T. KARCHER  
**Date de modification :** [DATE] - T. KARCHER  
**Matière :** Documentation  

---

## Sommaire

> [TOC]

<div style="page-break-after:always"></div>

## 1. Introduction

[Présentation du sujet, contexte, objectifs]

## 2. [Titre de section principal]

### 2.1 [Sous-section]

[Contenu]

### 2.2 [Sous-section]

[Contenu]

## 3. [Titre de section principal]

### 3.1 [Sous-section]

[Contenu]

### 3.2 [Sous-section]

[Contenu]

## 4. [Titre de section principal]

[Contenu]

## 5. Conclusion

[Synthèse, bilan, perspectives]

---

*Document réalisé dans le cadre du cours de [MATIÈRE]*
EOF
}

# Application du template aux fichiers de documentation
echo "  - Fichiers du projet..."
create_md_template "$PROJECT_PATH/docs/projet/planification.md" "Planification"
create_md_template "$PROJECT_PATH/README.md" "README"

echo "  - Fichiers techniques..."
create_md_template "$PROJECT_PATH/docs/technique/architecture.md" "Architecture"
create_md_template "$PROJECT_PATH/docs/technique/conventions.md" "Conventions"
create_md_template "$PROJECT_PATH/docs/technique/installations.md" "Installations"
create_md_template "$PROJECT_PATH/docs/technique/api.md" "API"
create_md_template "$PROJECT_PATH/docs/technique/diagrammes.md" "Diagrammes"
create_md_template "$PROJECT_PATH/docs/technique/maintenance.md" "Maintenance"
create_md_template "$PROJECT_PATH/docs/technique/déploiement.md" "Déploiement"

echo "  - Fichiers utilisateur..."
create_md_template "$PROJECT_PATH/docs/utilisateur/installation.md" "Installation"
create_md_template "$PROJECT_PATH/docs/utilisateur/manuelAdministrateur.md" "Manuel Administrateur"
create_md_template "$PROJECT_PATH/docs/utilisateur/manuelUtilisation.md" "Manuel Utilisation"