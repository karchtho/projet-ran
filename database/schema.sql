-- Nettoyage (si réinitialisation nécessaire)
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
    PRIMARY KEY (numAdherent)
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


-- ================================================
-- Partie optionnel, gestion des utilisateurs
-- ================================================

-- Table des rôles
CREATE TABLE Roles (
    idRole INT AUTO_INCREMENT PRIMARY KEY,
    nomRole VARCHAR(50) UNIQUE NOT NULL,
    description TEXT,
    niveauHierarchie INT NOT NULL,
    isActif BOOLEAN DEFAULT TRUE,
    dateCreation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table des permissions
CREATE TABLE Permissions (
    idPermission INT AUTO_INCREMENT PRIMARY KEY,
    nomPermission VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    module VARCHAR(50) NOT NULL,
    action VARCHAR(50) NOT NULL,
    dateCreation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table de liaison rôles-permissions
CREATE TABLE RolePermissions (
    idRole INT,
    idPermission INT,
    dateAttribution DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (idRole, idPermission),
    FOREIGN KEY (idRole) REFERENCES Roles(idRole) ON DELETE CASCADE,
    FOREIGN KEY (idPermission) REFERENCES Permissions(idPermission) ON DELETE CASCADE
);

-- Table des utilisateurs (après les tables existantes)
CREATE TABLE Users (
    idUser INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    passwordHash VARCHAR(255) NOT NULL,
    isActive BOOLEAN DEFAULT TRUE,
    dateCreation DATETIME DEFAULT CURRENT_TIMESTAMP,
    derniereConnexion DATETIME NULL,
    idRole INT NOT NULL,
    idAdherent INT NULL,
    FOREIGN KEY (idRole) REFERENCES Roles(idRole),
    FOREIGN KEY (idAdherent) REFERENCES Adherents(numAdherent) ON DELETE SET NULL,
    INDEX idx_users_email (email),
    INDEX idx_users_username (username)
);


USE loisirs_co;


-- ================================================
-- Insertion des adhérents
-- ================================================
INSERT INTO Adherents (nom, prenom, adresse, codePostal, ville, dateNaissance) VALUES
('DUBOIS', 'Marie', '12 rue des Fleurs', '67000', 'Strasbourg', '1990-05-15'),
('MARTIN', 'Pierre', '45 avenue de la Liberté', '67100', 'Strasbourg', '1985-08-22'),
('BERNARD', 'Sophie', '8 place Kléber', '67000', 'Strasbourg', '1992-03-10'),
('Petit', 'Luc', '23 rue du Vieux Marché', '67200', 'Strasbourg', '1988-11-30'),
('DURAND', 'Camille', '56 boulevard de Nancy', '67000', 'Strasbourg', '1995-07-18'),
('Leroy', 'Thomas', '34 rue de la République', '67100', 'Strasbourg', '1987-01-25'),
('Moreau', 'Julie', '18 avenue des Vosges', '67000', 'Strasbourg', '1993-09-12'),
('Simon', 'Alexandre', '67 rue du Faubourg', '67200', 'Strasbourg', '1991-04-08'),
('Laurent', 'Emma', '29 place de la Cathédrale', '67000', 'Strasbourg', '1989-12-20'),
('Lefebvre', 'Lucas', '42 rue des Étudiants', '67100', 'Strasbourg', '1994-06-14');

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
-- Insertion des séances
-- ================================================
INSERT INTO Seances (dateDebut, heureDebut, numActivite) VALUES
-- Séances de Yoga
('2025-01-15', '18:00:00', 1),
('2026-01-22', '18:00:00', 1),
('2025-01-29', '18:00:00', 1),

-- Séances de Natation
('2025-01-16', '19:00:00', 2),
('2026-01-23', '19:00:00', 2),
('2025-01-30', '19:00:00', 2),

-- Séances de Tennis
('2025-01-17', '14:00:00', 3),
('2026-01-24', '14:00:00', 3),

-- Séances de Danse moderne
('2025-01-18', '20:00:00', 4),
('2026-01-25', '20:00:00', 4),

-- Séances d'Escalade
('2025-01-19', '10:00:00', 5),
('2026-01-26', '10:00:00', 5),

-- Séances de Pilates
('2026-01-20', '17:30:00', 6),
('2025-01-27', '17:30:00', 6),

-- Séances de Badminton
('2026-01-21', '19:30:00', 7),
('2025-01-28', '19:30:00', 7),

-- Séances d'Aquagym
('2026-01-22', '18:30:00', 8),
('2025-01-29', '18:30:00', 8);

-- ================================================
-- Insertion des participations
-- ================================================
INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
-- Marie (1) participe à plusieurs activités
(1, 1, 5),
(1, 2, 4),
(1, 9, 5),

-- Pierre (2) aime le sport
(2, 4, 4),
(2, 5, 5),
(2, 7, 3),

-- Sophie (3) préfère les activités douces
(3, 1, 5),
(3, 13, 4),
(3, 17, NULL), -- Pas encore noté

-- Luc (4) est un sportif régulier
(4, 7, 4),
(4, 8, 4),
(4, 11, 5),

-- Camille (5) découvre les activités
(5, 9, 5),
(5, 10, 4),
(5, 15, NULL),

-- Thomas (6) fan de sports de raquette
(6, 7, 5),
(6, 15, 4),
(6, 16, 5),

-- Julie (7) adore l'eau
(7, 4, 5),
(7, 5, 5),
(7, 17, 4),

-- Alexandre (8) aime la variété
(8, 1, 3),
(8, 11, 5),
(8, 15, 4),

-- Emma (9) préfère l'escalade
(9, 11, 5),
(9, 12, 5),

-- Lucas (10) participe à tout
(10, 2, 4),
(10, 6, 3),
(10, 13, 5),
(10, 18, NULL);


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