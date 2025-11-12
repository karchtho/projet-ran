---
title: Notes de Sécurité
author: T. KARCHER
creator: Typora inc.
subject: Documentation
header:
footer: Notes de Sécurité - T. KARCHER - Page "${pageNo}" / "${totalPages}"

---

# Notes de Sécurité

---

**Date de création :** 01/09/2025 - T. KARCHER
**Date de modification :** 12/11/2025 - T. KARCHER
**Matière :** Documentation

---

## Sommaire

> [TOC]

<div style="page-break-after:always"></div>

## 1. Vue d'ensemble

Ce document recense les enjeux de sécurité actuels du projet Loisirs&Co et fournit des recommandations pour les améliorer avant passage en production.

**Statut du projet :** Développement avancé (pré-présentation)

**Priorité :** Avant mise en production, certains points critiques doivent être adressés.

---

## 2. Enjeux de Sécurité Critiques

### 2.1 🔴 Identifiants de Base de Données en Clair

**Problème :**
- Les identifiants BD (user, password, hostname) sont hardcodés dans `config/config.php`
- Ces identifiants sont visibles dans le dépôt Git
- Risque de fuite de credentials si le dépôt est compromis

**Impact :**
- Accès non autorisé à la base de données
- Modification/suppression de données
- Fuite d'informations personnelles (RGPD)

**Localisation :**
```
Fichier : config/config.php
Ligne 1-6 : Constantes DB_HOST, DB_NAME, DB_USER, DB_PASS
```

**Solution :**

Migrer vers un fichier `.env` avec `vlucas/phpdotenv` :

1. **Créer un `.env` local (non commité) :**
```bash
cp .env.exemple .env
# Éditer .env avec vos vraies identifiants
```

2. **Ajouter `.env` au `.gitignore` :**
```
.env
.env.local
.env.*.php
```

3. **Installer la dépendance Composer :**
```bash
composer require vlucas/phpdotenv
```

4. **Charger les variables dans `config/config.php` :**
```php
<?php
require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
define('DB_NAME', $_ENV['DB_NAME'] ?? '');
define('DB_USER', $_ENV['DB_USER'] ?? '');
define('DB_PASS', $_ENV['DB_PASS'] ?? '');
```

**Délai estimé :** 30-45 minutes

---

### 2.2 🔴 Protection CSRF Manquante

**Problème :**
- Aucune protection CSRF sur les formulaires
- Les requêtes POST/PUT/DELETE peuvent être forged depuis un site tiers
- Les requêtes API ne valident pas les tokens

**Impact :**
- Modifications/suppressions non autorisées au nom de l'utilisateur
- Actions malveillantes cachées dans une page tierce

**Solution :**

1. **Ajouter des tokens CSRF aux formulaires :**
```php
// Dans BaseController
private function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Dans la vue
<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= $this->generateCsrfToken() ?>">
</form>
```

2. **Valider les tokens au traitement :**
```php
private function validateCsrfToken($token) {
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        throw new Exception('Token CSRF invalide');
    }
}
```

**Délai estimé :** 1-2 heures

---

### 2.3 🟠 Validation de Formulaires Incomplète

**Problème :**
- ApiController valide correctement les données
- Mais les contrôleurs web ne valident pas tous les champs
- Risque de données corrompues en BD

**Impact :**
- Injection de données malveillantes
- Incohérence des données

**Solution :**

Créer une classe `Validator` centralisée :

```php
class Validator {
    private $errors = [];

    public function validate($data, $rules) {
        foreach ($rules as $field => $fieldRules) {
            foreach ($fieldRules as $rule) {
                // Appliquer chaque règle
            }
        }
        return empty($this->errors);
    }

    public function getErrors() {
        return $this->errors;
    }
}
```

**Délai estimé :** 2-3 heures

---

## 3. Enjeux de Sécurité Majeurs

### 3.1 🟡 Authentification Simplifiée

**Statut :** ✅ ADRESSÉ dans le code actuel

Les identifiants sont vérifiés en base de données avec `password_verify()`. Ce point est donc couvert.

---

### 3.2 🟡 Logging et Monitoring

**Problème :**
- Les erreurs sont loggées (bien!)
- Mais aucun logging des actions critiques (login, création de compte, suppression)
- Aucun monitoring pour détecter les activités suspectes

**Impact :**
- Impossibilité de tracer qui a fait quoi
- Non-conformité RGPD (audit trail)

**Solution :**

Implémenter un système de logging des actions :

```php
class AuditLog {
    public static function log($action, $userId, $details) {
        $entry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'userId' => $userId,
            'action' => $action,
            'details' => $details,
            'ipAddress' => $_SERVER['REMOTE_ADDR']
        ];
        // Écrire dans app/logs/audit.log
    }
}
```

**Délai estimé :** 1-2 heures

---

## 4. Enjeux de Sécurité Recommandés

### 4.1 🟢 Protection Contre Injection SQL

**Statut :** ✅ BIEN IMPLÉMENTÉ

- Utilisation de Prepared Statements avec PDO
- Paramètres nommés (`:parametre`)
- Aucune concaténation de chaînes dans les requêtes SQL

**Exemple :**
```php
// ✅ SÉCURISÉ
$stmt = $db->query("SELECT * FROM Adherents WHERE nom = :nom", ['nom' => $input]);

// ❌ DANGEREUX (non utilisé dans le code)
$stmt = $db->query("SELECT * FROM Adherents WHERE nom = '$input'");
```

---

### 4.2 🟢 Hachage des Mots de Passe

**Statut :** ✅ BIEN IMPLÉMENTÉ

Utilisation de `password_hash()` avec l'algorithme par défaut (bcrypt) :

```php
// Création
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Vérification
if (password_verify($password, $hashedPassword)) {
    // Authentifié
}
```

---

### 4.3 🟢 Gestion de Session Sécurisée

**Statut :** ✅ BIEN IMPLÉMENTÉ

- Session timeout : 30 minutes
- Régénération d'ID de session : `session_regenerate_id(true)`
- Destruction complète au logout

```php
// Dans Auth::logout()
session_destroy();
```

---

### 4.4 🟡 Rate Limiting sur Authentification

**Problème :**
- Aucune limite sur le nombre de tentatives de login
- Vulnérable aux attaques par force brute

**Impact :**
- Un attaquant peut essayer tous les mots de passe

**Solution recommandée :**

```php
// Limiter à 5 tentatives / 15 minutes par IP
$attemptFile = "/tmp/auth_attempts_{$ip}";
if (file_exists($attemptFile)) {
    $attempts = json_decode(file_get_contents($attemptFile), true);
    if ($attempts['count'] >= 5 && time() - $attempts['timestamp'] < 900) {
        throw new Exception('Trop de tentatives. Réessayez dans 15 minutes');
    }
}
```

**Délai estimé :** 1 heure

---

### 4.5 🟡 Headers de Sécurité HTTP

**Problème :**
- Aucun header de sécurité configurable
- Application vulnérable aux attaques XSS, clickjacking, etc.

**Impact :**
- Vol de session/cookies
- Injection de contenu malveillant

**Solution :**

Ajouter les headers dans le layout principal :

```php
// Dans app/views/layout/header.php
header('X-Content-Type-Options: nosniff');                    // Prévient le MIME sniffing
header('X-Frame-Options: SAMEORIGIN');                        // Prévient le clickjacking
header('X-XSS-Protection: 1; mode=block');                    // Protection XSS
header('Content-Security-Policy: default-src \'self\'');      // CSP
header('Strict-Transport-Security: max-age=31536000');        // HTTPS only
header('Referrer-Policy: strict-origin-when-cross-origin');   // Referrer control
```

**Délai estimé :** 30 minutes

---

## 5. Checklist de Sécurité - Avant Production

### Critiques (Obligatoires)

- [ ] Migrer identifiants BD vers `.env`
- [ ] Ajouter `.env` au `.gitignore`
- [ ] Ajouter protection CSRF sur formulaires
- [ ] Implémenter rate limiting sur login

### Importants

- [ ] Ajouter headers de sécurité HTTP
- [ ] Implémenter audit logging
- [ ] Valider TOUS les formulaires côté serveur
- [ ] Activer HTTPS (certificat SSL)
- [ ] Configurer CORS si API publique

### Recommandés

- [ ] Implémenter 2FA (authentification deux facteurs)
- [ ] Ajouter un WAF (Web Application Firewall)
- [ ] Faire un test de pénétration
- [ ] Implémenter un système d'alertes pour activités suspectes

---

## 6. Configuration Sécurisée - Exemple Complet

### `.env.exemple`

```bash
# Base de Données
DB_HOST=localhost
DB_NAME=loisirs_co
DB_USER=loisirs
DB_PASS=mot_de_passe_securise

# Environnement
APP_ENV=development
HTTPS_ONLY=false         # Passer à true en production

# Sécurité
SESSION_LIFETIME=1800
CSRF_ENABLED=true
RATE_LIMIT_ENABLED=true

# Logging
LOG_LEVEL=warning        # debug, info, warning, error
AUDIT_LOG_ENABLED=true
```

### `.htaccess` (Production)

```apache
# Forcer HTTPS
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Prévenir l'accès aux fichiers sensibles
<FilesMatch "\.env|\.git|composer\.json|\.gitignore">
    Order allow,deny
    Deny from all
</FilesMatch>

# Headers de sécurité
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
</IfModule>
```

---

## 7. Ressources et Références

### Documentation PHP
- [Password Hashing](https://www.php.net/manual/fr/function.password-hash.php)
- [Session Security](https://www.php.net/manual/fr/session.security.php)
- [PDO Prepared Statements](https://www.php.net/manual/fr/pdo.prepared-statements.php)

### OWASP Top 10 2021
- [A01:2021 – Broken Access Control](https://owasp.org/Top10/A01_2021-Broken_Access_Control/)
- [A02:2021 – Cryptographic Failures](https://owasp.org/Top10/A02_2021-Cryptographic_Failures/)
- [A03:2021 – Injection](https://owasp.org/Top10/A03_2021-Injection/)
- [A05:2021 – Cross-Site Request Forgery (CSRF)](https://owasp.org/Top10/A05_2021-Cross-Site_Request_Forgery_%28CSRF%29/)
- [A07:2021 – Cross-Site Scripting (XSS)](https://owasp.org/Top10/A07_2021-Cross-Site_Scripting_%28XSS%29/)

### Outils
- [OWASP ZAP](https://www.zaproxy.org/) - Test de sécurité automatisé
- [Burp Suite Community](https://portswigger.net/burp/communitydownload) - Proxy de test
- [npm audit](https://docs.npmjs.com/cli/v7/commands/npm-audit) - Audit des dépendances

---

## 8. Plan de Sécurisation (Priorités)

### Phase 1 - URGENT (Avant présentation orale)
- [ ] Migrer vers `.env`
- [ ] Ajouter au `.gitignore`

### Phase 2 - COURT TERME (Avant production)
- [ ] CSRF tokens
- [ ] Rate limiting
- [ ] Headers sécurité
- [ ] HTTPS

### Phase 3 - MOYEN TERME (Post-production)
- [ ] Audit logging
- [ ] 2FA
- [ ] WAF

### Phase 4 - LONG TERME (Évolutions)
- [ ] Pentesting professionnel
- [ ] Certification de sécurité
- [ ] Conformité RGPD complète

---

*Document réalisé dans le cadre d'une formation en développement web*
