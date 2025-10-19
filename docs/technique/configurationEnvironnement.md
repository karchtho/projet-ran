---
title: Configuration de l'environnement de travail
author: T. KARCHER
creator: Typora inc.
subject: Documentation
header:
footer: Configuration de l'environnement de travail - T. KARCHER - Page "${pageNo}" / "${totalPages}"


---

# Configuration de l'environnement de travail

---

**Date de création :** 24/09/2025 - T. KARCHER  
**Date de modification :** 24/09/2025 - T. KARCHER  
**Matière :** Documentation  

---

## Sommaire

> [TOC]

<div style="page-break-after:always"></div>

## 1. Introduction

Ce document a pour but de présenter la configuration de l’environnent de travail. Il servira de point de référence pour les logiciels utilisé, l'environnement de développement (machine virtuelle et stack), la procédure d'installation et l’architecture des répertoires. Il donnera aussi des détails sut les conventions utilisées, notamment le workflow Git et les conventions de commits.

## 2. Inventaire des logiciels et version

### 2.1 Machine hôte (Kubuntu)

- Système d'exploitation : Kubuntu *25.04*
- Visual studio code *version 1.102.*1
- Git *version 2.43.0*
- Multipass *version 1.16.1*
- Google chrome *version 140.0.7339.207*
- Typora *version 1.11.5*

### 2.2 Machine virtuelle

- Ubuntu Server *version 24.04*
- Apache *version 2.4.58*
- PHP *version 8.3.6*
- MariaDB *version 15.1 (client) 10.11.13 (serveur)*
- phpMyAdmin *version 5.2.1deb3*



## 3. Procédures d'installation

### 3.1 Configuration de la machine hôte

#### 3.1.1 Mise à jour du système

Partant du principe que la machine hôte travaille avec ubuntu, il faudra toujours mettre à jour le système avant une installation. 

```bash
sudo apt update && sudo apt upgrade -y 
#-y pour éviter un prompt de confirmation
```



#### 3.1.2 Installation des outils de base

- **Git** (Système de gestion de version)

```bash
#Dans le cas ou il ne serait pas installlé, comme ça devrait être le cas sur linux.
sudo apt install git -y

#Vérification de version et d'installation réussie
git --version

#Configuration globale
git config --global user.name "votre pseudo"
git config --global user.email "votre.email@example.com"
```

- **VS code** (éditeur de code)

```bash
sudo snap install --classic code
```

- **Multipass** (gestionnaire de machines virtuelles)

```bash
sudo snap install multipass
```

- **Typora** (éditeur de fichiers markdown)

```bash
sudo snap install typora
```

#### 3.1.3 Configuration VS code

Pour améliorer le confort de travail, la visibilité, l'efficacité, la détection d'erreur il peut être intéressant d'ajouter un package d'extension sur VS code. Cette configuration pourra être sauvegardée dans un profile et synchronisée sur plusieurs poste de travail (Hôtes et Machines virtuelles). 
Voici un liste exhaustives des extensions retenues pour ce projet : 

- **HTML/CSS/JS**

    - Auto Rename Tag - *Renomme automatiquement les balises HTML appariées*

    - HTML CSS Support - *Autocomplétion CSS dans HTML*

    - Live Server - *Serveur de développement local avec rechargement automatique*

    - Prettier - *Formatage automatique du code*

    - es6-string-html - *Coloration syntaxique de tmplate litterals*

- **PHP**

    - PHP Intelephense - IntelliSense avancé, autocomplétion et refactoring pour PHP*
    - PHP Debug - *Débogage avec Xdebug*

    - PHP DocBlocker - *Génération automatique de documentation PHP*

- **Base de données**

    - MySQL - Gest* et requêtes MySQL directement dans VSCode*

- **Apache/Configuration**

    - Apache Conf - *Coloration syntaxique pour les fichiers de configuration Apache*

- **Extensions Quality of Life**

    - Productivité générale

        - Auto Close Tag - *Ferme automatiquement les balises HTML*

        - Bracket Pair Colorizer 2 - *Colore les paires de parenthèses/crochets*
        - GitLens - *Améliorations Git avancées*
        - Path Intellisense - *Autocomplétion des chemins de fichiers*
        - Indent Rainbow - *Colore les niveaux d'indentation*

    - Thème et apparence

        - Material Icon Theme - *Icônes de fichiers améliorées*

        - One Dark Pro - *Thème sombre populaire*

    - Développement web

       - REST Client - *Testeur d'API REST intégré*

       - Thunder Client - *Alternative légère à Postman*
       
             - Lorem Ipsum - *Générateur de texte de remplissage*
       
    
    - Utilitaires
    
       - Settings Sync - *Synchronisation des paramètres VSCode*
    
       - TODO Highlight - *Met en évidence les commentaires TODO/FIXME*
       - Error Lens - *Affiche les erreurs directement dans le code*
       - Remote-ssh - *Connexion en SSH à un VM*

*Pour futur référence, et pour ne pas surcharger d'avantage ce document, les lignes de commande permettant d’installer l'ensemble de ces extensions sont répertoriées dans un  document annexe accessible via /docs/projet/extensionsVscode.md*



### 3.2 Configuration de la machine virtuelle

#### 3.2.1 Création et lancement de la VM

```bash
# Création de la VM avec Ubuntu 24.04 LTS, avec un nom, nombre de processeurs, RAM, espace disque et version d'ubuntu définis
multipass launch --name [NOM_VM_ICI] --cpus 2 --memory 2G --disk 15G 24.04

# Vérification du statut
multipass list

# Connexion à la VM
multipass shell [NOM_VM_ICI]
```

#### 3.2.2 Installation du stack LAMP

A réaliser dans la machine virtuelle directement après avoir taper la commande précédente.

```bash
# Mise à jour du système
sudo apt update && sudo apt upgrade -y

# Installation d'Apache, php-fpm, mariaDB client et serveur
sudo apt install apache2 php-fpm mariadb-server mariadb-client -y

# Activation et démarrage des services
sudo systemctl enable apache2 php8.3-fpm mariadb
sudo systemctl start apache2 php8.3-fpm mariadb

# Configuration des modules Apache
sudo a2enmod proxy_fcgi setenvif
sudo a2enconf php8.3-fpm
sudo systemctl restart apache2

# Vérification des services
sudo systemctl status apache2 php8.3-fpm mariadb --no-pager -l

# Ajout d'un administrateur pour MariaDB
sudo mysql -e "GRANT ALL PRIVILEGES ON *.*
                TO 'superadmin'@'localhost'
                IDENTIFIED BY 'superpass'
                WITH GRANT OPTION;"
sudo mysql -e "FLUSH PRIVILEGES;"

# Ajout d'une base de donnée pour le projet et de son administrateur
sudo mysql -e "CREATE DATABASE loisirs_co CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
				CREATE USER 'loisirs'@'localhost' IDENTIFIED BY 'mot-de-passe-à-changer';
				GRANT ALL PRIVILEGES ON loisirs_co.* TO 'loisirs'@'localhost';"
sudo mysql -e "FLUSH PRIVILEGES;"

# Installation interactive de phpMyAdmin. Prendre soin de choisir apache comme serveur web et d'appuyer sur la barre d'espace pour afficher la croix.
sudo apt install phpmyadmin -y
```



#### 3.2.3 Configuration des permissions /var/www/html

```bash
# Configuration des permissions sur le répertoire Apache par défaut
sudo chown -R ubuntu:www-data /var/www/html
sudo chmod -R 755 /var/www/html

# Ajout utilisateur ubuntu au groupe www-data
sudo usermod -a -G www-data ubuntu
```





#### 3.2.4 Configuration de la connexion SSH et GitLab

- **Configuration SSH pour accéder à la VM**

 Multipass génère automatiquement une paire de clefs SSH et injecte la clef publique dans la VM (~/.ssh/authorized_keys). Vous pouvez toutefois vérifier le bon fonctionnement de cette manière :

```bash
# Récupération de l'IP de la VM (depuis la machine hôte)
multipass info [NOM_VM_ICI]

# Test de connexion
ssh ubuntu@[IP_VM_ICI]
```



- **Configuration VS Code Remote ssh**

```bash
# Depuis la machine hôte toujours, trouver ou créer le fichier ~/.ssh/config. Celui-ci peut être modifié avec un éditeur de texte pour y ajouter le bloc suivant : 
Host [NOM_VM_ICI]
    HostName [IP_VM_ICI]
    User ubuntu
    IdentityFile /home/[VOTRE_NOM]/.ssh/id_ed25519 #nom de la clef à modifier, si personnalisé.
    ForwardAgent yes

# Ou alors directement en ligne de commande : 
tee -a ~/.ssh/config << 'EOF'
Host [NOM_VM_ICI]
    HostName [IP_VM_ICI]
    User ubuntu
    IdentityFile /home/[VOTRE_NOM]/.ssh/id_ed25519 #nom de la clef à modifier, si personnalisé.
    ForwardAgent yes
EOF
```



- **Configuration GitLab avec clé SSH**	

​	Création d'une paire de clefs SSH dans la VM

```bash
# Connexion à la VM
ssh [NOM_VM_ICI]

# Génération d'une clé SSH pour GitLab (dans la VM)
ssh-keygen -t ed25519

# Affichage de la clé publique à copier dans GitLab
cat ~/.ssh/id_ed25519.pub
```



​	Ajout de la clef dans GitLab : 

1. Copier la clef publique affiché par la commande `cat`
2. Aller dans GitLab > User Setings > SSH Keys
3. Coller la clef ublique et lui donner un nom (ou garder le nom généré automatiquement)
4. Cliquer sur "Add key"

​	

​	Test de connexion à GitLab

```bash
# Depuis la VM toujours
# Test de connexion SSH à GitLab
ssh -T git@gitlab.com

# Clonage du projet dans le dossier /var/www/html
git clone git@gitlab.com:votre-username/[NOM_DU_PROJET].git

# Configuration Git dans la VM
git config user.name "Votre Nom"
git config user.email "votre.email@example.com"
```



#### 3.2.5 Configuration PHP pour le développement

Une fois la connexion SSH établie, particulièrment avec VS Code, la modification des fichiers de configuration est facilement. 
Depuis l'éditeur de code, il faudra cherche les fichier php.ini, accessible via /etc/php/8.3/fpm.

Il faudra cherche et modifier les paramètres suivants, pour assurer l'affichage des erreur en phase de développement : 

```ini
; Affichage des erreurs pour le développement
display_errors = On
display_startup_errors = On
error_reporting = E_ALL

; Limites de mémoire et temps d'exécution
memory_limit = 256M
max_execution_time = 300

; Upload de fichiers
upload_max_filesize = 10M
post_max_size = 12M

; Timezone
date.timezone = Europe/Paris
```

Puis redémarrer pour appliquer les modifications : 

```bash
sudo systemctl restart php8.3-fpm
```



#### 3.2.6 Configuration du Virtual Host

Pour gérer plusieurs projet sur la même VM, il faudra paramétrer des virtual hosts en ajoutant un fichier dans les dosseir de configuration de Apache :

```bash
# Créer le fichier conf approprié
sudo nano /etc/apache2/sites-available/[NOM_DU_PROJET].conf
```

```bash
# Texte à copier
<VirtualHost *:80>
    ServerName [NOM_DU_PROJET].local
    DocumentRoot /var/www/html/[NOM_DU_PROJET]/public
    
    <Directory /var/www/html/[NOM_DU_PROJET]/public>
        Options -Indexes +FollowSymLinks # Interdit l'affichage de la liste des fichiers si pas d'index.php
        AllowOverride All # Permet l'utilisaton de .htaccess
        Require all granted # Autorise l'accés à tout les visiteurs
    </Directory>
    
    # Configuration PHP-FPM
    <FilesMatch \.php$>
        SetHandler "proxy:unix:/run/php/php8.3-fpm.sock|fcgi://localhost/"
    </FilesMatch>
    
    ErrorLog ${APACHE_LOG_DIR}/[NOM_DU_PROJET]_error.log
    CustomLog ${APACHE_LOG_DIR}/[NOM_DU_PROJET]_access.log combined

    # Interdiction d'accès aux dossiers sensibles
    <Directory /var/www/html/[NOM_DU_PROJET]/config>
        Require all denied
    </Directory>

    <Directory /var/www/html/[NOM_DU_PROJET]/storage>  
        Require all denied
    </Directory>

    <Directory /var/www/html/[NOM_DU_PROJET]/uploads>
        # Permettre l'accès mais pas l'exécution
        <FilesMatch "\.(php|phtml|php3|php4|php5|pl|py|jsp|asp|sh|cgi)$">
            Require all denied
        </FilesMatch>
    </Directory>
</VirtualHost>
```

Il est également possible de modifier ce fichier depuis VS Code, mais il faudra modifier les droit d’accès aux dossiers. Cette approche est donc plus simple.




```bash
# Activation du site
sudo a2ensite [NOM_DU_PROJET].conf
sudo systemctl reload apache2
```



Pour finir, il faudra le fichier /etc/hosts sur la machine hôte pour simplifier l'accés à notre projet dans le navigateur en associant un nom plus explicite qu'une addresse ip. Cette modification peut se faire via éditeur de texte ou via lignes de commande :

```bash
# Récupération de l'IP de la VM (depuis la machine hôte)
multipass info [NOM_VM_ICI]

# Ajout de l'entrée dans /etc/hosts (sur la machine hôte Kubuntu)
echo "[IP_VM_ICI] [NOM_DU_PROJET].local" | sudo tee -a /etc/hosts

# Test de résolution DNS
ping [NOM_DU_PROJET].local

# Accéder au projet de la machine hôte
#http://[NOM_DU_PROJET].local
```



## 4. Organisation des répertoires du projet

#### 4.1 Architecture générale

```
monProjet/
├── app/                        # Code applicatif (MVC)
│   ├── Controllers/            # Contrôleurs
│   │   ├── HomeController.php
│   │   └── UserController.php
│   ├── Models/                 # Modèles
│   │   ├── User.php
│   │   └── Product.php
│   ├── Views/                  # Vues
│   │   ├── home/
│   │   │   └── index.php
│   │   └── user/
│   │       └── profile.php
│   └── Core/                   # Classes centrales / framework maison
│       ├── Router.php
│       └── Database.php
│
├── public/                     # Dossier web accessible
│   ├── index.php               # Point d’entrée
│   ├── assets/                 # Fichiers statiques
│   │   ├── css/
│   │   │   └── style.css
│   │   ├── js/
│   │   │   └── main.js
│   │   └── images/
│   └── .htaccess               # Réécriture d’URL
│
├── uploads/                    # Fichiers uploadés (hors public)
│   ├── images/
│   └── documents/
│
├── storage/                    # Fichiers générés / logs / cache
│   ├── logs/
│   └── cache/
│
├── config/                     # Fichiers de configuration
│   ├── config.php
│   └── database.php
│
├── docs/                       # Documentation complète
│   ├── projet/                 # Gestion de projet
│   │   ├── planification.md
│   ├── technique/              # Guide développeur
│   │   ├── architecture.md
│   │   ├── conventions.md
│   │   ├── installations.md
│   │   ├── api.md
│   │   ├── diagrammes.md
│   │   ├── maitenance.md
│   │   └── déploiement.md
│   └── utilisateur/            # Guide utiliateur
│       ├── installation.md
│       ├── manuelAdminisration.md
│       └── manuelUtilisation.md
│
├── tests/                      # Tests unitaires / fonctionnels
│   └── UserTest.php
│
├── vendor/                     # Dépendances Composer
│
├── .gitignore                  # Fichiers à ignorer par Git
├── composer.json               # Dépendances PHP
├── package.json                # Dépendances JS
├── README.md                   # Présentation générale du projet
└── LICENSE                     # Licence du proj
```



#### 4.2 Points de sécurité

L'utilisation de dossiers pour protéger les informations sensibles renforce la sécurité du projet. Les dossiers /config et /storage seront protégés par Apache grâce à la configuration du virtual host. Le dossier /upload sera uniquement accessible en lecture et n'autorisera pas l'execution de fichiers potentiellement dangeureux. 
Ces considérations de sécurité seront à mettre à jour au fur et à mesure de l’augmentation des mes connaissances sur ce sujet.

## 5. Workflow Git et conventions

#### 5.1 Utilisation de branches

Le système de branches sur Git permet de bien séparer les différentes étapes de travail en gardant un bon suivie de version. L'essentiel du travail se fait sur une des deux branche principale nommée "develop". La branche main, quand à elle servira à accueillir les version stable du code, en production.

Le travail sur la branche "develop" sera agrémenté de branche temporaires nommée en fonction des tickets réalisés lors de la phase de planification de projet. 

Voici un exemple de workflow type, en ligne de commandes, pour illustrer ce principe :

```bash
# Créer une nouvelle fonctionnalité
git checkout develop
git pull origin develop  
git checkout -b feature/gestion-adherents

# Développement...
git add .
git commit -m "feat: ajout CRUD adhérents"
git push origin feature/gestion-adherents

# Merge vers develop via Merge Request
# Puis suppression de la branche feature
git checkout develop
git branch -d feature/gestion-adherents
```

#### 5.2 Convention de nommage des commits (Conventionnal Commits)

Le format minimal est défini ainsi : `type(scope): description`.

Il sera préférable d'agrémenter cet en-tête d'un corps avec un description de la tâche réalisée ainsi qu'une mention au ticket correspondant :

```
feat(scope): description
	corps avec des détails sur la tâche accomplie
	
	related to #12 pour faire référence à un ticket
	ou 
	closes #12 pour fermer automatiquement un ticket
```



Le `scope`  est facultatif, il permet de préciser la fonctionnalité ou le document sur lequel on a travaillé.

Les types à utiliser dans ce projet sont les suivants :

`feat:` Nouvelle fonctionnalité
`fix:` Correction de bug
`docs:` Documentation
`style:` Formatage, style (pas de changement de code)
`refactor:` Refactoring (pas de nouvelle fonctionnalité ni correction)
`test:` Ajout ou modification de tests
`chore:` Maintenance (mise à jour dépendances, config...)

---

*Document réalisé dans le cadre du cours de environnement de travail*