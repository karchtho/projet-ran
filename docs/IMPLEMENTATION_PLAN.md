# Plan d'Implémentation - Loisirs&Co Backend

## 📋 Résumé Global

**Objectif** : Implémenter la couche PHP/SQL pour remplacer les données en dur par des requêtes SQL dynamiques, en respectant l'architecture MVC.

**État actuel** :
- ✅ Frontend : Validation JS complète, formulaires async, endpoints définis
- ❌ Backend : Données en dur dans les contrôleurs, pas de BDD connectée, pas d'API
- Schema SQL : `database/schema.sql` - Prêt
- Jeu de test : `database/seeds.sql` - Prêt

---

## 🗂️ Architecture Finale

```
app/
├── core/
│   ├── Database.php           ← Connexion PDO, requêtes
│   ├── Validator.php          ← Validations métier
│   └── BaseController.php     ← (existant)
├── models/
│   ├── Adherent.php           ← CRUD + requêtes spécialisées
│   ├── Activite.php
│   ├── Seance.php
│   └── Participation.php
└── controllers/
    └── api/
        ├── AdherentsApiController.php
        ├── ActivitesApiController.php
        ├── SeancesApiController.php
        └── ParticipantsApiController.php
```

---

## 🚀 Branches & Tickets (Ordre d'Exécution)

### 1️⃣ **Ticket #X1 : Configuration BDD**
**Branch** : `chore/database-setup`

**Objectif** : Créer la connexion PDO et classe Database

**Fichiers à créer** :
- `config/config.php` - Variables de connexion
- `app/core/Database.php` - Classe de gestion BDD

**Code template Database.php** :
```php
<?php
class Database {
    private $pdo;
    private $host = DB_HOST;
    private $db = DB_NAME;
    private $user = DB_USER;
    private $pass = DB_PASS;

    public function __construct() {
        try {
            $this->pdo = new PDO(
                "mysql:host=$this->host;dbname=$this->db;charset=utf8mb4",
                $this->user,
                $this->pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            die("Erreur connexion BDD: " . $e->getMessage());
        }
    }

    public function query($sql) {
        return $this->pdo->query($sql);
    }

    public function prepare($sql) {
        return $this->pdo->prepare($sql);
    }

    public function execute($stmt, $params = []) {
        return $stmt->execute($params);
    }

    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }

    public function fetchOne($stmt) {
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function fetchAll($stmt) {
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
```

**Code template config.php** :
```php
<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'loisirs_co');
define('DB_USER', 'root');
define('DB_PASS', '');
?>
```

**Commit** :
```
chore(database): configurer connexion PDO et classe Database

- Créer app/core/Database.php avec méthodes query/prepare/execute
- Créer config/config.php avec variables de connexion MySQL
- Gestion erreurs PDO avec exception
- Méthodes helper : fetchOne, fetchAll, lastInsertId
```

---

### 2️⃣ **Ticket #X2 : Validator & Error Handling**
**Branch** : `chore/validation-system`

**Objectif** : Créer classe Validator pour validations métier

**Fichier** : `app/core/Validator.php`

**Code template** :
```php
<?php
class Validator {
    private $db;
    public $errors = [];

    public function __construct(Database $db) {
        $this->db = $db;
    }

    public function required($value, $fieldName) {
        if (empty(trim($value))) {
            $this->errors[$fieldName] = "$fieldName est obligatoire";
            return false;
        }
        return true;
    }

    public function minLength($value, $min, $fieldName) {
        if (strlen($value) < $min) {
            $this->errors[$fieldName] = "$fieldName doit contenir au moins $min caractères";
            return false;
        }
        return true;
    }

    public function codePostal($value, $fieldName = 'codePostal') {
        if (!preg_match('/^\d{5}$/', $value)) {
            $this->errors[$fieldName] = "Code postal invalide (5 chiffres)";
            return false;
        }
        return true;
    }

    public function date($value, $fieldName = 'date') {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            $this->errors[$fieldName] = "Format date invalide (YYYY-MM-DD)";
            return false;
        }
        return true;
    }

    public function decimal($value, $places = 2, $fieldName = 'decimal') {
        if (!preg_match('/^\d+(\.\d{1,' . $places . '})?$/', $value)) {
            $this->errors[$fieldName] = "Format montant invalide";
            return false;
        }
        return true;
    }

    public function unique($table, $field, $value, $excludeId = null, $fieldName = null) {
        $fieldName = $fieldName ?? $field;
        $sql = "SELECT COUNT(*) as count FROM $table WHERE $field = ?";
        $params = [$value];

        if ($excludeId) {
            $sql .= " AND numAdherent != ?";
            $params[] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $this->db->execute($stmt, $params);
        $result = $this->db->fetchOne($stmt);

        if ($result['count'] > 0) {
            $this->errors[$fieldName] = "$fieldName existe déjà";
            return false;
        }
        return true;
    }

    public function hasErrors() {
        return !empty($this->errors);
    }

    public function getErrors() {
        return $this->errors;
    }
}
?>
```

**Commit** :
```
chore(validation): implémenter classe Validator

- Créer app/core/Validator.php
- Méthodes : required, minLength, codePostal, date, decimal, unique
- Gestion des erreurs associatives par field
- Intégration avec Database pour vérifications unique
```

---

### 3️⃣ **Ticket #X3 : Model Adherent (CRUD)**
**Branch** : `feature/crud-adherents`

**Objectif** : Créer Model Adherent avec toutes opérations CRUD + requêtes SQL

**Fichier** : `app/models/Adherent.php`

**Méthodes requises** :
```php
- __construct(Database $db)
- getAll()                          // SELECT tous adhérents
- getById($id)                      // SELECT 1 adhérent
- create($data)                     // INSERT adhérent
- update($id, $data)                // UPDATE adhérent
- delete($id)                       // DELETE adhérent
- validate($data, $excludeId=null)  // Validation métier
```

**Structure $data** :
```php
[
    'nom' => 'Martin',
    'prenom' => 'Sophie',
    'adresse' => '15 rue des Vosges',
    'codePostal' => '68000',
    'ville' => 'Colmar',
    'dateNaissance' => '1996-03-15'
]
```

**Requêtes SQL clés** :
```sql
-- getAll()
SELECT * FROM Adherents ORDER BY nom ASC;

-- getById($id)
SELECT * FROM Adherents WHERE numAdherent = ?;

-- create()
INSERT INTO Adherents (nom, prenom, adresse, codePostal, ville, dateNaissance)
VALUES (?, ?, ?, ?, ?, ?);

-- update()
UPDATE Adherents SET nom=?, prenom=?, ... WHERE numAdherent=?;

-- delete()
DELETE FROM Adherents WHERE numAdherent=?;

-- Avec statistiques (bonus)
SELECT a.*, COUNT(p.numSeance) as totalParticipations
FROM Adherents a
LEFT JOIN Participe p ON a.numAdherent = p.numAdherent
WHERE a.numAdherent = ?
GROUP BY a.numAdherent;
```

**Validation à implémenter** :
- nom, prenom : obligatoires, min 2 caractères
- adresse : obligatoire
- codePostal : regex 5 chiffres
- dateNaissance : format YYYY-MM-DD, date cohérente

**Commit** :
```
feat(adherents): implémenter Model Adherent avec CRUD

- Créer app/models/Adherent.php
- Méthodes CRUD : getAll, getById, create, update, delete
- Validation métier : codes postaux, dates
- Requêtes SQL paramétrées (protection SQL injection)
- Retour arrays associatifs
```

---

### 4️⃣ **Ticket #X4 : Model Activite (CRUD)**
**Branch** : `feature/crud-activites`

**Objectif** : CRUD Activites + requêtes spécialisées

**Fichier** : `app/models/Activite.php`

**Méthodes** :
```php
- getAll()
- getById($id)
- create($data)
- update($id, $data)
- delete($id)
- validate($data, $excludeId=null)
- getSeances($activiteId)          // Toutes séances d'une activité
- getStatistiques($activiteId)     // Stats : nb séances, participants, note moyenne
```

**Structure $data** :
```php
[
    'nomActivite' => 'Escalade',
    'coutUnitaire' => 15.50,
    'prixUnitaire' => 25.00
]
```

**Validation** :
- nomActivite : unique en BDD, obligatoire
- coutUnitaire : positif, <= prixUnitaire
- prixUnitaire : positif, >= coutUnitaire

**Requêtes SQL** :
```sql
-- getSeances()
SELECT s.* FROM Seances s
WHERE s.numActivite = ?
ORDER BY s.dateDebut DESC;

-- getStatistiques()
SELECT
    COUNT(DISTINCT s.numSeance) as nbSeances,
    COUNT(DISTINCT p.numAdherent) as nbParticipants,
    ROUND(AVG(p.noteAppreciation), 2) as noteMoyenne
FROM Seances s
LEFT JOIN Participe p ON s.numSeance = p.numSeance
WHERE s.numActivite = ?;
```

**Commit** :
```
feat(activites): implémenter Model Activite avec CRUD

- Créer app/models/Activite.php
- CRUD complet + getSeances, getStatistiques
- Validation : unicité nom, contrainte coût/prix
- Requêtes paramétrées
```

---

### 5️⃣ **Ticket #X5 : Model Seance (CRUD)**
**Branch** : `feature/crud-seances`

**Objectif** : CRUD Seances

**Fichier** : `app/models/Seance.php`

**Méthodes** :
```php
- getAll()
- getById($id)
- getByActivite($activiteId)
- create($data)
- update($id, $data)
- delete($id)
- validate($data)
- getParticipants($seanceId)        // Adhérents inscrits
```

**Structure $data** :
```php
[
    'dateDebut' => '2025-10-30',
    'heureDebut' => '14:00:00',
    'numActivite' => 1
]
```

**Validation** :
- dateDebut : format YYYY-MM-DD, future ou passée (flexibilité)
- heureDebut : format HH:MM:SS
- numActivite : existe en BDD

**Commit** :
```
feat(seances): implémenter Model Seance avec CRUD

- Créer app/models/Seance.php
- CRUD + getParticipants
- Validation : dates/heures cohérentes, activité existe
```

---

### 6️⃣ **Ticket #X6 : Model Participation (CRUD Notes)**
**Branch** : `feature/crud-participations`

**Objectif** : CRUD Participations (gestion notes séances)

**Fichier** : `app/models/Participation.php`

**Méthodes** :
```php
- create($data)                  // Ajouter adhérent à séance
- delete($adherentId, $seanceId) // Retirer adhérent
- updateNote($adherentId, $seanceId, $note)  // Noter une séance
- validate($data)
```

**Structure $data** :
```php
[
    'numAdherent' => 1,
    'numSeance' => 5,
    'noteAppreciation' => 4  // Optionnel (NULL pour futures séances)
]
```

**Validation** :
- numAdherent : existe
- numSeance : existe
- noteAppreciation : 1-5 ou NULL

**Commit** :
```
feat(participations): implémenter Model Participation

- Créer app/models/Participation.php
- CRUD + updateNote pour notes
- Validation : adhérent/séance existent, notes 1-5
```

---

### 7️⃣ **Ticket #X7 : API Controllers**
**Branch** : `feature/api-endpoints`

**Objectif** : Créer endpoints API REST qui utilisent les Models

**Fichiers** :
```
app/controllers/api/
├── AdherentsApiController.php
├── ActivitesApiController.php
├── SeancesApiController.php
└── ParticipantsApiController.php
```

**Structure générale d'un ApiController** :

```php
<?php
class AdherentsApiController extends BaseController {
    private $adherentModel;

    public function __construct() {
        parent::__construct();
        $this->adherentModel = new Adherent(new Database());
    }

    public function create() {
        // POST /adherents/create
        $payload = json_decode(file_get_contents('php://input'), true);

        if (!$this->adherentModel->validate($payload)) {
            return $this->jsonResponse(
                false,
                "Validation échouée",
                $this->adherentModel->getErrors()
            );
        }

        if ($this->adherentModel->create($payload)) {
            return $this->jsonResponse(
                true,
                "Adhérent créé avec succès",
                ['id' => $this->db->lastInsertId()]
            );
        }

        return $this->jsonResponse(false, "Erreur lors de la création");
    }

    public function update() {
        // PUT /adherents/update
        $payload = json_decode(file_get_contents('php://input'), true);
        $id = $payload['id'] ?? null;

        if (!$id || !$this->adherentModel->validate($payload, $id)) {
            return $this->jsonResponse(false, "Validation échouée");
        }

        if ($this->adherentModel->update($id, $payload)) {
            return $this->jsonResponse(true, "Adhérent modifié avec succès");
        }

        return $this->jsonResponse(false, "Erreur lors de la modification");
    }

    public function delete() {
        // DELETE /adherents/delete
        $payload = json_decode(file_get_contents('php://input'), true);
        $id = $payload['id'] ?? null;

        if (!$id) {
            return $this->jsonResponse(false, "ID manquant");
        }

        if ($this->adherentModel->delete($id)) {
            return $this->jsonResponse(true, "Adhérent supprimé");
        }

        return $this->jsonResponse(false, "Erreur suppression");
    }

    // Helper dans BaseController
    protected function jsonResponse($success, $message, $data = null, $error = null) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'error' => $error ?? ($success ? null : $message),
            'data' => $data
        ]);
        exit;
    }
}
?>
```

**Format de réponse** :
```json
{
    "success": true,
    "message": "Adhérent créé avec succès",
    "error": null,
    "data": { "id": 16 }
}
```

**Endpoints à créer** :
```
POST   /adherents/create       → AdherentsApiController::create()
PUT    /adherents/update       → AdherentsApiController::update()
DELETE /adherents/delete       → AdherentsApiController::delete()

POST   /activites/create
PUT    /activites/update
DELETE /activites/delete

POST   /seances/create
PUT    /seances/update
DELETE /seances/delete

POST   /participants/create
PUT    /participants/update (note)
DELETE /participants/delete
```

**Commit** :
```
feat(api): créer API REST endpoints pour tous les CRUD

- Créer AdherentsApiController, ActivitesApiController, etc.
- Méthodes : create, update, delete
- Réponses JSON standardisées
- Validation intégrée
```

---

### 8️⃣ **Ticket #X8 : Routes & Router**
**Branch** : `refactor/router-api-routes`

**Objectif** : Ajouter routes API au Router

**Modification** : `app/core/Router.php`

**Ajouter dans handleRequest()** :
```php
// Détection routes API
if (strpos($uri, '/adherents/create') === 0) {
    $controller = new AdherentsApiController();
    return $controller->create();
}

if (strpos($uri, '/adherents/update') === 0) {
    $controller = new AdherentsApiController();
    return $controller->update();
}

// ... pareil pour les autres endpoints
```

**Commit** :
```
refactor(router): ajouter routes API endpoints

- Mapper /adherents/create, /update, /delete
- Même pour activites, seances, participants
- Vérifier méthode HTTP (POST, PUT, DELETE)
```

---

## ✅ Checklist de Test

Après chaque ticket, tester avec Postman ou curl :

```bash
# Test POST (créer adhérent)
curl -X POST http://localhost:8000/adherents/create \
  -H "Content-Type: application/json" \
  -d '{"nom":"Dupont","prenom":"Jean","adresse":"10 rue","codePostal":"67000","ville":"Strasbourg","dateNaissance":"1995-05-15"}'

# Test PUT (modifier)
curl -X PUT http://localhost:8000/adherents/update \
  -H "Content-Type: application/json" \
  -d '{"id":1,"nom":"Martin","prenom":"Sophie",...}'

# Test DELETE
curl -X DELETE http://localhost:8000/adherents/delete \
  -H "Content-Type: application/json" \
  -d '{"id":1}'
```

---

## 📊 Ordre d'Implémentation Recommandé

1. **Database.php + config.php** (ticket #X1) - Fondation
2. **Validator.php** (ticket #X2) - Validations partagées
3. **Model Adherent** (ticket #X3) - Premier CRUD
4. **Model Activite** (ticket #X4)
5. **Model Seance** (ticket #X5)
6. **Model Participation** (ticket #X6)
7. **API Controllers** (ticket #X7) - Intégration
8. **Router** (ticket #X8) - Connexion routes

---

## 🔗 Intégration Frontend/Backend

Le frontend envoie JSON :
```json
{
    "nom": "Dupont",
    "prenom": "Jean",
    "adresse": "10 rue de la Paix",
    "codePostal": "67000",
    "ville": "Strasbourg",
    "dateNaissance": "1995-05-15"
}
```

Backend répond :
```json
{
    "success": true,
    "message": "Adhérent créé avec succès",
    "data": { "id": 16 }
}
```

Frontend capture dans `handleForm.js` → affiche message succès/erreur

---

## 📝 Notes Importantes

- **Sécurité** : Toujours utiliser `prepare()` et `execute()` pour éviter SQL injection
- **Validation** : Faire côté serveur (le client JS est tromp-able)
- **Erreurs** : Catcher PDOException et renvoyer message utilisateur
- **Format JSON** : Toujours `Content-Type: application/json`
- **Transactions** : Pour suppression avec contraintes FK, prévoir try/catch

---

## 🚀 Relance Ultérieure

1. Lire ce document `docs/IMPLEMENTATION_PLAN.md`
2. Vérifier branche courante : `git branch`
3. Créer nouvelle branche si nécessaire : `git checkout -b feature/crud-xxx`
4. Suivre templates code fournis ci-dessus
5. Commit conventionnel, commit message en français
6. Tester endpoint avec curl/Postman avant de passer au suivant

---

**Dernière mise à jour** : Session actuelle
**Status** : Plan établi, en attente de chore/database-setup
