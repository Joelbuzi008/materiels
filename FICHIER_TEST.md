# 🧪 FICHIER DE TEST ET CONNEXIONS

## 📊 Comptes de Test Disponibles

### 1. Administrateur (Admin)
```
Utilisateur: admin
Mot de passe: Admin@123
Rôle: Administrateur
Email: admin@ins.local
```

**Accès**: Toutes les fonctionnalités
- ✓ Tableau de bord
- ✓ Gestion des machines (complet)
- ✓ Gestion des utilisateurs
- ✓ Gestion de la maintenance
- ✓ Rapports et statistiques
- ✓ Audit des activités

---

## 🔄 Flux de Test Recommandé

### Test 1: Authentification
```
1. Ouvrir: http://localhost/ins/login.php
2. Se connecter avec: admin / Admin@123
3. Résultat attendu: Redirection vers dashboard.php
```

### Test 2: Modification du Profil
```
1. Cliquer sur "⚙️ Mon Profil"
2. Changer le mot de passe:
   - Ancien: Admin@123
   - Nouveau: NouveauMDP@2024
   - Confirmation: NouveauMDP@2024
3. Cliquer "Mettre à jour"
4. Résultat attendu: Message de succès
5. Se reconnecter avec le nouveau MDP
```

### Test 3: Ajouter une Machine
```
1. Aller à: Machines → + Ajouter Machine
2. Remplir le formulaire:
   - Nom: PC-TEST-001
   - Type: poste_travail
   - Modèle: Dell OptiPlex 3070
   - Série: ABC123DEF456
   - Localisation: Bureau 1
   - IP: 192.168.1.50
   - MAC: 00:1A:2B:3C:4D:5E
3. Cliquer "Ajouter Machine"
4. Résultat attendu: Succès + affichage dans liste
```

### Test 4: Modifier une Machine
```
1. Aller à: Machines → Liste
2. Cliquer "Éditer" sur PC-TEST-001
3. Changer:
   - Localisation: Bureau 2
   - Statut: actif
4. Cliquer "Mettre à jour"
5. Résultat attendu: Mise à jour confirmée
```

### Test 5: Ajouter une Maintenance
```
1. Aller à: Maintenance → + Ajouter Maintenance
2. Remplir:
   - Machine: PC-TEST-001
   - Type: préventive
   - Description: Nettoyage système et mise à jour Windows
   - Coût: 50.00
   - Date: 22/05/2024
   - Prochaine: 22/08/2024
3. Cliquer "Ajouter Maintenance"
4. Résultat attendu: Enregistrement confirmé
```

### Test 6: Consulter les Rapports
```
1. Aller à: Rapports
2. Vérifier les statistiques
3. Consulter les graphiques
4. Cliquer "Imprimer" pour PDF
5. Résultat attendu: Impression/PDF générée
```

### Test 7: Gestion des Utilisateurs
```
1. Aller à: Utilisateurs
2. Voir la liste (doit contenir admin)
3. Cliquer "Éditer" sur admin
4. Vérifier les informations
5. Cliquer "Retour"
```

---

## 🔐 Tests de Sécurité

### Test Injection SQL
```
Tentative: admin' OR '1'='1
Résultat: Rejeté ✓ (sanitization active)
```

### Test Accès Non Authentifié
```
1. Se déconnecter
2. Accéder directement à: machines.php
3. Résultat attendu: Redirection vers login.php ✓
```

### Test Accès Non Autorisé
```
1. Se connecter en tant qu'utilisateur normal
2. Tenter d'accéder à: users.php
3. Résultat attendu: Redirection dashboard.php ✓
```

### Test Mot de Passe Faible
```
1. S'inscrire avec le mot de passe: "1234"
2. Résultat attendu: Erreur - mot de passe trop court ✓
```

---

## 📈 Cas de Test Complets

### Scénario 1: Workflow Complet Admin

```
Objectif: Tester l'intégralité du processus admin

Étapes:
1. ✓ Connexion admin
2. ✓ Visualiser dashboard
3. ✓ Ajouter 3 machines
4. ✓ Assigner machines à des utilisateurs
5. ✓ Créer utilisateurs manager
6. ✓ Enregistrer 5 maintenances
7. ✓ Générer rapports
8. ✓ Consulter audit logs
9. ✓ Déconnexion
```

### Scénario 2: Workflow Utilisateur Standard

```
Objectif: Tester les permissions utilisateur

Étapes:
1. ✓ Créer compte utilisateur
2. ✓ Se connecter
3. ✓ Voir machines assignées
4. ✓ Consulter maintenance
5. ✓ Accéder profil
6. ✓ Changer mot de passe
7. ✗ Ne pas pouvoir accéder users.php
8. ✗ Ne pas pouvoir supprimer machines
```

---

## 🗄️ Vérification Base de Données

### Via Terminal

```bash
# Connexion à MySQL
mysql -u root -p

# Sélectionner la BD
use basedins;

# Voir les tables
SHOW TABLES;

# Compter les enregistrements
SELECT COUNT(*) FROM users;
SELECT COUNT(*) FROM machines;
SELECT COUNT(*) FROM maintenance_logs;
SELECT COUNT(*) FROM activity_logs;

# Voir les utilisateurs
SELECT id, username, full_name, role, is_active FROM users;

# Voir les activités récentes
SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT 10;
```

### Via PHPMyAdmin

```
1. Ouvrir: http://localhost/phpmyadmin
2. Connexion: root (pas de mot de passe)
3. Sélectionner basedins dans la liste
4. Explorer les tables
5. Voir les enregistrements
```

---

## 🐛 Points de Vérification

### Installation
```
☐ Base de données existe: basedins
☐ Tables créées:
  ☐ users (5 colonnes)
  ☐ machines (15 colonnes)
  ☐ maintenance_logs (9 colonnes)
  ☐ activity_logs (6 colonnes)
☐ Utilisateur admin existe
☐ Mot de passe admin hashé (BCRYPT)
```

### Fonctionnalités
```
☐ Connexion/Déconnexion fonctionne
☐ Session maintenue correctement
☐ Machines s'affichent
☐ Maintenance s'enregistre
☐ Rapports se génèrent
☐ Filtres fonctionnent
☐ Audit enregistre les actions
```

### Sécurité
```
☐ Mots de passe hashés
☐ Sessions validées
☐ Rôles respectés
☐ Sanitization active
☐ IPs enregistrées
☐ User-Agent enregistrés
```

---

## 📊 Données de Test Exemples

### Machines Test
```sql
INSERT INTO machines VALUES
(1, 'PC-BUREAU-01', 'Dell OptiPlex 3070', 'ABC123', 'poste_travail', 'actif', 'Bureau 1', 1, 2, '2023-01-15', '2026-01-15', '192.168.1.50', '00:1A:2B:3C:4D:5E', 'Poste standard', NOW(), NOW()),
(2, 'SERVEUR-PRINCIPAL', 'HP ProLiant DL380', 'XYZ789', 'serveur', 'actif', 'Salle serveur', 1, NULL, '2022-06-01', '2025-06-01', '192.168.1.10', '00:50:F2:4C:8E:7A', 'Serveur principal', NOW(), NOW()),
(3, 'IMPRIMANTE-RDC', 'Canon imageRUNNER', 'PRT456', 'imprimante', 'actif', 'Rez-de-chaussée', 1, NULL, '2023-03-20', '2026-03-20', '192.168.1.100', '00:30:A4:8F:B2:D1', 'Imprimante réseau', NOW(), NOW());
```

### Maintenance Test
```sql
INSERT INTO maintenance_logs VALUES
(1, 1, 'préventive', 'Nettoyage système et mise à jour Windows', 1, 50.00, '2024-05-20', '2024-08-20', NOW()),
(2, 2, 'correctif', 'Remplacement ventilateur défaillant', 1, 150.00, '2024-05-15', NULL, NOW()),
(3, 1, 'remplacement_piece', 'Remplacement SSD disque dur', 1, 100.00, '2024-05-10', NULL, NOW());
```

---

## 📝 Résultats Attendus

### Après l'initialisation
```
✓ Base de données basedins créée
✓ 4 tables créées
✓ Utilisateur admin créé
✓ Message: "Base de données initialisée avec succès!"
✓ Pas d'erreurs MySQL
✓ Pas d'erreurs PHP
```

### Après une connexion
```
✓ Session créée
✓ user_id en session
✓ full_name en session
✓ role en session
✓ Activity log enregistré
✓ IP enregistrée
✓ User-Agent enregistré
```

### Après l'ajout de machine
```
✓ Machine visible dans la liste
✓ ID auto-généré
✓ Timestamps corrects
✓ Activity log créé
✓ Pas d'erreur validation
✓ Machines assignées correctement
```

---

## 🎯 Checklist Finale de Test

```
AUTHENTIFICATION
  ☐ Connexion admin OK
  ☐ Inscription utilisateur OK
  ☐ Mot de passe changé OK
  ☐ Déconnexion OK

MACHINES
  ☐ Ajouter machine OK
  ☐ Voir machines OK
  ☐ Éditer machine OK
  ☐ Supprimer machine OK (admin)
  ☐ Assigner utilisateur OK

MAINTENANCE
  ☐ Ajouter maintenance OK
  ☐ Voir maintenances OK
  ☐ Historique OK
  ☐ Coûts enregistrés OK

UTILISATEURS
  ☐ Voir utilisateurs OK (admin)
  ☐ Éditer utilisateur OK (admin)
  ☐ Rôles appliqués OK
  ☐ Compte actif/inactif OK

RAPPORTS
  ☐ Statistiques OK (admin)
  ☐ Machines par type OK
  ☐ Maintenance par mois OK
  ☐ PDF imprimable OK

SÉCURITÉ
  ☐ Injection SQL bloquée ✓
  ☐ Accès non-auth rejeté ✓
  ☐ Rôles respectés ✓
  ☐ Audit enregistré ✓
```

---

**Document de Test v1.0**
Dernière mise à jour: 22 Mai 2024
