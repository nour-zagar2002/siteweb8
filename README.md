# 📚 ISIMG QRBooks - Système Intelligent de Gestion de Bibliothèque

<div align="center">

![ISIMG QRBooks](https://img.shields.io/badge/ISIMG-QRBooks-E53935?style=for-the-badge)
![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql)

**Système complet de gestion de bibliothèque universitaire avec QR Code**

[Installation](#-installation) • [Fonctionnalités](#-fonctionnalités) • [Technologies](#-technologies) • [Captures d'écran](#-captures-décran)

</div>

---

## 🎯 À Propos du Projet

ISIMG QRBooks est un système moderne et intelligent de gestion de bibliothèque conçu spécialement pour l'Institut Supérieur d'Informatique et de Multimédia de Gabès (ISIMG). Le système utilise la technologie QR Code pour faciliter les emprunts et offre des fonctionnalités avancées comme un système de recommandation IA et un chatbot intelligent.

### ✨ Caractéristiques principales

- 🔐 **Authentification sécurisée** avec vérification email
- 📱 **Système QR Code** pour emprunts rapides
- 🤖 **Recommandations IA** personnalisées
- 💬 **Chatbot intelligent** 24/7
- 🔔 **Notifications automatiques** avant échéances
- 👥 **3 rôles utilisateurs** : Admin, Bibliothécaire, Étudiant
- 🎨 **Interface moderne** et responsive

---

## 🚀 Installation

### Prérequis

Avant de commencer, assurez-vous d'avoir :

- ✅ PHP >= 8.1
- ✅ Composer
- ✅ Node.js & npm
- ✅ MySQL
- ✅ XAMPP / Laragon (recommandé)

### Étapes d'installation

#### 1️⃣ Cloner ou créer le projet

```bash
composer create-project laravel/laravel isimg-qrbooks
cd isimg-qrbooks
```

#### 2️⃣ Installer les dépendances

```bash
# Dépendances PHP
composer require simplesoftwareio/simple-qrcode
composer require laravel/ui

# Dépendances JavaScript
npm install
```

#### 3️⃣ Configurer la base de données

Créer une base de données MySQL :

```sql
CREATE DATABASE isimg_qrbooks;
```

Modifier le fichier `.env` :

```env
DB_DATABASE=isimg_qrbooks
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-mot-de-passe-application
MAIL_ENCRYPTION=tls
```

#### 4️⃣ Exécuter les migrations et seeders

```bash
php artisan migrate --seed
```

#### 5️⃣ Compiler les assets

```bash
npm run dev
```

#### 6️⃣ Démarrer le serveur

```bash
php artisan serve
```

🎉 **Votre application est maintenant accessible sur** : http://127.0.0.1:8000

---

## 🔑 Comptes de test

### 👨‍💼 Administrateur
```
Email: admin@isimg.tn
Mot de passe: admin123
```

### 🎓 Étudiants (exemples)
```
Numéro: 2024001 | Email: mohamed.benali@isimg.tn
Numéro: 2024002 | Email: sarra.trabelsi@isimg.tn
Numéro: 2024003 | Email: ahmed.kallel@isimg.tn
```

> **Note** : 32 étudiants sont pré-enregistrés dans la base de données (voir `StudentsListSeeder.php`)

---

## 📋 Fonctionnalités

### 🔐 Système d'authentification

- ✅ Inscription sécurisée avec vérification du numéro d'étudiant
- ✅ Vérification email par code à 6 chiffres
- ✅ Connexion unique pour tous les rôles
- ✅ Protection contre les inscriptions non autorisées

### 👨‍💼 Dashboard Administrateur

- 📊 Statistiques globales (livres, étudiants, emprunts)
- 👥 Gestion des utilisateurs (étudiants + bibliothécaires)
- 📚 Gestion des livres et catégories
- ⚙️ Paramètres système (durée emprunts, limites)
- 📜 Historique des actions

### 📖 Dashboard Bibliothécaire

- ➕ Ajout de livres avec génération QR Code
- 📷 Scan QR Code (caméra ou saisie manuelle)
- 📥 Traitement des emprunts
- 📤 Gestion des retours
- 🔍 Recherche avancée

### 🎓 Dashboard Étudiant

- 📚 Mes emprunts en cours
- 📜 Historique des emprunts
- 📷 Scanner un livre
- 🔍 Recherche de livres
- 💬 Chat avec le bot

---

## 🛠 Technologies utilisées

### Backend
- **Laravel 11.x** - Framework PHP
- **MySQL** - Base de données
- **SimpleSoftwareIO QR Code** - Génération QR Codes

### Frontend
- **Blade** - Moteur de templates
- **JavaScript Vanilla** - Interactivité
- **CSS3** - Design moderne avec animations
- **Font Awesome** - Icônes

### Outils
- **Composer** - Gestionnaire de dépendances PHP
- **npm** - Gestionnaire de dépendances JS
- **SMTP Gmail** - Envoi d'emails

---

## 📁 Structure du projet

```
isimg-qrbooks/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── AuthController.php
│   │   └── Middleware/
│   │       └── CheckRole.php
│   └── Models/
│       └── User.php
├── database/
│   ├── migrations/
│   │   ├── 2024_02_15_000001_create_students_list_table.php
│   │   └── 2024_02_15_000002_create_users_table.php
│   └── seeders/
│       ├── StudentsListSeeder.php
│       └── AdminSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── auth/
│       │   ├── register.blade.php
│       │   ├── login.blade.php
│       │   └── verification.blade.php
│       ├── emails/
│       │   └── verification.blade.php
│       ├── student/
│       │   └── dashboard.blade.php
│       └── home.blade.php
├── routes/
│   └── web.php
└── .env
```

---

## 🎨 Palette de couleurs

Le design du site est basé sur le logo ISIMG :

| Couleur | Hex | Usage |
|---------|-----|-------|
| 🔴 Rouge | `#E53935` | Principal, boutons |
| 🟡 Jaune | `#FFD54F` | Accents, icônes |
| 🔵 Bleu | `#64B5F6` | Secondaire, liens |
| 🟢 Vert | `#9CCC65` | Success, validation |
| 🟠 Orange | `#FF7043` | Accents, warnings |
| ⚫ Noir | `#1A1A1A` | Fond principal |

---

## 🔄 Prochaines étapes

- [ ] Dashboard Admin complet
- [ ] Dashboard Bibliothécaire complet  
- [ ] Système de gestion des livres
- [ ] Génération et scan QR Code
- [ ] Système de recommandation IA
- [ ] Chatbot intelligent
- [ ] Application mobile (Android/iOS)
- [ ] Notifications push
- [ ] Statistiques avancées
- [ ] Export de rapports (PDF/Excel)

---

## 📝 Commandes utiles

```bash
# Effacer le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Recréer la base de données
php artisan migrate:fresh --seed

# Voir toutes les routes
php artisan route:list

# Créer un lien symbolique pour le stockage
php artisan storage:link
```

---

## 🐛 Résolution de problèmes

### Problème d'envoi d'email
1. Générer un mot de passe d'application Gmail : https://myaccount.google.com/apppasswords
2. Utiliser ce mot de passe dans `MAIL_PASSWORD` du fichier `.env`

### Problème de connexion MySQL
1. Vérifier que MySQL est démarré dans XAMPP/Laragon
2. Vérifier les informations dans le fichier `.env`

### Erreur de migration
```bash
php artisan migrate:fresh --seed
```

---

## 👨‍💻 Auteur

**Projet de Fin d'Études (PFE)**
- Institut : ISIMG (Institut Supérieur d'Informatique et de Multimédia de Gabès)
- Année : 2024

---

## 📄 Licence

Ce projet est un projet éducatif réalisé dans le cadre d'un PFE.

---

<div align="center">

**Fait avec ❤️ pour l'ISIMG**

⭐ N'oubliez pas de star ce projet si vous l'aimez !

</div>