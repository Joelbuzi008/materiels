# 🖥️ INS - Système de Gestion des Machines

## 📋 Vue d'ensemble

Application web complète de gestion des machines informatiques pour l'entreprise INS, avec système de sécurité par utilisateur, authentification sécurisée et gestion des rôles.

## 🚀 Installation et Configuration

### Prérequis
- XAMPP (Apache, PHP 7.4+, MySQL)
- Navigateur web moderne

### Étapes d'Installation

1. **Vérifier le dossier du projet**
   - Assurez-vous que tous les fichiers sont dans: `C:\xampp\htdocs\ins`

2. **Démarrer XAMPP**
   - Lancez le Panneau de Contrôle XAMPP
   - Démarrez Apache et MySQL

3. **Initialiser la Base de Données**
   - Ouvrez votre navigateur: `http://localhost/ins/init_db.php`
   - La base de données `basedins` sera créée automatiquement
   - Les tables seront générées
   - Un compte administrateur par défaut sera créé

### 🔐 Identifiants par Défaut

| Utilisateur | Mot de passe | Rôle |
|---|---|---|
| admin | Admin@123 | Administrateur |

**⚠️ Important**: Changez le mot de passe du compte admin dès la première connexion!

## 🎯 Rôles et Permissions

### 1. **Administrateur (admin)**
- Accès complet à tous les modules
- Gestion des utilisateurs
- Gestion des machines (ajout, modification, suppression)
- Visualisation des rapports
- Gestion de la maintenance

### 2. **Gestionnaire (manager)**
- Gestion des machines (ajout, modification)
- Gestion de la maintenance
- Visualisation des machines assignées
- Tableau de bord

### 3. **Utilisateur (user)**
- Visualisation des machines assignées
- Visualisation de la maintenance
- Consultation du profil
- Tableau de bord personnel

## 📁 Structure des Fichiers

```
ins/
├── index.html              # Page d'accueil
├── config.php              # Configuration et connexion BD
├── init_db.php             # Initialisation de la BD
├── login.php               # Authentification/Inscription
├── dashboard.php           # Tableau de bord principal
├── machines.php            # Gestion des machines
├── maintenance.php         # Suivi de la maintenance
├── users.php               # Gestion des utilisateurs (admin)
├── profile.php             # Profil utilisateur
├── reports.php             # Rapports et statistiques (admin)
└── logout.php              # Déconnexion
```

## 📊 Structure de la Base de Données

### Table `users`
- Gestion des utilisateurs
- Stockage sécurisé des mots de passe (BCRYPT)
- Rôles: admin, manager, user
- Statut actif/inactif

### Table `machines`
- Inventaire des machines
- Types: serveur, poste_travail, imprimante, scanner, autre
- Statuts: actif, inactif, maintenance, retraite
- Assignation à des utilisateurs

### Table `maintenance_logs`
- Historique complet de maintenance
- Types: préventive, corrective, remplacement pièce
- Suivi des coûts
- Planification de la prochaine maintenance

### Table `activity_logs`
- Audit complet de toutes les actions
- Enregistrement des connexions/déconnexions
- Traçabilité par IP et User-Agent

## 🔒 Sécurité Implémentée

✅ **Authentification**
- Hashage BCRYPT des mots de passe
- Vérification de session sur chaque page
- Gestion des rôles et permissions

✅ **Protection des Données**
- Échappement des entrées utilisateur
- Prévention des injections SQL
- Validation des formulaires

✅ **Audit et Traçabilité**
- Enregistrement de toutes les activités
- IP de l'utilisateur enregistrée
- Horodatage de chaque action

## 📝 Guide d'Utilisation

### 1. Première Connexion
```
URL: http://localhost/ins/login.php
Utilisateur: admin
Mot de passe: Admin@123
```

### 2. Créer des Utilisateurs
1. Se connecter en tant qu'admin
2. Aller à "Utilisateurs" → Voir la liste
3. Créer des comptes avec rôles appropriés

### 3. Ajouter des Machines
1. Aller à "Machines"
2. Cliquer sur "+ Ajouter Machine"
3. Remplir les informations (nom, type, modèle, etc.)
4. Assigner à un utilisateur si nécessaire

### 4. Enregistrer une Maintenance
1. Aller à "Maintenance"
2. Cliquer sur "+ Ajouter Maintenance"
3. Sélectionner la machine
4. Choisir le type de maintenance
5. Enregistrer les coûts et la prochaine date

### 5. Consulter les Rapports
1. Aller à "Rapports" (admin uniquement)
2. Visualiser les statistiques
3. Cliquer sur "Imprimer" pour générer un PDF

## 🛠️ Fonctionnalités Principales

### Tableau de Bord
- Statistiques en temps réel
- Machines récemment ajoutées
- Accès rapide aux modules

### Gestion des Machines
- Ajout/Modification/Suppression
- Suivi des caractéristiques (IP, MAC, garantie)
- Historique complet
- Filtrage par type/statut

### Maintenance
- Enregistrement des interventions
- Suivi des coûts
- Planification préventive
- Historique détaillé

### Utilisateurs
- Création de comptes
- Attribution de rôles
- Activation/Désactivation
- Gestion des permissions

### Rapports
- Statistiques machines
- Analyse de la maintenance
- Coûts par période
- Activités utilisateurs

## 🔧 Configuration Personnalisée

### Modifier les Identifiants par Défaut

Éditer `init_db.php`:
```php
$admin_username = 'votre_username';
$admin_email = 'votre_email@ins.local';
$admin_password = 'Votre_MDP_Sécurisé';
```

### Changer le Fuseau Horaire

Éditer `config.php`:
```php
date_default_timezone_set('Europe/Paris'); // À adapter
```

## 📞 Support et Aide

### Problèmes Courants

**La base de données n'existe pas**
- Visitez `http://localhost/ins/init_db.php`
- Vérifiez que MySQL est démarré

**Erreur de connexion à la BD**
- Vérifiez les identifiants MySQL dans `config.php`
- Assurez-vous que MySQL est en cours d'exécution

**Compte administrateur bloqué**
- Connectez-vous directement à phpMyAdmin
- Modifiez le statut du compte
- Réinitialisez le mot de passe si nécessaire

## 📈 Amélioration et Maintenance

### Sauvegardes
```bash
# Sauvegarder la BD
mysqldump -u root basedins > backup.sql

# Restaurer la BD
mysql -u root basedins < backup.sql
```

## 📜 Version et Licence

- Version: 1.0
- Créé: 2024
- INS - Tous droits réservés

---

**Dernière mise à jour**: 22 Mai 2024

Développé avec ❤️ pour l'entreprise INS
