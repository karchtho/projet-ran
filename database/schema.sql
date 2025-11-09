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


INSERT INTO Users (username, password, role) 
VALUES('admin', '$2y$10$S9yYF6.nXEeNuW5BtTWo7uB79NayGMkI4cRFOa2DOWo/ubKWg4xpK', 'admin');


INSERT INTO Users (username, password, role, numAdherent) VALUES
('salway.osten', '$2y$10$U3huFsTHr/gZKPgLnJwnheALk8pMZ/lTBTpgsq7QHkLm8ItDIgaoa', 'membre', 1),
('thomas.karcher', '$2y$10$3j7M8VTn.v25FCqhkDw4ie5WdnD2R/hDYX1OhOeuPbHf7ot.NiTiO', 'admin', 151);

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