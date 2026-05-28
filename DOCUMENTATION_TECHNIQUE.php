<?php
/**
 * GUIDE TECHNIQUE - INS Gestion des Machines
 * 
 * Ce fichier contient les informations techniques détaillées
 * sur l'architecture et les technologies utilisées
 */

// Ce fichier est pour référence - ne pas exécuter
?>

# 🔧 DOCUMENTATION TECHNIQUE

## Architecture Générale

### Structure MVC Simplifiée
```
Model: Base de Données MySQL (basedins)
View: HTML + CSS (Frontend)
Control: PHP (Backend)
```

## Technologies Utilisées

### Backend
- **PHP 7.4+** - Langage de serveur
- **MySQL** - Base de données
- **BCRYPT** - Hashage des mots de passe
- **Session PHP** - Gestion des sessions utilisateur

### Frontend
- **HTML5** - Structure
- **CSS3** - Design responsive
- **JavaScript Vanilla** - Interactivité client

## Flux d'Authentification

```
1. Utilisateur accède à login.php
2. Formulaire de connexion ou inscription
3. Validation des données
4. Vérification BD (SELECT)
5. Hashage du mot de passe avec verify_password()
6. Création de la session
7. Redirection vers dashboard.php
```

## Modèle de Données

### Utilisateurs
```sql
users (
  id: INT PRIMARY KEY
  username: VARCHAR(50) UNIQUE
  email: VARCHAR(100) UNIQUE
  password: VARCHAR(255) -- BCRYPT
  full_name: VARCHAR(100)
  role: ENUM(admin, manager, user)
  is_active: TINYINT
  created_at: TIMESTAMP
  updated_at: TIMESTAMP
)
```

### Machines
```sql
machines (
  id: INT PRIMARY KEY
  name: VARCHAR(100)
  model: VARCHAR(100)
  serial_number: VARCHAR(100)
  type: ENUM(serveur, poste_travail, imprimante, scanner, autre)
  status: ENUM(actif, inactif, maintenance, retraite)
  location: VARCHAR(100)
  owner_id: INT FK -> users
  assigned_user_id: INT FK -> users
  purchase_date: DATE
  warranty_expiry: DATE
  ip_address: VARCHAR(15)
  mac_address: VARCHAR(17)
  notes: TEXT
  created_at: TIMESTAMP
  updated_at: TIMESTAMP
)
```

### Maintenances
```sql
maintenance_logs (
  id: INT PRIMARY KEY
  machine_id: INT FK -> machines
  maintenance_type: ENUM(preventif, correctif, remplacement_piece)
  description: TEXT
  performed_by: INT FK -> users
  cost: DECIMAL(10,2)
  date_performed: DATE
  date_next_maintenance: DATE
  created_at: TIMESTAMP
)
```

### Audit
```sql
activity_logs (
  id: INT PRIMARY KEY
  user_id: INT FK -> users
  action: VARCHAR(255)
  machine_id: INT FK -> machines (nullable)
  ip_address: VARCHAR(15)
  user_agent: TEXT
  created_at: TIMESTAMP
)
```

## Fonctions de Sécurité

### Dans config.php

```php
check_session()
  - Vérifie que l'utilisateur est connecté
  - Redirige vers login.php si absent

sanitize($data)
  - Échappe les caractères spéciaux
  - Utilise real_escape_string()

hash_password($password)
  - Hache le mot de passe avec BCRYPT
  - Algorithme sécurisé

verify_password($password, $hash)
  - Vérifie le mot de passe contre le hash
  - Utilise password_verify()
```

## Points de Contrôle d'Accès

### Rôles et Permissions

```
Admin: accès complet
  ✓ dashboard.php
  ✓ machines.php (full)
  ✓ users.php (full)
  ✓ maintenance.php (full)
  ✓ reports.php

Manager: gestion partielle
  ✓ dashboard.php
  ✓ machines.php (ajouter/modifier)
  ✓ maintenance.php (full)
  ✗ users.php
  ✗ reports.php

User: consultation seulement
  ✓ dashboard.php
  ✓ machines.php (vue)
  ✓ maintenance.php (vue)
  ✓ profile.php
```

## Sécurité des Données

### Protection contre les Injections SQL
```php
// Mauvais ❌
$sql = "SELECT * FROM users WHERE username = " . $_POST['username'];

// Bon ✓
$username = sanitize($_POST['username']);
$sql = "SELECT * FROM users WHERE username = '$username'";
```

### Protection des Mots de Passe
```php
// Hachage BCRYPT (13 rounds)
$hash = password_hash($password, PASSWORD_BCRYPT);

// Vérification sécurisée
if (password_verify($password, $hash)) {
    // Correct
}
```

### Gestion des Sessions
```php
session_start(); // Chaque page
check_session();  // Vérifier avant d'accéder

if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}
```

## Flux des Données

### Ajout de Machine
```
1. Utilisateur remplit le formulaire machines.php
2. POST vers machines.php avec action=add
3. Validation et sanitization
4. INSERT dans machines
5. INSERT dans activity_logs (audit)
6. Redirection vers la liste
```

### Maintenance
```
1. Sélection de la machine
2. Saisie des informations
3. Calcul des coûts
4. INSERT dans maintenance_logs
5. Mise à jour possible du statut machine
6. Enregistrement audit
```

## Performance et Optimisation

### Index Base de Données
```sql
-- Indexation recommandée
ALTER TABLE users ADD INDEX idx_username (username);
ALTER TABLE users ADD INDEX idx_email (email);
ALTER TABLE machines ADD INDEX idx_owner_id (owner_id);
ALTER TABLE machines ADD INDEX idx_assigned_user_id (assigned_user_id);
ALTER TABLE machines ADD INDEX idx_status (status);
ALTER TABLE maintenance_logs ADD INDEX idx_machine_id (machine_id);
ALTER TABLE maintenance_logs ADD INDEX idx_performed_by (performed_by);
ALTER TABLE activity_logs ADD INDEX idx_user_id (user_id);
```

### Requêtes Optimisées
- Utilisation de JOINs pour les données liées
- Limitation des résultats avec LIMIT
- Groupement pour les statistiques

## Format des Dates

- **Stockage BD**: YYYY-MM-DD (ISO 8601)
- **Affichage**: DD/MM/YYYY (Français)
- **Fuseau Horaire**: Europe/Paris

## Codes de Statut HTTP

- 200: Succès
- 302/303: Redirection
- 400: Erreur d'entrée
- 401: Non authentifié
- 403: Non autorisé
- 500: Erreur serveur

## Configuration Php.ini Recommandée

```ini
memory_limit = 128M
max_upload_size = 50M
max_execution_time = 300
session.gc_maxlifetime = 3600
display_errors = Off (production)
error_log = /var/log/php-errors.log
```

## Extensibilité Future

### Modules Potentiels
1. Export PDF/Excel des rapports
2. Notifications email
3. API REST
4. Mobile app (React Native)
5. Intégration LDAP/Active Directory
6. Graphiques avancés
7. Cloud backup
8. SMS notifications

## Déploiement Production

### Checklist Sécurité
```
☐ Changer les mots de passe par défaut
☐ Configurer HTTPS/SSL
☐ Désactiver display_errors
☐ Configurer les logs erreurs
☐ Mettre en place un firewall
☐ Activer les backups automatiques
☐ Configurer le rate limiting
☐ Ajouter un WAF (Web Application Firewall)
☐ Mettre à jour PHP/MySQL régulièrement
☐ Configurer les permissions fichiers (644/755)
```

## Logs et Déboggage

### Activer les Logs PHP
```php
error_reporting(E_ALL);
ini_set('display_errors', 0); // Production
ini_set('log_errors', 1);
ini_set('error_log', '/path/to/error.log');
```

### Logs d'Activité
- Consultables dans la table activity_logs
- Contient user, action, IP, timestamp
- Accessibles aux admins uniquement

---

**Documentation Technique v1.0**
Dernière mise à jour: 22 Mai 2024
