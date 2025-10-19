---
title: Conception
author: T. KARCHER
creator: Typora inc.
subject: Documentation
header:
footer: Conception - T. KARCHER - Page ${pageNo} / ${totalPages}


---

# Conception

---

**Date de création :** 19/10/2025 - T. KARCHER  
**Date de modification :** 19/10/2025 - T. KARCHER  
**Matière :** Conception  

---

## Sommaire

> [TOC]

<div style="page-break-after:always"></div>

## 1. Introduction

Ce document a pour but de regrouper les éléments nécessaires à la complétion du rendu 4. On y retrouve les diagrammes de contexte statique, de cas d'utilisation, le modèle entités-associations fourni et le modèle relationnel, mais aussi la maquette complète, wireframe, charte graphique et parcours utilisateurs au travers de liens figma. 
Les éléments de configuration et architecture n'ont pas changé depuis le dernier rendu.

## 2. Diagrammes

### 2.1 Diagramme de contexte statique



![](./assets/loisirs-co-contexte-statique.png)



### 2.2 Diagramme de cas d'utilisations



![](./assets/loisirs-co-cas-utilisation.png)



### 2.3 Modèle entités-associations



![modèle entités-associations](./assets/modele-entites-associtions-1760878102056-6.jpg)



### 2.4 Modèle relationnel

#### 	2.4.1 Version schéma

![](./assets/modele-relationnel.jpg)

#### 	2.4.2 Version textuelle

**Adherents** = (<u>numAdherent</u> INT, nom VARCHAR(100) , prenom VARCHAR(100) , adresse VARCHAR(255) , codePostal CHAR(5) , ville VARCHAR(100) , dateNaissance DATE);
**Activites** = (<u>numActivite</u> INT, nomActivite VARCHAR(50) , coutUnitaire DECIMAL(6,2), prixUnitaire DECIMAL(6,2));
**Seances** = (<u>numSeance</u> INT , dateDebut DATE, heureDebut TIME, #numActivite);
**Participe** = (<u>#numAdherent</u>, <u>#numSeance</u>, noteAppreciation INT);



### 2.5 Modèle physique

#### 	2.5.1 Script MariaDB

```sql
-- ================================================
-- Configuration de la base de données
-- ================================================
CREATE DATABASE IF NOT EXISTS loisirs_co 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE loisirs_co;

-- ================================================
-- Table des adhérents
-- ================================================
CREATE TABLE Adherents(
   numAdherent INT AUTO_INCREMENT,
   nom VARCHAR(100)  NOT NULL,
   prenom VARCHAR(100)  NOT NULL,
   adresse VARCHAR(255)  NOT NULL,
   codePostal CHAR(5)  NOT NULL,
   ville VARCHAR(100)  NOT NULL,
   dateNaissance DATE NOT NULL,
   PRIMARY KEY(numAdherent)
);

-- ================================================
-- Table des activités
-- ================================================
CREATE TABLE Activites(
   numActivite INT AUTO_INCREMENT,
   nomActivite VARCHAR(50)  NOT NULL,
   coutUnitaire DECIMAL(6,2)   NOT NULL,
   prixUnitaire DECIMAL(6,2)   NOT NULL,
   PRIMARY KEY(numActivite),
   UNIQUE(nomActivite)
);

-- ================================================
-- Table des séances
-- ================================================
CREATE TABLE Seances(
   numSeance INT AUTO_INCREMENT,
   dateDebut DATE NOT NULL,
   heureDebut TIME NOT NULL,
   numActivite INT NOT NULL,
   PRIMARY KEY(numSeance),
   FOREIGN KEY(numActivite) REFERENCES Activites(numActivite)
);

-- ================================================
-- Table des participations
-- ================================================
CREATE TABLE Participe(
   numAdherent INT,
   numSeance INT,
   noteAppreciation INT,
   PRIMARY KEY(numAdherent, numSeance),
   FOREIGN KEY(numAdherent) REFERENCES Adherents(numAdherent),
   FOREIGN KEY(numSeance) REFERENCES Seances(numSeance)
);

```

#### 	2.5.2 Jeux de données test (à venir)

*À développer dans le cadre du Rendu 5 - Développement de l'application.*

Le jeu de données de test comprendra :

- 5 adhérents
- 3 activités
- 10 séances
- 15 participations avec notes

## 3. Design et ergonomie

### 3.1 Charte graphique

https://www.figma.com/design/yNv0aypea6HWDS3dAjTcOB/Loisir-Co?node-id=131-4&t=PptyCwzQCPfkCrlX-1

### 3.2 Parcours utilisateurs

https://www.figma.com/board/jqUQjKPTWg6m0NamRFdXEG/Parcours-utilistateurs?node-id=0-1&t=Y9G2hCNDCe2AAyAk-1

### 3.3 Maquette et wireframe

#### 	3.3.1 Wireframe

https://www.figma.com/design/yNv0aypea6HWDS3dAjTcOB/Loisir-Co?node-id=1-3&t=PptyCwzQCPfkCrlX-1

#### 	3.3.2 Maquette

https://www.figma.com/design/yNv0aypea6HWDS3dAjTcOB/Loisir-Co?node-id=137-2222&t=PptyCwzQCPfkCrlX-1

---

*Document réalisé dans le cadre du cours de conception*