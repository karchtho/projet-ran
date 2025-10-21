-- ================================================
-- LOISIRS&CO - STRUCTURE DE LA BASE DE DONNÉES
-- ================================================
-- Auteur : T. KARCHER
-- Date : 19/10/2025
-- Description : Création de la structure de la base de données
--               pour l'application Loisirs&Co
-- ================================================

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
            noteAppreciation >= 0
            AND noteAppreciation <= 5
        )
    )
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ================================================
-- Index pour optimiser les performances
-- ================================================
CREATE INDEX idx_seances_date ON Seances (dateDebut);

CREATE INDEX idx_seances_activite ON Seances (numActivite);

CREATE INDEX idx_participe_adherent ON Participe (numAdherent);

CREATE INDEX idx_participe_seance ON Participe (numSeance);

-- ================================================
-- Vue : Statistiques par activité
-- ================================================
CREATE VIEW v_stats_activites AS
SELECT
    a.numActivite,
    a.nomActivite,
    a.coutUnitaire,
    a.prixUnitaire,
    (
        a.prixUnitaire - a.coutUnitaire
    ) AS margeBrute,
    COUNT(DISTINCT s.numSeance) AS nb_seances,
    COUNT(p.numAdherent) AS nb_participations,
    ROUND(AVG(p.noteAppreciation), 2) AS note_moyenne,
    SUM(a.prixUnitaire) AS revenu_total,
    SUM(a.coutUnitaire) AS cout_total,
    SUM(
        a.prixUnitaire - a.coutUnitaire
    ) AS benefice_total
FROM
    Activites a
    LEFT JOIN Seances s ON a.numActivite = s.numActivite
    LEFT JOIN Participe p ON s.numSeance = p.numSeance
GROUP BY
    a.numActivite,
    a.nomActivite,
    a.coutUnitaire,
    a.prixUnitaire;

-- ================================================
-- Vue : Historique complet des participations
-- ================================================
CREATE VIEW v_historique_participations AS
SELECT
    ad.numAdherent,
    CONCAT(ad.prenom, ' ', ad.nom) AS nom_complet,
    YEAR(CURDATE()) - YEAR(ad.dateNaissance) AS age,
    act.nomActivite,
    s.dateDebut,
    s.heureDebut,
    p.noteAppreciation,
    act.prixUnitaire
FROM
    Participe p
    INNER JOIN Adherents ad ON p.numAdherent = ad.numAdherent
    INNER JOIN Seances s ON p.numSeance = s.numSeance
    INNER JOIN Activites act ON s.numActivite = act.numActivite
ORDER BY s.dateDebut DESC, s.heureDebut DESC;