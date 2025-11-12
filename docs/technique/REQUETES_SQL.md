---
title: Documentation des Requêtes SQL
author: T. KARCHER
creator: Typora inc.
subject: Documentation
header:
footer: Documentation des Requêtes SQL - T. KARCHER - Page "${pageNo}" / "${totalPages}"

---

# Documentation des Requêtes SQL - Projet Loisirs-Co

---

**Date de création :** 08/11/2025 - T. KARCHER
**Date de modification :** 12/11/2025 - T. KARCHER
**Matière :** Documentation

---

## Sommaire

> [TOC]

<div style="page-break-after:always"></div>

## Table des matières

1. [Introduction](#introduction)
2. [Modèle Activites](#modèle-activites)
3. [Modèle Adherents](#modèle-adherents)
4. [Modèle Seances](#modèle-seances)
5. [Modèle Participants](#modèle-participants)
6. [Notes et Bonnes Pratiques](#notes-et-bonnes-pratiques)

---

## Introduction

Ce document détaille toutes les requêtes SQL utilisées dans l'application Loisirs-Co. Les requêtes sont organisées par modèle (Activites, Adherents, Seances, Participants) et par opération (CRUD + cas spécialisés).

### Structure du Projet

- **Base de données:** `loisirs_co`
- **Encoding:** UTF-8mb4
- **Patrons utilisés:** Prepared Statements (PDO), paramètres nommés

### Tables principales

```
Adherents (1) ──────── (N) Participe ──────── (N) Seances (N) ────── (1) Activites
```

---

## Modèle Activites

**Fichier:** [app/models/Activites.php](../../app/models/Activites.php)

**Table:** `Activites`

**Champs:**
- `numActivite` (INT, PK, AUTO_INCREMENT)
- `nomActivite` (VARCHAR)
- `coutUnitaire` (DECIMAL)
- `prixUnitaire` (DECIMAL)
- `photo` (VARCHAR)
- `icone` (VARCHAR)

---

### 1. getAll() - Récupérer toutes les activités

**Cas d'usage:** Affichage de la liste complète des activités

```sql
SELECT
    numActivite,
    nomActivite,
    coutUnitaire,
    prixUnitaire,
    photo,
    icone
FROM Activites
```

**Résultat:** Tous les enregistrements de la table `Activites`

**Exemple de résultat:**
```
[
  {numActivite: 1, nomActivite: "escalade", coutUnitaire: 50.00, prixUnitaire: 75.00, photo: "...", icone: "..."},
  {numActivite: 2, nomActivite: "yoga", coutUnitaire: 30.00, prixUnitaire: 45.00, photo: "...", icone: "..."}
]
```

---

### 2. getById($id) - Récupérer une activité par ID

**Cas d'usage:** Affichage des détails d'une activité unique

```sql
SELECT * FROM Activites WHERE numActivite = :id
```

**Paramètres:**
- `:id` (INT) - Numéro de l'activité à récupérer

**Résultat:** Un enregistrement ou NULL si inexistant

---

### 3. getActiviteWithNextSeance($id) - Récupérer activité + prochaine séance

**Cas d'usage:** Page de détails d'une activité avec affichage de la prochaine séance

```sql
SELECT a.*,
       MIN(s.dateDebut) as prochaine_seance_date,
       (SELECT heureDebut FROM Seances
        WHERE numActivite = a.numActivite
        AND dateDebut >= CURDATE()
        ORDER BY dateDebut ASC LIMIT 1) as prochaine_seance_heure
FROM Activites a
LEFT JOIN Seances s ON a.numActivite = s.numActivite
    AND s.dateDebut >= CURDATE()
WHERE a.numActivite = :id
GROUP BY a.numActivite
```

**Paramètres:**
- `:id` (INT) - Numéro de l'activité

**Logique détaillée:**
1. **JOIN avec Seances:** Récupère toutes les séances futures (>= aujourd'hui)
2. **Sous-requête:** Extrait l'heure de la prochaine séance séparément
3. **MIN(dateDebut):** Calcule la date la plus proche des futures séances
4. **GROUP BY:** Agrégation par activité

**Résultat:** Enregistrement activité avec:
- Tous les champs de `Activites`
- `prochaine_seance_date` (DATE) - Date de la prochaine séance
- `prochaine_seance_heure` (TIME) - Heure de la prochaine séance

**Exemple de résultat:**
```
{
  numActivite: 1,
  nomActivite: "escalade",
  coutUnitaire: 50.00,
  prixUnitaire: 75.00,
  prochaine_seance_date: "2025-11-15",
  prochaine_seance_heure: "14:30:00"
}
```

---

### 4. create($data) - Créer une nouvelle activité

**Cas d'usage:** Ajout d'une nouvelle activité au système

```sql
INSERT INTO Activites (nomActivite, coutUnitaire, prixUnitaire, photo, icone)
VALUES (:nomActivite, :coutUnitaire, :prixUnitaire, :photo, :icone)
```

**Paramètres:**
- `:nomActivite` (STRING) - Nom de l'activité (formaté: minuscules, tirets)
- `:coutUnitaire` (DECIMAL) - Coût unitaire
- `:prixUnitaire` (DECIMAL) - Prix unitaire
- `:photo` (STRING) - Chemin de la photo
- `:icone` (STRING) - Chemin de l'icône

**Retour:** ID de l'activité nouvellement créée (AUTO_INCREMENT)

**Formatage des données:**
- `nomActivite` → `strtolower(str_replace(' ', '-', trim()))`
- Exemple: "Escalade Sportive" → "escalade-sportive"

---

### 5. update($id, $data) - Modifier une activité

**Cas d'usage:** Modification des informations d'une activité existante

```sql
UPDATE Activites SET
    nomActivite = :nomActivite,
    coutUnitaire = :coutUnitaire,
    prixUnitaire = :prixUnitaire,
    photo = :photo,
    icone = :icone
WHERE numActivite = :id
```

**Paramètres:**
- `:id` (INT) - Numéro de l'activité à modifier
- `:nomActivite` (STRING) - Nouveau nom
- `:coutUnitaire` (DECIMAL) - Nouveau coût
- `:prixUnitaire` (DECIMAL) - Nouveau prix
- `:photo` (STRING) - Nouveau chemin photo
- `:icone` (STRING) - Nouveau chemin icône

**Retour:** `true` si au moins une ligne a été modifiée, `false` sinon

---

### 6. delete($id) - Supprimer une activité

**Cas d'usage:** Suppression d'une activité (avec cascade)

```sql
DELETE FROM Activites WHERE numActivite = :id
```

**Paramètres:**
- `:id` (INT) - Numéro de l'activité à supprimer

**Comportement:**
- Les séances liées sont **supprimées en cascade** (ON DELETE CASCADE)
- Les participations liées sont **supprimées en cascade** (via Seances)

**Retour:** `true` si au moins une ligne a été supprimée, `false` sinon

---

### 7. getRecentActiveByAdherents() - Stats: Adhérents par activité (30 jours)

**Cas d'usage:** Tableau de bord - Graphique des activités les plus populaires

```sql
SELECT a.nomActivite,
       COUNT(p.numAdherent) as nbAdherents
FROM Activites a
INNER JOIN Seances s
    ON a.numActivite = s.numActivite
LEFT JOIN Participe p
    ON s.numSeance = p.numSeance
WHERE s.dateDebut >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
    AND s.dateDebut <= CURRENT_DATE()
GROUP BY a.nomActivite
ORDER BY a.nomActivite
LIMIT 5
```

**Logique détaillée:**
1. **INNER JOIN Seances:** Ne garde que les activités qui ont des séances
2. **Filtre dates:** Limité aux 30 derniers jours
3. **LEFT JOIN Participe:** Inclut les séances sans participants (0)
4. **COUNT(numAdherent):** Nombre total de participations
5. **LIMIT 5:** Retour limité aux 5 premiers résultats

**Résultat:** Tableau avec:
- `nomActivite` (STRING) - Nom de l'activité
- `nbAdherents` (INT) - Nombre de participants sur 30 jours

**Exemple de résultat:**
```
[
  {nomActivite: "escalade", nbAdherents: 12},
  {nomActivite: "yoga", nbAdherents: 8}
]
```

---

## Modèle Adherents

**Fichier:** [app/models/Adherents.php](../../app/models/Adherents.php)

**Table:** `Adherents`

**Champs:**
- `numAdherent` (INT, PK, AUTO_INCREMENT)
- `nom` (VARCHAR)
- `prenom` (VARCHAR)
- `adresse` (VARCHAR)
- `codePostal` (VARCHAR)
- `ville` (VARCHAR)
- `dateNaissance` (DATE)

---

### 1. getAll() - Récupérer tous les adhérents

**Cas d'usage:** Liste complète des adhérents avec calcul d'âge

```sql
SELECT
    *,
    TIMESTAMPDIFF(YEAR, dateNaissance, CURDATE()) AS age
FROM Adherents
ORDER BY nom ASC
```

**Logique:**
- `TIMESTAMPDIFF(YEAR, ...)` - Calcule l'âge en années
- Tri par nom (A → Z)

**Résultat:** Tous les adhérents avec champ `age` calculé

**Exemple de résultat:**
```
[
  {numAdherent: 1, nom: "DUPONT", prenom: "Jean", ..., dateNaissance: "1990-05-15", age: 34},
  {numAdherent: 2, nom: "MARTIN", prenom: "Marie", ..., dateNaissance: "2005-03-20", age: 20}
]
```

---

### 2. getAllWithUpcomingSeanceCount() - Adhérents + nombre de séances futures

**Cas d'usage:** Liste complète avec statistiques de participations futures

```sql
SELECT
    a.*,
    TIMESTAMPDIFF(YEAR, a.dateNaissance, CURDATE()) AS age,
    COUNT(DISTINCT CASE WHEN s.dateDebut >= CURDATE() THEN p.numSeance ELSE NULL END) as seances
FROM Adherents a
LEFT JOIN Participe p ON a.numAdherent = p.numAdherent
LEFT JOIN Seances s ON p.numSeance = s.numSeance
GROUP BY a.numAdherent
ORDER BY a.nom ASC
```

**Logique détaillée:**
1. **LEFT JOIN Participe & Seances:** Récupère les séances de chaque adhérent
2. **CASE WHEN s.dateDebut >= CURDATE():** Filtre uniquement les futures séances
3. **COUNT(DISTINCT ...):** Compte les séances futures uniques
4. **GROUP BY numAdherent:** Agrégation par adhérent

**Résultat:** Adhérents avec:
- Tous les champs
- `age` (INT) - Âge calculé
- `seances` (INT) - Nombre de séances futures

**Exemple de résultat:**
```
[
  {numAdherent: 1, nom: "DUPONT", age: 34, seances: 3},
  {numAdherent: 2, nom: "MARTIN", age: 20, seances: 0}
]
```

---

### 3. getById($id) - Récupérer un adhérent par ID

**Cas d'usage:** Affichage du profil d'un adhérent

```sql
SELECT * FROM Adherents WHERE numAdherent = :id
```

**Paramètres:**
- `:id` (INT) - Numéro de l'adhérent

**Résultat:** Un enregistrement ou NULL

---

### 4. create($data) - Créer un nouvel adhérent

**Cas d'usage:** Inscription d'un nouveau membre

```sql
INSERT INTO Adherents (nom, prenom, adresse, codePostal, ville, dateNaissance)
VALUES (:nom, :prenom, :adresse, :codePostal, :ville, :dateNaissance)
```

**Paramètres:**
- `:nom` (STRING) - Nom (formaté: MAJUSCULES)
- `:prenom` (STRING) - Prénom (formaté: Majuscule + minuscules)
- `:adresse` (STRING) - Adresse (formaté: Majuscule + minuscules)
- `:codePostal` (STRING) - Code postal
- `:ville` (STRING) - Ville (formaté: Majuscule + minuscules)
- `:dateNaissance` (DATE) - Date de naissance (YYYY-MM-DD)

**Formatage des données:**
- `nom` → `strtoupper(trim())`
- `prenom`, `adresse`, `ville` → `ucfirst(strtolower(trim()))`

**Retour:** ID de l'adhérent nouvellement créé

---

### 5. update($id, $data) - Modifier un adhérent

**Cas d'usage:** Modification du profil d'un adhérent

```sql
UPDATE Adherents SET
    nom = :nom,
    prenom = :prenom,
    adresse = :adresse,
    codePostal = :codePostal,
    ville = :ville,
    dateNaissance = :dateNaissance
WHERE numAdherent = :id
```

**Paramètres:**
- `:id` (INT) - Numéro de l'adhérent
- `:nom`, `:prenom`, `:adresse`, `:codePostal`, `:ville`, `:dateNaissance` - Nouvelles valeurs

**Retour:** `true` si au moins une ligne modifiée, `false` sinon

---

### 6. delete($id) - Supprimer un adhérent

**Cas d'usage:** Suppression d'un adhérent du système

```sql
DELETE FROM Adherents WHERE numAdherent = :id
```

**Paramètres:**
- `:id` (INT) - Numéro de l'adhérent

**Comportement:**
- Les participations liées sont **supprimées en cascade** (ON DELETE CASCADE)

**Retour:** `true` si suppression réussie, `false` sinon

---

### 7. getParticipationByAgeRange() - Stats: Distribution par tranche d'âge

**Cas d'usage:** Tableau de bord - Graphique d'âge des participants

```sql
SELECT
    tranches.ageGroup,
    COALESCE(COUNT(a.numAdherent), 0) AS nbAdherents
FROM (
    SELECT '13-17' AS ageGroup, 1 AS ordre
    UNION SELECT '18-25', 2
    UNION SELECT '26-40', 3
    UNION SELECT '41-60', 4
    UNION SELECT '60+', 5
) AS tranches
LEFT JOIN Adherents a ON
    CASE
        WHEN TIMESTAMPDIFF(YEAR, a.dateNaissance, CURDATE()) BETWEEN 13 AND 17 THEN '13-17'
        WHEN TIMESTAMPDIFF(YEAR, a.dateNaissance, CURDATE()) BETWEEN 18 AND 25 THEN '18-25'
        WHEN TIMESTAMPDIFF(YEAR, a.dateNaissance, CURDATE()) BETWEEN 26 AND 40 THEN '26-40'
        WHEN TIMESTAMPDIFF(YEAR, a.dateNaissance, CURDATE()) BETWEEN 41 AND 60 THEN '41-60'
        WHEN TIMESTAMPDIFF(YEAR, a.dateNaissance, CURDATE()) > 60 THEN '60+'
    END = tranches.ageGroup
GROUP BY tranches.ageGroup, tranches.ordre
ORDER BY tranches.ordre
```

**Logique détaillée:**
1. **Sous-requête tranches:** Crée 5 tranches d'âge prédéfinies avec ordre
2. **CASE WHEN:** Classe chaque adhérent dans sa tranche d'âge
3. **LEFT JOIN:** Associe adhérents aux tranches (inclut tranches vides)
4. **COALESCE:** Retourne 0 si aucun adhérent dans la tranche
5. **ORDER BY ordre:** Tri numérique pour respecter l'ordre des tranches

**Résultat:** Tableau avec:
- `ageGroup` (STRING) - Tranche d'âge ('13-17', '18-25', etc.)
- `nbAdherents` (INT) - Nombre d'adhérents dans cette tranche

**Exemple de résultat:**
```
[
  {ageGroup: "13-17", nbAdherents: 5},
  {ageGroup: "18-25", nbAdherents: 12},
  {ageGroup: "26-40", nbAdherents: 18},
  {ageGroup: "41-60", nbAdherents: 8},
  {ageGroup: "60+", nbAdherents: 3}
]
```

---

## Modèle Seances

**Fichier:** [app/models/Seances.php](../../app/models/Seances.php)

**Table:** `Seances`

**Champs:**
- `numSeance` (INT, PK, AUTO_INCREMENT)
- `dateDebut` (DATE)
- `heureDebut` (TIME)
- `numActivite` (INT, FK → Activites)

---

### 1. getAll() - Récupérer toutes les séances

**Cas d'usage:** Liste complète des séances

```sql
SELECT * FROM Seances ORDER BY dateDebut DESC
```

**Résultat:** Toutes les séances, triées par date décroissante (plus récentes d'abord)

---

### 2. getById($id) - Récupérer une séance par ID

**Cas d'usage:** Détails d'une séance

```sql
SELECT * FROM Seances WHERE numSeance = :id
```

**Paramètres:**
- `:id` (INT) - Numéro de la séance

**Résultat:** Un enregistrement ou NULL

---

### 3. getUpcomingByActivite($activiteId) - Séances futures d'une activité

**Cas d'usage:** Affichage de l'agenda d'une activité

```sql
SELECT
    s.*,
    COUNT(p.numAdherent) as nbParticipants
FROM Seances s
    LEFT JOIN Participe p
        ON s.numSeance = p.numSeance
WHERE s.numActivite = :activiteId
AND s.dateDebut >= CURDATE()
GROUP BY s.numSeance
ORDER BY s.dateDebut ASC
```

**Paramètres:**
- `:activiteId` (INT) - Numéro de l'activité

**Logique:**
1. **Filtre dateDebut:** Séances futures uniquement (>= aujourd'hui)
2. **LEFT JOIN Participe:** Inclut les séances sans participants
3. **COUNT:** Nombre de participants à chaque séance
4. **GROUP BY numSeance:** Agrégation par séance
5. **ORDER BY dateDebut:** Tri chronologique croissant

**Résultat:** Séances futures avec:
- Tous les champs de `Seances`
- `nbParticipants` (INT) - Nombre de participants inscrits

**Exemple de résultat:**
```
[
  {numSeance: 5, dateDebut: "2025-11-15", heureDebut: "14:30", numActivite: 1, nbParticipants: 8},
  {numSeance: 6, dateDebut: "2025-11-22", heureDebut: "14:30", numActivite: 1, nbParticipants: 6}
]
```

---

### 4. getPastWithStatsByActivite($activiteId) - Séances passées avec statistiques

**Cas d'usage:** Historique d'une activité avec avis

```sql
SELECT
    s.*,
    COUNT(p.numAdherent) as nbParticipants,
    ROUND(AVG(CASE WHEN p.noteAppreciation IS NOT NULL
        THEN p.noteAppreciation ELSE NULL END), 1) as moyenne_notes
FROM Seances s
    LEFT JOIN Participe p
        ON s.numSeance = p.numSeance
WHERE s.numActivite = :activiteId
AND s.dateDebut < CURDATE()
GROUP BY s.numSeance
ORDER BY s.dateDebut DESC
```

**Paramètres:**
- `:activiteId` (INT) - Numéro de l'activité

**Logique:**
1. **Filtre dateDebut:** Séances passées uniquement (< aujourd'hui)
2. **COUNT(numAdherent):** Nombre de participants
3. **AVG(CASE WHEN ...):** Moyenne des notes d'appréciation (exclut les NULL)
4. **ROUND(..., 1):** Arrondi à 1 décimale
5. **ORDER BY DESC:** Trier chronologiquement décroissant (plus récentes d'abord)

**Résultat:** Séances passées avec:
- Tous les champs de `Seances`
- `nbParticipants` (INT) - Nombre de participants
- `moyenne_notes` (DECIMAL) - Note moyenne (1-5) ou NULL

**Exemple de résultat:**
```
[
  {numSeance: 2, dateDebut: "2025-11-01", ..., nbParticipants: 10, moyenne_notes: 4.2},
  {numSeance: 1, dateDebut: "2025-10-25", ..., nbParticipants: 8, moyenne_notes: 3.8}
]
```

---

### 5. create($data) - Créer une nouvelle séance

**Cas d'usage:** Planification d'une nouvelle séance

```sql
INSERT INTO Seances (numActivite, dateDebut, heureDebut)
VALUES (:numActivite, :dateDebut, :heureDebut)
```

**Paramètres:**
- `:numActivite` (INT) - Numéro de l'activité
- `:dateDebut` (DATE) - Date de la séance (YYYY-MM-DD)
- `:heureDebut` (TIME) - Heure de début (HH:MM:SS)

**Retour:** ID de la nouvelle séance

**Exceptions:** Lève une exception si l'insertion échoue

---

### 6. update($id, $data) - Modifier une séance

**Cas d'usage:** Modification du planning (non utilisé actuellement)

```sql
UPDATE Seances SET
    numActivite = :numActivite,
    dateDebut = :dateDebut,
    heureDebut = :heureDebut
WHERE numSeance = :id
```

**Paramètres:**
- `:id` (INT) - Numéro de la séance
- `:numActivite` (INT) - Nouveau numéro d'activité
- `:dateDebut` (DATE) - Nouvelle date
- `:heureDebut` (TIME) - Nouvelle heure

**Retour:** `true` si modification réussie, `false` sinon

---

### 7. delete($id) - Supprimer une séance

**Cas d'usage:** Annulation d'une séance

```sql
DELETE FROM Seances WHERE numSeance = :id
```

**Paramètres:**
- `:id` (INT) - Numéro de la séance

**Comportement:**
- Les participations liées sont **supprimées en cascade**

**Retour:** `true` si suppression réussie, `false` sinon

---

### 8. getActivitiesByDayOfWeek() - Stats: Activités par jour de la semaine

**Cas d'usage:** Tableau de bord - Graphique de répartition hebdomadaire

```sql
SELECT DATE_FORMAT(dateDebut, '%W') as dayOfWeek,
       COUNT(dateDebut) as nbActiviteByDay
FROM Seances
GROUP by dayOfWeek
ORDER BY DAYOFWEEK(dateDebut)
```

**Logique:**
1. **DATE_FORMAT('%W'):** Extrait le jour de la semaine en texte (Monday, Tuesday, etc.)
2. **COUNT(dateDebut):** Nombre de séances par jour
3. **GROUP BY:** Agrégation par jour
4. **ORDER BY DAYOFWEEK():** Tri par numéro de jour (1=lundi, 7=dimanche)

**Résultat:** Tableau avec:
- `dayOfWeek` (STRING) - Jour de la semaine en anglais
- `nbActiviteByDay` (INT) - Nombre de séances ce jour-là

**Exemple de résultat:**
```
[
  {dayOfWeek: "Monday", nbActiviteByDay: 5},
  {dayOfWeek: "Tuesday", nbActiviteByDay: 3},
  {dayOfWeek: "Wednesday", nbActiviteByDay: 4}
]
```

**Note:** Les jours sans séances n'apparaissent pas dans le résultat.

---

### 9. getUpcomingSeances($limit = 5) - Prochaines séances pour le dashboard

**Cas d'usage:** Widget de tableau de bord montrant les 5 prochaines activités

```sql
SELECT nomActivite, icone, dateDebut, heureDebut
FROM Activites a
    INNER JOIN Seances s
        ON a.numActivite = s.numActivite
WHERE s.dateDebut >= CURDATE()
ORDER BY s.dateDebut ASC, s.heureDebut ASC
LIMIT 5
```

**Paramètres:**
- `$limit` (INT, défaut: 5) - Nombre de séances à retourner

**Logique:**
1. **INNER JOIN:** Combine activités et séances
2. **Filtre dateDebut:** Seules les séances futures
3. **ORDER BY dateDebut, heureDebut:** Tri chronologique
4. **LIMIT:** Retour limité au nombre spécifié (5 par défaut)

**Résultat:** Tableau simplifié avec:
- `nomActivite` (STRING) - Nom de l'activité
- `icone` (STRING) - Icône associée
- `dateDebut` (DATE) - Date
- `heureDebut` (TIME) - Heure

**Exemple de résultat:**
```
[
  {nomActivite: "escalade", icone: "icon-climbing.png", dateDebut: "2025-11-15", heureDebut: "14:30"},
  {nomActivite: "yoga", icone: "icon-yoga.png", dateDebut: "2025-11-16", heureDebut: "10:00"}
]
```

---

## Modèle Participants

**Fichier:** [app/models/Participants.php](../../app/models/Participants.php)

**Table:** `Participe` (table de jonction/pivot)

**Champs:**
- `numAdherent` (INT, FK → Adherents, PK composée)
- `numSeance` (INT, FK → Seances, PK composée)
- `noteAppreciation` (INT, 1-5 ou NULL)

---

### 1. getAll() - Récupérer toutes les participations

**Cas d'usage:** Liste complète de toutes les participations

```sql
SELECT * FROM Participe
```

**Résultat:** Tous les enregistrements de participations

---

### 2. getAdherentsBySeance($seanceId) - Adhérents d'une séance

**Cas d'usage:** Affichage de la liste des participants à une séance

```sql
SELECT Adherents.numAdherent, noteAppreciation, nom, prenom
FROM Participe
    INNER JOIN Adherents
        ON Adherents.numAdherent = Participe.numAdherent
WHERE numSeance = :id
```

**Paramètres:**
- `:id` (INT) - Numéro de la séance

**Logique:**
1. **INNER JOIN:** Récupère les infos complètes des adhérents
2. **WHERE numSeance:** Filtre pour une seule séance

**Résultat:** Tableau avec:
- `numAdherent` (INT) - ID de l'adhérent
- `nom`, `prenom` (STRING) - Identité complète
- `noteAppreciation` (INT ou NULL) - Note donnée (1-5) ou NULL

**Exemple de résultat:**
```
[
  {numAdherent: 1, nom: "DUPONT", prenom: "Jean", noteAppreciation: 5},
  {numAdherent: 3, nom: "MARTIN", prenom: "Marie", noteAppreciation: 4},
  {numAdherent: 5, nom: "LYON", prenom: "Pierre", noteAppreciation: null}
]
```

---

### 3. getSeancesByAdherent($adherentId) - Séances d'un adhérent

**Cas d'usage:** Historique de participations d'un adhérent

```sql
SELECT Participe.numSeance, noteAppreciation, dateDebut, heureDebut, nomActivite
FROM Participe
    INNER JOIN Seances
        ON Participe.numSeance = Seances.numSeance
            INNER JOIN Activites
                ON Seances.numActivite = Activites.numActivite
WHERE numAdherent = :id
ORDER BY dateDebut DESC
```

**Paramètres:**
- `:id` (INT) - Numéro de l'adhérent

**Logique:**
1. **Double INNER JOIN:** Récupère infos séances et activités
2. **WHERE numAdherent:** Filtre pour un adhérent
3. **ORDER BY DESC:** Chronologie inverse (plus récentes d'abord)

**Résultat:** Tableau avec:
- `numSeance` (INT) - ID de la séance
- `noteAppreciation` (INT ou NULL) - Note donnée
- `dateDebut`, `heureDebut` - Date et heure
- `nomActivite` - Nom de l'activité

**Exemple de résultat:**
```
[
  {numSeance: 5, noteAppreciation: 5, dateDebut: "2025-11-01", heureDebut: "14:30", nomActivite: "escalade"},
  {numSeance: 3, noteAppreciation: 4, dateDebut: "2025-10-25", heureDebut: "10:00", nomActivite: "yoga"}
]
```

---

### 4. getById($adherentId) - Vérifier existence participant

**Cas d'usage:** Vérification simple si un adhérent a des participations

```sql
SELECT * FROM Participe
WHERE numAdherent = :adherentId LIMIT 1
```

**Paramètres:**
- `:adherentId` (INT) - Numéro de l'adhérent

**Résultat:** Un enregistrement si l'adhérent participe, NULL sinon

**Note:** Retourne seulement le premier enregistrement (LIMIT 1)

---

### 5. getParticipation($adherentId, $seanceId) - Récupérer une participation spécifique

**Cas d'usage:** Vérifier si un adhérent participe à une séance donnée

```sql
SELECT * FROM Participe
WHERE numAdherent = :adherentId AND numSeance = :seanceId
```

**Paramètres:**
- `:adherentId` (INT) - Numéro de l'adhérent
- `:seanceId` (INT) - Numéro de la séance

**Résultat:** Un enregistrement ou NULL

**Utilité:** Vérifier l'existence avant insertion/mise à jour

---

### 6. create($data) - Ajouter un adhérent à une séance

**Cas d'usage:** Inscription d'un adhérent à une séance

```sql
INSERT INTO Participe (numAdherent, numSeance, noteAppreciation)
VALUES (:numAdherent, :numSeance, :noteAppreciation)
```

**Paramètres:**
- `:numAdherent` (INT) - Numéro de l'adhérent
- `:numSeance` (INT) - Numéro de la séance
- `:noteAppreciation` (INT ou NULL) - Note initiale (généralement NULL)

**Retour:** `true` toujours (car pas de lastInsertId avec clé composée)

**Contraintes:**
- Clé composée (numAdherent, numSeance) - empêche les doublons
- Les deux FK doivent exister dans leurs tables respectives

---

### 7. update($adherentId, $data) - Mettre à jour une participation

**Cas d'usage:** Enregistrement de la note d'appréciation après une séance

```sql
UPDATE Participe SET
    noteAppreciation = :noteAppreciation
WHERE numAdherent = :adherentId AND numSeance = :numSeance
```

**Paramètres:**
- `:adherentId` (INT) - Numéro de l'adhérent
- `:numSeance` (INT) - Numéro de la séance
- `:noteAppreciation` (INT ou NULL) - Note (1-5) ou NULL

**Retour:** `true` si mise à jour réussie, `false` sinon

**Utilité:** Permet de modifier uniquement la note sans toucher aux IDs

---

### 8. delete($adherentId, $seanceId) - Retirer un adhérent d'une séance

**Cas d'usage:** Désinscription d'une séance

```sql
DELETE FROM Participe
WHERE numAdherent = :adherentId AND numSeance = :seanceId
```

**Paramètres:**
- `:adherentId` (INT) - Numéro de l'adhérent
- `:seanceId` (INT) - Numéro de la séance

**Retour:** `true` si suppression réussie, `false` sinon

---

### 9. getRecentRatings() - Stats: Distribution des notes (30 derniers jours)

**Cas d'usage:** Tableau de bord - Graphique de satisfaction

```sql
SELECT valeur_note as noteAppreciation,
       COALESCE(COUNT(p.noteAppreciation), 0) as nombre
FROM (
    SELECT 1 as valeur_note UNION ALL
    SELECT 2 UNION ALL
    SELECT 3 UNION ALL
    SELECT 4 UNION ALL
    SELECT 5
) as toutes_les_notes
LEFT JOIN Participe p
    ON p.noteAppreciation = toutes_les_notes.valeur_note
LEFT JOIN Seances s
    ON p.numSeance = s.numSeance
    AND s.dateDebut >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
    AND s.dateDebut <= CURRENT_DATE()
GROUP BY valeur_note
ORDER BY valeur_note DESC
```

**Logique détaillée:**
1. **Sous-requête toutes_les_notes:** Crée les 5 valeurs possibles (1-5)
2. **LEFT JOIN Participe:** Associe notes aux valeurs
3. **LEFT JOIN Seances + filtre:** Filtre sur 30 derniers jours
4. **COALESCE:** Retourne 0 si pas de votes pour une note
5. **GROUP BY valeur_note:** Agrégation par valeur
6. **ORDER BY DESC:** Tri décroissant (5 d'abord)

**Résultat:** Tableau avec:
- `noteAppreciation` (INT) - Valeur de note (1-5)
- `nombre` (INT) - Nombre de votes pour cette note

**Exemple de résultat:**
```
[
  {noteAppreciation: 5, nombre: 15},
  {noteAppreciation: 4, nombre: 22},
  {noteAppreciation: 3, nombre: 8},
  {noteAppreciation: 2, nombre: 3},
  {noteAppreciation: 1, nombre: 1}
]
```

**Cas particulier:** Les notes sans votes apparaissent avec `nombre: 0` grâce au LEFT JOIN

---

## Notes et Bonnes Pratiques

### Sécurité

✅ **Ce qui est bien:**
- Utilisation de **Prepared Statements** avec paramètres nommés (`:parametre`)
- Protection contre les **injections SQL**
- Bind Parameters avec `bindParam()` ou `bindValue()`

**Exemple sûr:**
```php
$stmt = $this->db->prepare("SELECT * FROM Adherents WHERE numAdherent = :id");
$stmt->bindParam(':id', $id);
```

⚠️ **Ce qui à améliorer:**
- Une requête utilise directement `$limit` en ligne 181 (Seances.php) sans validation
  ```php
  LIMIT $limit  // ⚠️ À corriger avec des prepared statements
  ```

### Performance

**Index recommandés** (non exhaustif):
```sql
-- Clés étrangères (améliore JOINs)
CREATE INDEX idx_seances_activite ON Seances(numActivite);
CREATE INDEX idx_participe_seance ON Participe(numSeance);
CREATE INDEX idx_participe_adherent ON Participe(numAdherent);

-- Filtres fréquents
CREATE INDEX idx_seances_date ON Seances(dateDebut);
CREATE INDEX idx_adherents_nom ON Adherents(nom);
```

### Calculs d'âge

**Formule utilisée:**
```sql
TIMESTAMPDIFF(YEAR, dateNaissance, CURDATE())
```

**Avantages:**
- Calcul exact même pour les anniversaires en cours d'année
- Performant en base de données
- Facilement testable

### Formatage des données

Chaque modèle a une méthode `formatData()` qui applique des transformations:

| Modèle | Formatage |
|--------|-----------|
| **Activites** | nom: minuscules + tirets |
| **Adherents** | nom: MAJUSCULES, prenom/adresse/ville: Capitalisées |
| **Seances** | Aucun (dates/heures validées côté contrôleur) |
| **Participants** | Aucun (simple validation NULL-coalescing) |

### Dates et heures

**Format utilisé:** ISO 8601
- **DATE:** YYYY-MM-DD
- **TIME:** HH:MM:SS
- **DATETIME:** YYYY-MM-DD HH:MM:SS

**Comparaisons de dates:**
- `CURDATE()` - Date d'aujourd'hui
- `CURRENT_DATE()` - Alias identique
- Filtres: `dateDebut >= CURDATE()` pour les futures

### Agrégations

**Fonctions utilisées:**
- `COUNT()` - Nombre d'enregistrements
- `AVG()` - Moyenne
- `MIN()` / `MAX()` - Extrêmes
- `SUM()` - Totaux
- `COALESCE()` - Remplacement de NULL

### Groupements

Règle importante: Tous les champs non agrégés doivent être en GROUP BY

**Exemple:**
```sql
SELECT s.*, COUNT(p.numAdherent) as nbParticipants
FROM Seances s
LEFT JOIN Participe p ON s.numSeance = p.numSeance
GROUP BY s.numSeance  -- ✓ Correct: tous les champs de s sont identiques par groupe
```

---

## Récapitulatif des 27 Requêtes SQL

| # | Modèle | Méthode | Type | Cas d'usage |
|---|--------|---------|------|------------|
| 1 | Activites | getAll() | SELECT | Lister toutes les activités |
| 2 | Activites | getById() | SELECT | Détails d'une activité |
| 3 | Activites | getActiviteWithNextSeance() | SELECT | Activité + prochaine séance |
| 4 | Activites | create() | INSERT | Créer une activité |
| 5 | Activites | update() | UPDATE | Modifier une activité |
| 6 | Activites | delete() | DELETE | Supprimer une activité |
| 7 | Activites | getRecentActiveByAdherents() | SELECT (STATS) | Dashboard: top activités |
| 8 | Adherents | getAll() | SELECT | Lister tous les adhérents |
| 9 | Adherents | getAllWithUpcomingSeanceCount() | SELECT | Adhérents + séances futures |
| 10 | Adherents | getById() | SELECT | Détails d'un adhérent |
| 11 | Adherents | create() | INSERT | Créer un adhérent |
| 12 | Adherents | update() | UPDATE | Modifier un adhérent |
| 13 | Adherents | delete() | DELETE | Supprimer un adhérent |
| 14 | Adherents | getParticipationByAgeRange() | SELECT (STATS) | Dashboard: distribution d'âge |
| 15 | Seances | getAll() | SELECT | Lister toutes les séances |
| 16 | Seances | getById() | SELECT | Détails d'une séance |
| 17 | Seances | getUpcomingByActivite() | SELECT | Séances futures d'une activité |
| 18 | Seances | getPastWithStatsByActivite() | SELECT | Historique avec stats |
| 19 | Seances | create() | INSERT | Créer une séance |
| 20 | Seances | update() | UPDATE | Modifier une séance |
| 21 | Seances | delete() | DELETE | Supprimer une séance |
| 22 | Seances | getActivitiesByDayOfWeek() | SELECT (STATS) | Dashboard: répartition hebdomadaire |
| 23 | Seances | getUpcomingSeances() | SELECT | Dashboard: prochaines séances |
| 24 | Participants | getAll() | SELECT | Lister toutes les participations |
| 25 | Participants | getAdherentsBySeance() | SELECT | Participants d'une séance |
| 26 | Participants | getSeancesByAdherent() | SELECT | Historique d'un adhérent |
| 27 | Participants | getById() | SELECT | Vérifier existence participant |
| 28 | Participants | getParticipation() | SELECT | Participation spécifique |
| 29 | Participants | create() | INSERT | Inscrire à une séance |
| 30 | Participants | update() | UPDATE | Mettre à jour une note |
| 31 | Participants | delete() | DELETE | Retirer d'une séance |
| 32 | Participants | getRecentRatings() | SELECT (STATS) | Dashboard: satisfaction |

---