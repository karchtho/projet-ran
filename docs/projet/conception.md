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
**Date de modification :** 10/11/2025 - T. KARCHER  
**Matière :** Conception  

---

## Sommaire

> [TOC]

<div style="page-break-after:always"></div>

## 1. Introduction

Ce document a pour but de regrouper les éléments nécessaires à la complétion du rendu 4. On y retrouve les diagrammes de contexte statique, de cas d'utilisation, le modèle entités-associations fourni et le modèle relationnel, mais aussi la maquette complète, wireframe, charte graphique et parcours utilisateurs au travers de liens figma. 
Les éléments de configuration et architecture n'ont pas changé depuis le dernier rendu.
Après mise à jour, le script de création de la base de données ainsi qu'on jeu de donénes test sont maintenant disponibles.

## 2. Diagrammes

### 2.1 Diagramme de contexte statique



![](./assets/loisirs-co-contexte-statique.png)



### 2.2 Diagramme de cas d'utilisations

![](./assets/loisirs-co-cas-utilisation.png)



### 2.3 Modèle entités-associations



![modèle entités-associations](./assets/modele-entites-associtions.jpg)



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
DROP DATABASE IF EXISTS loisirs_co;

-- ================================================
-- Configuration de la base de données
-- ================================================
CREATE DATABASE IF NOT EXISTS loisirs_co CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE loisirs_co;

-- ================================================
-- Table des adhérents
-- ================================================
CREATE TABLE Adherents (
    numAdherent INT AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    adresse VARCHAR(255) NOT NULL,
    codePostal CHAR(5) NOT NULL,
    ville VARCHAR(100) NOT NULL,
    dateNaissance DATE NOT NULL,
    PRIMARY KEY (numAdherent),
    CHECK codePostal REGEXP '^[0-9]{5}$' -- A ajouter éventuellement en prod même si déjà vérifié en js et php...
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;


-- ================================================
-- Table des utilisateurs
-- ================================================
CREATE TABLE Users (
    userId INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    photo VARCHAR(255) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'membre') DEFAULT 'membre',
    numAdherent INT,
    Foreign Key (numAdherent) REFERENCES Adherents (numAdherent) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ================================================
-- Table des activités
-- ================================================
CREATE TABLE Activites (
    numActivite INT AUTO_INCREMENT,
    nomActivite VARCHAR(50) NOT NULL,
    coutUnitaire DECIMAL(6, 2) NOT NULL,
    prixUnitaire DECIMAL(6, 2) NOT NULL,
    photo VARCHAR(255),
    icone VARCHAR(255),
    PRIMARY KEY (numActivite),
    UNIQUE (nomActivite),
    CHECK (coutUnitaire >= 0),
    CHECK (prixUnitaire >= 0),
    CHECK (prixUnitaire >= coutUnitaire)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ================================================
-- Table des séances
-- ================================================
CREATE TABLE Seances (
    numSeance INT AUTO_INCREMENT,
    dateDebut DATE NOT NULL,
    heureDebut TIME NOT NULL,
    numActivite INT NOT NULL,
    PRIMARY KEY (numSeance),
    FOREIGN KEY (numActivite) REFERENCES Activites (numActivite) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ================================================
-- Table des participations
-- ================================================
CREATE TABLE Participe (
    numAdherent INT,
    numSeance INT,
    noteAppreciation INT,
    PRIMARY KEY (numAdherent, numSeance),
    FOREIGN KEY (numAdherent) REFERENCES Adherents (numAdherent) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (numSeance) REFERENCES Seances (numSeance) ON DELETE CASCADE ON UPDATE CASCADE,
    CHECK (
        noteAppreciation IS NULL
        OR (
            noteAppreciation > 0
            AND noteAppreciation <= 5
        )
    )
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;


```

#### 	2.5.2 Jeux de données test (à venir)

```sql
USE loisirs_co;

-- ================================================
-- Insertion des activités
-- ================================================
INSERT INTO Activites (nomActivite, coutUnitaire, prixUnitaire, photo, icone) VALUES
('escalade', 15.00, 25.00, 'https://upload.wikimedia.org/wikipedia/commons/5/50/Rock_Climbing_in_Iran.jpg', 'fa-solid fa-mountain-sun'),
('raquette', 20.00, 30.00, 'https://images.unsplash.com/photo-1728081931321-259cebd46e2c?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1171', 'fa-solid fa-table-tennis-paddle-ball'),
('cirque', 25.00, 40.00, 'https://plus.unsplash.com/premium_photo-1721640873455-4dd01645b918?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjF8fGNpcnF1ZXxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=500', 'fa-solid fa-masks-theater'),
('rock-acrobatique', 18.00, 28.00, 'https://upload.wikimedia.org/wikipedia/commons/2/23/Rock_acrobatique_tourniquet1.jpg', 'fa-solid fa-music'),
('tricot', 30.00, 45.00, 'https://images.pexels.com/photos/5691905/pexels-photo-5691905.jpeg', 'fa-solid fa-scissors'),
('yoga', 16.00, 26.00, NULL, 'fa-solid fa-spa'),
('poterie', 12.00, 20.00, NULL, 'fa-solid fa-jar'),
('randonnée', 22.00, 32.00, NULL, 'fa-solid fa-person-hiking');

-- ================================================
-- Insertion des adhérents (15)
-- ================================================
INSERT INTO Adherents (nom, prenom, adresse, codePostal, ville, dateNaissance) VALUES
('DUBOIS', 'Marie', '12 rue des Fleurs', '67000', 'Strasbourg', '1990-05-15'),
('MARTIN', 'Pierre', '45 avenue de la Liberté', '67100', 'Strasbourg', '1985-08-22'),
('BERNARD', 'Sophie', '8 place Kléber', '67000', 'Strasbourg', '1992-03-10'),
('Petit', 'Luc', '23 rue du Vieux Marché', '67200', 'Strasbourg', '1988-11-30'),
('DURAND', 'Camille', '56 boulevard de Nancy', '67000', 'Strasbourg', '1995-07-18'),
('LEROY', 'Thomas', '34 rue de la République', '67100', 'Strasbourg', '1987-01-25'),
('MOREAU', 'Julie', '18 avenue des Vosges', '67000', 'Strasbourg', '1993-09-12'),
('Simon', 'Alexandre', '67 rue du Faubourg', '67200', 'Strasbourg', '1991-04-08'),
('Laurent', 'Emma', '29 place de la Cathédrale', '67000', 'Strasbourg', '1989-12-20'),
('Lefebvre', 'Lucas', '42 rue des Étudiants', '67100', 'Strasbourg', '1994-06-14'),
('RENARD', 'Isabelle', '11 rue de Turenne', '67000', 'Strasbourg', '1988-03-07'),
('GARNIER', 'Marc', '99 avenue de Mulhouse', '67200', 'Strasbourg', '1980-11-18'),
('VINCENT', 'Sarah', '67 rue du Marais', '67000', 'Strasbourg', '1996-08-25'),
('ROUSSEAU', 'Olivier', '78 rue Saint-Louis', '67100', 'Strasbourg', '1986-02-14'),
('FONTAINE', 'Nathalie', '45 rue de Wissembourg', '67000', 'Strasbourg', '1992-07-09');

-- ================================================
-- Insertion des séances (Futures et passées susceptible de changer en fonction de la date de lecture)
-- ================================================
INSERT INTO Seances (dateDebut, heureDebut, numActivite) VALUES
-- Escalade : 8 séances
('2025-09-15', '18:00:00', 1), -- Passée
('2025-10-20', '18:00:00', 1), -- Passée
('2025-11-10', '18:00:00', 1), -- Passée
('2025-12-01', '18:00:00', 1), -- Passée
('2026-01-15', '18:00:00', 1), -- Future
('2026-02-19', '18:00:00', 1), -- Future
('2026-03-12', '18:00:00', 1), -- Future
('2026-04-05', '18:00:00', 1), -- Future

-- Raquette : 7 séances
('2025-09-16', '19:00:00', 2), -- Passée
('2025-10-21', '19:00:00', 2), -- Passée
('2025-11-11', '19:00:00', 2), -- Passée
('2025-12-02', '19:00:00', 2), -- Passée
('2026-01-16', '19:00:00', 2), -- Future
('2026-02-20', '19:00:00', 2), -- Future
('2026-03-13', '19:00:00', 2), -- Future

-- Cirque : 6 séances
('2025-09-17', '14:00:00', 3), -- Passée
('2025-10-22', '14:00:00', 3), -- Passée
('2025-11-12', '14:00:00', 3), -- Passée
('2025-12-03', '14:00:00', 3), -- Passée
('2026-01-17', '14:00:00', 3), -- Future
('2026-02-21', '14:00:00', 3), -- Future

-- Rock acrobatique : 6 séances
('2025-09-18', '20:00:00', 4), -- Passée
('2025-10-23', '20:00:00', 4), -- Passée
('2025-11-13', '20:00:00', 4), -- Passée
('2025-12-04', '20:00:00', 4), -- Passée
('2026-01-18', '20:00:00', 4), -- Future
('2026-02-22', '20:00:00', 4), -- Future

-- Tricot : 5 séances
('2025-09-19', '10:00:00', 5), -- Passée
('2025-10-24', '10:00:00', 5), -- Passée
('2025-11-14', '10:00:00', 5), -- Passée
('2026-01-19', '10:00:00', 5), -- Future
('2026-02-23', '10:00:00', 5), -- Future

-- Yoga : 7 séances
('2025-09-20', '17:30:00', 6), -- Passée
('2025-10-25', '17:30:00', 6), -- Passée
('2025-11-15', '17:30:00', 6), -- Passée
('2025-12-06', '17:30:00', 6), -- Passée
('2026-01-20', '17:30:00', 6), -- Future
('2026-02-24', '17:30:00', 6), -- Future
('2026-03-17', '17:30:00', 6), -- Future

-- Poterie : 6 séances
('2025-09-21', '19:30:00', 7), -- Passée
('2025-10-26', '19:30:00', 7), -- Passée
('2025-11-16', '19:30:00', 7), -- Passée
('2025-12-07', '19:30:00', 7), -- Passée
('2026-01-21', '19:30:00', 7), -- Future
('2026-02-25', '19:30:00', 7), -- Future

-- Randonnée : 5 séances
('2025-09-22', '18:30:00', 8), -- Passée
('2025-10-27', '18:30:00', 8), -- Passée
('2025-11-17', '18:30:00', 8), -- Passée
('2026-01-22', '18:30:00', 8), -- Future
('2026-02-26', '18:30:00', 8); -- Future

-- ================================================
-- Insertion des participations (beaucoup plus de données)
-- ================================================
INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
-- Marie (1) : escalade régulière
(1, 1, 5), (1, 2, 4), (1, 3, 5), (1, 4, 4), (1, 5, NULL), (1, 6, NULL),

-- Pierre (2) : raquette passionné
(2, 9, 4), (2, 10, 5), (2, 11, 3), (2, 12, 4), (2, 13, NULL),

-- Sophie (3) : cirque et yoga
(3, 17, 5), (3, 18, 4), (3, 19, 5), (3, 27, 4), (3, 28, 5), (3, 31, NULL),

-- Luc (4) : sport complet
(4, 1, 4), (4, 9, 4), (4, 17, 4), (4, 23, 5), (4, 34, NULL), (4, 40, NULL),

-- Camille (5) : escalade et tricot
(5, 2, 5), (5, 3, 4), (5, 29, 5), (5, 30, 4), (5, 32, NULL),

-- Thomas (6) : raquette et poterie
(6, 10, 5), (6, 11, 4), (6, 12, 5), (6, 35, 4), (6, 37, NULL),

-- Julie (7) : yoga et randonnée
(7, 27, 5), (7, 28, 5), (7, 29, 4), (7, 41, 5), (7, 43, NULL),

-- Alexandre (8) : varié
(8, 1, 3), (8, 17, 5), (8, 27, 4), (8, 34, NULL), (8, 38, NULL),

-- Emma (9) : escalade
(9, 2, 5), (9, 3, 5), (9, 4, 4), (9, 5, NULL), (9, 6, NULL),

-- Lucas (10) : cirque et poterie
(10, 17, 4), (10, 18, 3), (10, 35, 5), (10, 36, 4), (10, 37, NULL),

-- Isabelle (11) : raquette
(11, 9, 5), (11, 10, 4), (11, 13, NULL), (11, 14, NULL),

-- Marc (12) : yoga et randonnée
(12, 27, 4), (12, 28, 5), (12, 41, 5), (12, 43, NULL),

-- Sarah (13) : escalade et cirque
(13, 1, 5), (13, 2, 4), (13, 17, 5), (13, 19, NULL), (13, 20, NULL),

-- Olivier (14) : tricot
(14, 29, 4), (14, 30, 3), (14, 32, NULL),

-- Nathalie (15) : yoga et poterie
(15, 27, 5), (15, 35, 4), (15, 36, 5), (15, 38, NULL);

-- ================================================
-- DONNÉES DE TEST (pour vérifier les erreurs)
-- ================================================

-- ✅ Test 1 : Adhérent valide avec date limite (très âgé)
-- INSERT INTO Adherents (nom, prenom, adresse, codePostal, ville, dateNaissance) 
-- VALUES ('Testeur', 'Ancien', '1 rue Test', '67000', 'Strasbourg', '1930-01-01');

-- ❌ Test 2 : Code postal invalide (4 chiffres au lieu de 5)
-- INSERT INTO Adherents (nom, prenom, adresse, codePostal, ville, dateNaissance) 
-- VALUES ('Testeur', 'CodeInvalide', '1 rue Test', '6700', 'Strasbourg', '1990-01-01');

-- ❌ Test 3 : Activité avec prix < coût (violation CHECK)
-- INSERT INTO Activites (nomActivite, coutUnitaire, prixUnitaire) 
-- VALUES ('TestInvalide', 50.00, 30.00); -- Prix inférieur au coût

-- ✅ Test 4 : Note à 0 (invalide selon CHECK)
-- INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) 
-- VALUES (1, 1, 0); -- Note doit être > 0 et <= 5

-- ✅ Test 5 : Note à 6 (invalide selon CHECK)
-- INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) 
-- VALUES (1, 1, 6); -- Note doit être > 0 et <= 5

-- ✅ Test 6 : Adhérent qui participe à une séance inexistante (violation FK)
-- INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) 
-- VALUES (1, 999, 5); -- Séance 999 n'existe pas

-- ✅ Test 7 : Doublon de participation (violation PK)
-- INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) 
-- VALUES (1, 1, 3); -- (1,1) existe déjà
```

Notez que le fichier /database/big_seeds.sql, beaucoup plus founie est également disponible dans le dossier de projet. Il a été crée sur le site mockaroo.com, pour tester le rendu de l'UI avec beaucoup d'entrée ainsi que les statistiques.

Ce fichier ainsi que l'ensemble du dossier /database ne devront pas être gardés en production.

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