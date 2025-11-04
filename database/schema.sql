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