---
title: Gestion de projet sur GitLab
author: T. KARCHER
creator: Typora inc.
subject: Gestion de projet
header:
footer: Gestion de projet sur GitLab - T. KARCHER - Page ${pageNo} / ${totalPages}

---

# Gestion de projet sur <img src="./Medias/gitlab_logo.svg" width="140" height="70" />

---

**Date de création :** 23/09/2025 - T. KARCHER  
**Date de modification :** 23/09/2025 - T. KARCHER  

---

## Sommaire

> [TOC]

<div style="page-break-after:always"></div>

## 1. Introduction

Ce document a pour but de retranscrire ce que j'ai appris des outils de gestion de projet de <img src="./Medias/gitlab_logo.svg" width="70" height="35" /> , ainsi que la démarche que j'ai suivie pour la mise en place et les conventions à utiliser lors de la planification du projet.



## 2. Gestion de projet

### 2.1 Création du projet

Le processus commence par la création d'un projet depuis la page d'accueil de GitLab.

![](./Medias/gitlab_creation_projet.png)

Après avoir rempli les informations nécessaires, en prenant soin de choisir une visibilité "publique" pour permettre le partage du projet, celui-ci est prêt à être organisé. 
En choisissant l'initialisation d'un fichier README.md le dépôt sera disponible pour être cloné sur ma ou mes machines (plutôt que de devoir mettre en ligne un dossier créé localement).

![](./Medias/gitlab_creation-projet_2.png)

### 2.2 Création de labels

Ma première étape de gestion à proprement parler fut de créer des labels. Ceux-ci permettront de catégoriser les tâches et d'identifier rapidement le besoin, mais aussi de définir des priorités et de visualiser l'avancement sur un tableau de type kanban.

- Une fois dans le projet, l'outil de création se trouve dans le panneau latéral, à gauche. ![](./Medias/gitlab_label.png)


- L’outil de création est assez simple, il suffit de renseigner un nom, une description facultative et de choisir une couleur. 

![](./Medias/gitlab_label_creation.png)

- Voici un exemple de nommage de label : 

    `priorité::urgent`

​	Cette convention permet de regrouper et de retrouver facilement les catégories, en plus de proposer un affichage sympathique sur la page "Tickets".

![](./Medias/gitlab_tickets.png)

Voici l'ensemble des labels prévus à ce jour : 

**Catégorie :** 

```
catégorie::autoformation
catégorie::développement
catégorie::bug
catégorie::ui/ux
catégorie::configuration
catégorie::documentation
```

**Priorité :**

```
priorité::urgent
priorité::normal
priorité::basse
```

**Statut :** 

```
statut::à faire
statut::en revue
statut::en cours
```

### 2.3 Création de jalons

Les milestones, ou jalons en français, représentent les grandes étapes d'un projet. Dans notre cas, il s'agit des différents rendus et se découpent en 3 parties : gestion et environnement de travail, conception puis développement.

- Pour créer un jalon, je passe dans la partie planification du volet latéral pour accéder à la page de gestion. ![](./Medias/gitlab_menu_jalon.png)

- Je clique ensuite sur <img src="./Medias/gitlab_new_milstone.png" style="zoom: 80%;" /> pour accéder à l'écran de création. Encore plus simple que la création de labels, un jalon ne demande qu'un titre, une date de début et de fin, ainsi qu'une description facultative. 
  

    ![](./Medias/gitlab_create_milstone.png)

Malgré cette simplicité, cet outil est très puissant car il permettra de donner une vision sur l'avancement du projet de par les tickets qui lui seront assignés.

### 2.4 Création de tickets

De retour dans le panneau latéral pour sélectionner "Issues", ou tickets en français, je peux me lancer dans le gros du travail de planification du projet. En effet, les tickets correspondent aux différentes tâches à réaliser.

Ces derniers permettent de renseigner un titre et une description, mais aussi des informations indispensables pour le suivi de l'avancement du projet telles que : 

- la personne responsable de la tâche à effectuer
- des labels
- le jalon associé
- date de début et de fin
- estimation et suivi du temps de travail

<img src="./Medias/gitlab_issue_creation.png" style="zoom:80%;" />

L'ensemble de ces informations permet aussi, à travers un outil de recherche, de retrouver rapidement des tickets. Les labels ont l'avantage, en un coup d’œil de donner les informations les plus importantes grâce à leur couleur. 

Il peut être intéressant de noter qu'il est possible de créer des templates, ou modèles, de tickets pour faciliter leur rédaction et garder une structure cohérente. Pour cela, il suffit de créer un dossier `.gitlab` dans le projet, puis un sous dossier `issue_templates` et enfin le modèle, au format markdown. 

Les titres de tickets devront suivre une convention d'écriture spécifique. En effet, il faudra préciser la catégorie entre crochets, en majuscule, avant le titre. Voici l'ensemble des catégories prévues pour ce projet : 

```
[FEATURE] Nouvelle fonctionnalité
[DOC] Rédaction de documentation
[SETUP] Tâche liée à la configuration
[LEARN] Tâche d'autoformation
[BUG] Problème à résoudre
[DESIGN] Tâche liée à la conception
[DEPLOY] Tâche liée au déploiement de l'application
```



## 3. Suivi d'avancement

### 3.1 Tableau Kanban

Accessible via le panneau latéral depuis **"Plan"** -> **"Issue boards"**, GitLab propose de visualiser les ticket sur un tableau de type kanban.

![](./Medias/gitlab_kaban.png)

Par défaut, il est composé de deux colonnes "Open" et "Closed". En cliquant sur "New list", j'ai pu ajouter des colonnes assignées aux différentes étapes de production définies par les labels personnalisés : 

<span style="background-color: #17a2b8;color: white;padding:2px 8px;border-radius:20px;">à faire</span>

<span style="background-color: #007bff;color: white;padding:2px 8px;border-radius:20px">en cours</span>

<span style="background-color: #6f42c1;color: white;padding:2px 8px;border-radius:20px">en revue</span>

L'ensemble des tickets, qui découlent de la planification du projet à travers un diagramme de Gantt sont rangés dans la colonne "Open". En fonction des échéances, les tickets passent dans la colonne <span style="background-color: #17a2b8;color: white;padding:2px 8px;border-radius:20px;">à faire</span> puis, lorsque le travail commence de manière effective dans la colonne <span style="background-color: #007bff;color: white;padding:2px 8px;border-radius:20px">en cours</span> puis, éventuellement dans la colonne <span style="background-color: #6f42c1;color: white;padding:2px 8px;border-radius:20px">en revue</span>. Lorsque la tâche est validée, elle passe enfin dans la colonne "Closed".

En cliquant sur un ticket, une fenêtre avec une vision plus détaillée s'ouvre, permettant de modifier certaines informations, notamment le temps passé sur la tâche, indispensable pour vérifier le réalisme des estimations proposées.

![](./Medias/gitlab_time_tracking.png)





### 3.2 Jalons

Depuis le panneau latéral, en choisissant cette fois **"Plan"** -> **"Milestones"**, j'ai une vision globale de l'avancement du projet par jalon. Je peux, très rapidement voir le nombre de tickets existants et complétés ainsi que les grosses échéances. 

![](./Medias/gitlab_milestones_global.png)

En cliquant sur un élément, j'accède à une vue d'ensemble des tickets assignés et des détails sur l'avancement du jalon.

![](./Medias/gitlab_milestones_details.png)



## 4. Conclusion

<img src="./Medias/gitlab_logo.svg" width="70" height="35" /> propose un kit complet et intuitif pour mettre en place la gestion et le suivi de projets. L'utilisation de labels, jalons et tickets permet une organisation claire du travail, tandis que le tableau kanban et le suivi de jalons offrent une visibilité en temps réel sur l'avancement.

---

*Document réalisé dans le cadre du cours de gestion de projet*