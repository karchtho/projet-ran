#!/bin/bash
source ./config.sh

echo "Création des templates de tickets GitLab..."

#Feature
cat > "$PROJECT_PATH"/.gitlab/issue_templates/feature.md << EOF 
Titre: [FEATURE] Nom de la fonctionnalité

**Description :**
Décrire la fonctionnalité à développer et son objectif.

**Critères d'acceptation :**
- [ ] Critère 1
- [ ] Critère 2
- [ ] Tests unitaires ajoutés
- [ ] Documentation mise à jour

**Notes techniques :**
- Technologies utilisées
- Points d'attention particuliers

**Définition of Done :**
- [ ] Code développé et testé
- [ ] Revue de code effectuée
- [ ] Documentation à jour
- [ ] Déployé sur environnement de test
EOF