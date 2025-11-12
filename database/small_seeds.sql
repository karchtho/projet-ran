USE loisirs_co;

-- ================================================
-- Insertion des adhérents (15 au lieu de 10)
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
-- Insertion des séances (plus de séances, dates réalistes)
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

INSERT INTO Users (username, password, role) 
VALUES('admin', '$2y$10$S9yYF6.nXEeNuW5BtTWo7uB79NayGMkI4cRFOa2DOWo/ubKWg4xpK', 'admin');