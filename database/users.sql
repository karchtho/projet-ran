USE loisirs_co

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
