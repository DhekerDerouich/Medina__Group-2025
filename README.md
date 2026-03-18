<div align="center">

<img src="https://img.shields.io/badge/Médina_Group-Stage_2025-0056A0?style=for-the-badge&logo=building&logoColor=white" />

# 🏢 Plateforme de Gestion Interne des Stages
### Médina Group — Internship Management Platform

> **Projet de stage réalisé en autonomie complète** · Développé en **1 mois** · Médina Group, Tunisie 2025

[![PHP](https://img.shields.io/badge/PHP-Symfony-black?style=flat-square&logo=symfony&logoColor=white)](https://symfony.com/)
[![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![HTML](https://img.shields.io/badge/Frontend-HTML%2FCSS%2FJS-E34F26?style=flat-square&logo=html5&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/HTML)
[![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)](https://developer.mozilla.org/en-US/docs/Web/JavaScript)
[![Status](https://img.shields.io/badge/Status-Terminé-28a745?style=flat-square)](https://github.com/)

</div>

---

## 📋 Table des matières

- [À propos du projet](#-à-propos-du-projet)
- [Contexte du stage](#-contexte-du-stage)
- [Fonctionnalités](#-fonctionnalités)
- [Technologies utilisées](#-technologies-utilisées)
- [Architecture & Conception UML](#-architecture--conception-uml)
- [Structure du projet](#-structure-du-projet)
- [Installation](#-installation)
- [Livrables](#-livrables)
- [Auteur](#-auteur)

---

## 🎯 À propos du projet

La **Plateforme de Gestion Interne des Stages** est une application web développée pour le département IT de **Médina Group** afin de centraliser et automatiser l'ensemble du cycle de vie des stages au sein de l'entreprise.

L'objectif principal est d'offrir un outil **centralisé, simple d'usage**, avec un système de dépôt sécurisé et une interface d'administration complète permettant de gérer les stagiaires, les stages, les livrables et les utilisateurs.

---

## 🏛️ Contexte du stage

| | |
|---|---|
| 🏢 **Entreprise** | Médina Group — Département IT |
| 📅 **Durée** | 1 mois |
| 👤 **Réalisé par** | Solo (projet individuel) |
| 👨‍💼 **Encadreur société** | Encadrant Médina Group |
| 🎓 **Statut** | Stage de fin de formation |
| 📍 **Lieu** | Tunisie |

---

## ✨ Fonctionnalités

### 👤 Gestion des Stagiaires
- ➕ Ajouter, modifier, supprimer un stagiaire
- 🔍 Afficher et rechercher les détails d'un stagiaire
- 📊 Structure : `id`, `nom`, `prénom`, `email`, `téléphone`, `établissement`, `date création`, `remarques`

### 📁 Gestion des Stages
- ➕ Ajouter, modifier, supprimer un stage
- 🔍 Afficher et rechercher les détails d'un stage
- 📊 Structure : `id`, `titre`, `description`, `technologies`, `date début`, `date fin`, `encadrants`

### 📦 Gestion des Livrables
- ➕ Ajouter, modifier, supprimer et lister les livrables
- 📤 Téléversement sécurisé de fichiers (PDF, PowerPoint, ZIP, images, vidéos)
- 📊 Structure : `id`, `id_stage`, `id_stagiaire`, `titre`, `url_fichier`, `type`, `date_ajout`

### 👥 Gestion des Utilisateurs
- ➕ Ajouter, modifier, supprimer des utilisateurs
- 🔐 Authentification sécurisée (login / mot de passe)
- 📊 Structure : `nom`, `prénom`, `identifiant`, `mot de passe`

---

## 🛠️ Technologies utilisées

| Couche | Technologie |
|--------|-------------|
| **Backend** | PHP · Symfony Framework |
| **Frontend** | HTML5 · CSS3 · JavaScript |
| **Base de données** | MySQL · phpMyAdmin |
| **Gestion de projet** | Trello (ToDo / Doing / Done) |
| **Conception UML** | Diagramme de cas d'utilisation · Diagramme de classes · Diagramme de séquences |
| **Maquettage** | Balsamiq Mockups |
| **Versioning** | Git · GitHub |

---

## 📐 Architecture & Conception UML

Le projet a été conçu selon une démarche complète d'ingénierie logicielle :

### 📄 Cahier des Charges Fonctionnel
Rédaction d'un document complet décrivant les besoins fonctionnels et techniques de la plateforme.

### 📊 Diagrammes UML réalisés

```
📂 conception/
 ├── 📌 Diagramme de cas d'utilisation   → Vue générale des acteurs et fonctionnalités
 ├── 🧱 Diagramme de classes             → Structure des entités et leurs relations
 └── 🔄 Diagramme de séquences          → Flux des interactions entre composants
```

### 🖼️ Maquettage (Balsamiq Mockups)
Création de maquettes filaires pour toutes les interfaces principales avant développement.

---

## 📁 Structure du projet

```
medina-stages/
│
├── 📂 src/
│   ├── 📂 Controller/          # Contrôleurs Symfony (CRUD)
│   ├── 📂 Entity/              # Entités Doctrine (Stagiaire, Stage, Livrable, User)
│   ├── 📂 Repository/          # Requêtes personnalisées
│   └── 📂 Form/                # Formulaires Symfony
│
├── 📂 templates/               # Vues HTML (Twig)
│   ├── 📂 stagiaire/
│   ├── 📂 stage/
│   ├── 📂 livrable/
│   └── 📂 security/
│
├── 📂 public/                  # Assets publics (CSS, JS, images)
├── 📂 config/                  # Configuration Symfony
├── 📂 migrations/              # Migrations base de données
├── 📂 conception/              # Diagrammes UML + maquettes
│   ├── use_case_diagram.png
│   ├── class_diagram.png
│   └── sequence_diagram.png
│
└── 📄 README.md
```

---

## 🚀 Installation

### Prérequis
- PHP >= 8.1
- Composer
- MySQL / phpMyAdmin
- Symfony CLI

### Étapes

```bash
# 1. Cloner le dépôt
git clone https://github.com/votre-username/medina-stages.git
cd medina-stages

# 2. Installer les dépendances
composer install

# 3. Configurer la base de données
# Modifier le fichier .env
DATABASE_URL="mysql://root:@127.0.0.1:3306/medina_stages"

# 4. Créer la base de données et exécuter les migrations
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

# 5. Lancer le serveur de développement
symfony server:start
```

➡️ Accéder à l'application sur : `http://localhost:8000`

---

## 📦 Livrables

- [x] ✅ Application web — code source complet
- [x] ✅ Diagramme de cas d'utilisation
- [x] ✅ Diagramme de classes
- [x] ✅ Diagramme de séquences
- [x] ✅ Maquettes Balsamiq
- [x] ✅ Rapport de stage (avec captures d'écran des interfaces)
- [x] ✅ Présentation PowerPoint

---

## 👨‍💻 Auteur

<div align="center">

**Développé par** un stagiaire du Département IT — **Médina Group**

_Stage réalisé en totale autonomie · Encadré par l'équipe IT de Médina Group_

---

<img src="https://img.shields.io/badge/Made%20with-❤️%20in%20Tunisia-red?style=flat-square" />
<img src="https://img.shields.io/badge/Médina_Group-IT_Department-0056A0?style=flat-square" />

</div>

---

> 💡 *Ce projet a été réalisé dans le cadre d'un stage professionnel chez Médina Group, Tunisie — 2025.*
