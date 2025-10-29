-- ================================================
-- LOISIRS&CO - JEU DE DONNÉES DE TEST
-- ================================================
-- Auteur : T. KARCHER
-- Date : 19/10/2025
-- Description : Jeu de données complet pour tester toutes
--               les fonctionnalités et cas limites
-- ================================================

USE loisirs_co;

-- ================================================
-- IMPORTANT : Désactiver temporairement les contraintes
-- ================================================
SET FOREIGN_KEY_CHECKS = 0;

-- Nettoyage des données existantes (si réinsertion)
TRUNCATE TABLE Participe;
TRUNCATE TABLE Seances;
TRUNCATE TABLE Activites;
TRUNCATE TABLE Adherents;

SET FOREIGN_KEY_CHECKS = 1;

-- ================================================
-- ADHÉRENTS (15 profils variés)
-- ================================================

-- Cas nominal : adhérents actifs
INSERT INTO Adherents (nom, prenom, adresse, codePostal, ville, dateNaissance) VALUES
('Dupont', 'Jean', '12 rue de la Paix', '67000', 'Strasbourg', '1990-05-15'),
('Martin', 'Sophie', '25 avenue Foch', '67100', 'Strasbourg', '1985-08-22'),
('Bernard', 'Luc', '8 place Kléber', '67000', 'Strasbourg', '2000-12-10'),
('Petit', 'Marie', '45 rue du Jeu des Enfants', '67200', 'Strasbourg', '1995-03-18'),
('Durand', 'Paul', '33 quai des Bateliers', '67000', 'Strasbourg', '1988-11-05');

-- Cas limite : très jeune adhérent (enfant)
INSERT INTO Adherents (nom, prenom, adresse, codePostal, ville, dateNaissance) VALUES
('Lambert', 'Emma', '7 rue de la Krutenau', '67000', 'Strasbourg', '2015-06-20');

-- Cas limite : très âgé (senior)
INSERT INTO Adherents (nom, prenom, adresse, codePostal, ville, dateNaissance) VALUES
('Moreau', 'Robert', '18 rue de Zurich', '67000', 'Strasbourg', '1945-02-14');

-- Adhérents moyennement actifs
INSERT INTO Adherents (nom, prenom, adresse, codePostal, ville, dateNaissance) VALUES
('Simon', 'Claire', '22 rue du Fossé des Tanneurs', '67000', 'Strasbourg', '1992-09-30'),
('Laurent', 'Thomas', '5 place Broglie', '67000', 'Strasbourg', '1998-07-12'),
('Leroy', 'Amélie', '11 rue des Hallebardes', '67000', 'Strasbourg', '2005-04-25');

-- Adhérent inactif (sans participations) - pour tester cas limite
INSERT INTO Adherents (nom, prenom, adresse, codePostal, ville, dateNaissance) VALUES
('Roux', 'Julien', '3 rue du Vieux Marché', '67000', 'Strasbourg', '1993-01-08');

-- Adhérents avec noms composés / cas particuliers
INSERT INTO Adherents (nom, prenom, adresse, codePostal, ville, dateNaissance) VALUES
('Martinez-Garcia', 'Carlos', '28 rue de la Mésange', '67000', 'Strasbourg', '1987-10-17'),
('O''Sullivan', 'Patrick', '14 rue des Serruriers', '67000', 'Strasbourg', '1991-12-03'),
('Ben Hassine', 'Fatima', '9 rue du Faubourg de Pierre', '67100', 'Strasbourg', '1996-05-28');

-- Adhérent "super actif" (participera à beaucoup de séances)
INSERT INTO Adherents (nom, prenom, adresse, codePostal, ville, dateNaissance) VALUES
('Fontaine', 'Alexandre', '19 rue de la Division Leclerc', '67000', 'Strasbourg', '1994-08-09');


-- ================================================
-- ACTIVITÉS (8 activités variées)
-- ================================================

-- Activités populaires
INSERT INTO Activites (nomActivite, coutUnitaire, prixUnitaire) VALUES
('Escalade', 15.50, 25.00),
('Cirque', 12.00, 20.00),
('Rock acrobatique', 18.00, 30.00);

-- Activités moyennement populaires
INSERT INTO Activites (nomActivite, coutUnitaire, prixUnitaire) VALUES
('Raquette', 10.00, 18.00),
('Tricot', 5.00, 12.00);

-- Activité nouvelle (peu de séances)
INSERT INTO Activites (nomActivite, coutUnitaire, prixUnitaire) VALUES
('Yoga', 8.00, 15.00);

-- Activité sans séances (test cas limite)
INSERT INTO Activites (nomActivite, coutUnitaire, prixUnitaire) VALUES
('Poterie', 20.00, 35.00);

-- Activité avec marge faible (coût proche du prix)
INSERT INTO Activites (nomActivite, coutUnitaire, prixUnitaire) VALUES
('Randonnée', 14.00, 16.00);


-- ================================================
-- SÉANCES (26 séances variées)
-- ================================================

-- Escalade : activité très populaire (8 séances)
INSERT INTO Seances (dateDebut, heureDebut, numActivite) VALUES
-- Séances passées
('2025-09-15', '14:00:00', 1),
('2025-09-22', '14:00:00', 1),
('2025-09-29', '14:00:00', 1),
-- Séances récentes
('2025-10-06', '14:00:00', 1),
('2025-10-13', '14:00:00', 1),
-- Séances futures
('2025-10-27', '14:00:00', 1),
('2025-11-03', '14:00:00', 1),
('2025-11-10', '14:00:00', 1);

-- Cirque : activité populaire (5 séances)
INSERT INTO Seances (dateDebut, heureDebut, numActivite) VALUES
('2025-09-18', '16:30:00', 2),
('2025-09-25', '16:30:00', 2),
('2025-10-02', '16:30:00', 2),
('2025-10-16', '16:30:00', 2),
('2025-10-30', '16:30:00', 2);

-- Rock acrobatique (4 séances)
INSERT INTO Seances (dateDebut, heureDebut, numActivite) VALUES
('2025-09-20', '18:00:00', 3),
('2025-10-04', '18:00:00', 3),
('2025-10-18', '18:00:00', 3),
('2025-11-01', '18:00:00', 3);

-- Raquette (3 séances)
INSERT INTO Seances (dateDebut, heureDebut, numActivite) VALUES
('2025-10-10', '10:00:00', 4),
('2025-10-17', '10:00:00', 4),
('2025-10-24', '10:00:00', 4);

-- Tricot (3 séances)
INSERT INTO Seances (dateDebut, heureDebut, numActivite) VALUES
('2025-10-08', '15:00:00', 5),
('2025-10-15', '15:00:00', 5),
('2025-10-22', '15:00:00', 5);

-- Yoga : nouvelle activité (2 séances seulement)
INSERT INTO Seances (dateDebut, heureDebut, numActivite) VALUES
('2025-10-12', '09:00:00', 6),
('2025-10-19', '09:00:00', 6);

-- Randonnée (1 séance avec peu de participants)
INSERT INTO Seances (dateDebut, heureDebut, numActivite) VALUES
('2025-11-05', '08:00:00', 8);

-- NOTE : Poterie (activité 7) n'a AUCUNE séance (test cas limite)


-- ================================================
-- PARTICIPATIONS (45 participations avec notes 0-5)
-- ================================================

-- ====== ESCALADE (séances 1-8) ======

-- Séance 1 (passée) : très populaire, excellentes notes
INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
(1, 1, 5),  -- Excellent
(2, 1, 4),  -- Très bien
(3, 1, 5),  -- Excellent
(4, 1, 4),  -- Très bien
(5, 1, 5),  -- Excellent
(15, 1, 5); -- Super actif, très satisfait

-- Séance 2 (passée) : notes moyennes
INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
(1, 2, 3),  -- Moyen
(3, 2, 3),  -- Moyen
(8, 2, 4),  -- Bien
(15, 2, 4); -- Bien

-- Séance 3 (passée) : avec une mauvaise note
INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
(2, 3, 1),  -- Mauvaise expérience
(4, 3, 4),  -- Bien
(9, 3, 3),  -- Moyen
(15, 3, 4); -- Bien

-- Séance 4 (récente) : notes non saisies (séance vient de se terminer)
INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
(1, 4, NULL),  -- Pas encore noté
(5, 4, NULL),
(10, 4, NULL),
(15, 4, 5);    -- Déjà noté

-- Séance 5 (récente) : notes partielles
INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
(3, 5, 5),     -- Excellent
(4, 5, NULL),  -- Pas encore noté
(6, 5, 4),     -- Enfant qui participe, bien
(15, 5, 5);    -- Excellent

-- Séance 6 (future) : inscriptions sans notes
INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
(1, 6, NULL),
(2, 6, NULL),
(15, 6, NULL);

-- Séance 7 (future) : 1 seul inscrit
INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
(15, 7, NULL);

-- Séance 8 (future) : aucun inscrit (test cas limite - séance vide)


-- ====== CIRQUE (séances 9-13) ======

INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
-- Séance 9 (passée)
(2, 9, 5),   -- Excellent
(6, 9, 5),   -- L'enfant adore le cirque
(8, 9, 4),   -- Très bien
(15, 9, 5),  -- Excellent
-- Séance 10 (passée)
(6, 10, 5),  -- L'enfant adore toujours
(8, 10, 4),  -- Bien
(12, 10, 3), -- Moyen
(15, 10, 4), -- Bien
-- Séance 11 (future)
(2, 11, NULL),
(6, 11, NULL),
(15, 11, NULL);


-- ====== ROCK ACROBATIQUE (séances 14-17) ======

INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
-- Séance 14 (passée)
(3, 14, 5),  -- Excellent
(5, 14, 5),  -- Excellent
(9, 14, 4),  -- Bien
-- Séance 15 (future)
(3, 15, NULL),
(9, 15, NULL),
(15, 15, NULL);


-- ====== RAQUETTE (séances 18-20) ======

INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
-- Séance 18 (passée)
(4, 18, 3),  -- Moyen
(7, 18, 3),  -- Le senior participe, moyen
(10, 18, 4), -- Bien
-- Séance 19 (future)
(4, 19, NULL),
(7, 19, NULL);


-- ====== TRICOT (séances 21-23) ======

INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
-- Séance 21 (passée)
(2, 21, 5),   -- Excellent (activité calme appréciée)
(10, 21, 5),  -- Excellent
(14, 21, 4),  -- Bien
-- Séance 22 (future)
(2, 22, NULL),
(14, 22, NULL);


-- ====== YOGA (séances 24-25) ======

INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
-- Séance 24 (passée)
(8, 24, 5),   -- Excellent (activité zen)
(13, 24, 4),  -- Bien
-- Séance 25 (future)
(8, 25, NULL);


-- ====== RANDONNÉE (séance 26) ======
INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
(7, 26, NULL);  -- Séance future, senior inscrit


-- ====== CAS LIMITE : Note catastrophique (0) ======
-- Décommenter pour tester le cas extrême note = 0
-- INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
-- (5, 9, 0);  -- Expérience catastrophique au cirque


-- ================================================
-- REQUÊTES DE VÉRIFICATION
-- ================================================

-- Statistiques générales
SELECT '=== STATISTIQUES GÉNÉRALES ===' AS Info;
SELECT 'Adhérents' AS Table_Name, COUNT(*) AS Total FROM Adherents
UNION ALL
SELECT 'Activités', COUNT(*) FROM Activites
UNION ALL
SELECT 'Séances', COUNT(*) FROM Seances
UNION ALL
SELECT 'Participations', COUNT(*) FROM Participe;

-- Répartition des notes
SELECT '=== RÉPARTITION DES NOTES (sur 5) ===' AS Info;
SELECT 
    noteAppreciation AS Note,
    COUNT(*) AS Nombre,
    CONCAT(ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM Participe WHERE noteAppreciation IS NOT NULL), 1), '%') AS Pourcentage
FROM Participe
WHERE noteAppreciation IS NOT NULL
GROUP BY noteAppreciation
ORDER BY noteAppreciation DESC;

-- Moyenne par activité
SELECT '=== STATISTIQUES PAR ACTIVITÉ ===' AS Info;
SELECT * FROM v_stats_activites ORDER BY nb_participations DESC;

-- Cas limites
SELECT '=== CAS LIMITES À TESTER ===' AS Info;
SELECT 'Activités sans séances' AS Cas_Limite, COUNT(*) AS Total
FROM Activites a
LEFT JOIN Seances s ON a.numActivite = s.numActivite
WHERE s.numSeance IS NULL
UNION ALL
SELECT 'Séances sans participants', COUNT(*)
FROM Seances s
LEFT JOIN Participe p ON s.numSeance = p.numSeance
WHERE p.numAdherent IS NULL
UNION ALL
SELECT 'Adhérents sans participation', COUNT(*)
FROM Adherents ad
LEFT JOIN Participe p ON ad.numAdherent = p.numAdherent
WHERE p.numSeance IS NULL
UNION ALL
SELECT 'Participations non notées', COUNT(*)
FROM Participe
WHERE noteAppreciation IS NULL;

-- Top 5 adhérents les plus actifs
SELECT '=== TOP 5 ADHÉRENTS LES PLUS ACTIFS ===' AS Info;
SELECT 
    CONCAT(a.prenom, ' ', a.nom) AS Adherent,
    COUNT(p.numSeance) AS Nb_Participations,
    ROUND(AVG(p.noteAppreciation), 2) AS Note_Moyenne
FROM Adherents a
INNER JOIN Participe p ON a.numAdherent = p.numAdherent
GROUP BY a.numAdherent, a.prenom, a.nom
ORDER BY Nb_Participations DESC
LIMIT 5;