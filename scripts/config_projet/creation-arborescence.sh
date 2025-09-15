#!/bin/bash
# Script de création d'arborescence
source ./config.sh

if [ -d "$PROJECT_PATH" ]; then
    echo "❌ Le projet $PROJECT_NAME existe déjà dans $PROJECT_PATH !"
    exit 1
fi

echo "Création de l'arborescence pour $PROJECT_NAME dans $PROJECT_PATH"

mkdir "$PROJECT_PATH"

#Dossiers
mkdir -p "$PROJECT_PATH"/{app/{controllers,models,views/{home,user},core},public/assets/{css,js},uploads/{image,documents},storage/{logs,cache},config,docs/{projet,technique,utilisateur},tests,vendor,.gitlab/issue_templates,scripts}
#Fichiers
touch "$PROJECT_PATH"/{.gitignore,composer.json,package.json,README.md,LICENSE}
touch "$PROJECT_PATH"/app/controllers/{homecontroller.php,usercontroller.php}
touch "$PROJECT_PATH"/app/models/{user.php,product.php}
touch "$PROJECT_PATH"/app/views/home/index.php
touch "$PROJECT_PATH"/app/views/user/profile.php
touch "$PROJECT_PATH"/app/core/{router.php,database.php}
touch "$PROJECT_PATH"/public/{index.php,.htaccess}
touch "$PROJECT_PATH"/public/assets/css/style.css
touch "$PROJECT_PATH"/public/assets/js/main.js
touch "$PROJECT_PATH"/config/{config.php,database.php}
touch "$PROJECT_PATH"/docs/projet/planification.md
touch "$PROJECT_PATH"/docs/technique/{architecture.md,conventions.md,installations.md,api.md,diagrames.md,maintenance.md,déploiement.md}
touch "$PROJECT_PATH"/docs/utilisateur/{installation.md,manuelAdministrateur.md,manuelUtilisation.md}
touch "$PROJECT_PATH"/tests/userTest.php
