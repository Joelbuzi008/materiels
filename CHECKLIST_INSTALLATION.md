# ✅ CHECKLIST INSTALLATION ET VÉRIFICATION

## 📦 Phase 1: Préparation (Avant de démarrer)

### Environnement
- [ ] XAMPP installé (C:\xampp)
- [ ] PHP 7.4+ vérifié (C:\xampp\php\php.exe -v)
- [ ] MySQL configuré
- [ ] Apache configuré

### Fichiers
- [ ] Tous les fichiers dans C:\xampp\htdocs\ins
- [ ] 16 fichiers au total:
  - [ ] config.php
  - [ ] init_db.php
  - [ ] login.php
  - [ ] logout.php
  - [ ] dashboard.php
  - [ ] machines.php
  - [ ] maintenance.php
  - [ ] users.php
  - [ ] profile.php
  - [ ] reports.php
  - [ ] index.html
  - [ ] .htaccess
  - [ ] README.md
  - [ ] GUIDE_DEMARRAGE.md
  - [ ] DOCUMENTATION_TECHNIQUE.php
  - [ ] FICHIER_TEST.md
  - [ ] RESUME_PROJET.md

---

## 🚀 Phase 2: Démarrage (Lancement du service)

### XAMPP Control Panel
- [ ] Ouvrir: C:\xampp\xampp-control.exe
- [ ] Démarrer Apache (bouton Start)
- [ ] Démarrer MySQL (bouton Start)
- [ ] Attendre que les ports se stabilisent

### Vérification Services
- [ ] Apache: Module Started ✓
- [ ] MySQL: Module Started ✓
- [ ] Pas d'erreurs en rouge
- [ ] Ports par défaut (Apache 80, MySQL 3306)

### Test Connectivité
- [ ] Ouvrir navigateur
- [ ] Accéder à: http://localhost
- [ ] Devrait afficher la page XAMPP
- [ ] Accéder à: http://localhost/phpmyadmin
- [ ] Devrait accéder à phpMyAdmin

---

## 🗄️ Phase 3: Base de Données (Initialisation)

### Initialiser la BD
- [ ] Navigateur: http://localhost/ins/init_db.php
- [ ] Message de succès affiché ✓
- [ ] Base de données basedins créée
- [ ] 4 tables créées:
  - [ ] users
  - [ ] machines
  - [ ] maintenance_logs
  - [ ] activity_logs
- [ ] Utilisateur admin créé

### Vérifier via PHPMyAdmin
- [ ] Ouvrir: http://localhost/phpmyadmin
- [ ] Connexion: root (pas de MDP)
- [ ] Cliquer sur basedins
- [ ] Tables visibles et complètes
- [ ] Utilisateur admin listé
- [ ] Mot de passe admin hashé (commence par $2y$)

### Tester Requêtes
```sql
-- Dans PHPMyAdmin: Onglet SQL

-- Voir les utilisateurs
SELECT * FROM users;

-- Compter les tables
SELECT COUNT(*) FROM users;
SELECT COUNT(*) FROM machines;
SELECT COUNT(*) FROM maintenance_logs;
SELECT COUNT(*) FROM activity_logs;
```

---

## 🔐 Phase 4: Authentification (Connexion)

### Page de Connexion
- [ ] Navigateur: http://localhost/ins/login.php
- [ ] Formulaire visible et lisible
- [ ] Deux onglets: Connexion / Inscription
- [ ] Pas d'erreurs PHP
- [ ] CSS appliqué correctement

### Première Connexion Admin
- [ ] Entrer: admin
- [ ] Mot de passe: Admin@123
- [ ] Cliquer: Se Connecter
- [ ] Redirection vers: dashboard.php ✓
- [ ] Tableau de bord chargé
- [ ] Bienvenue visible: "Administrateur"

### Vérifier Session
- [ ] F12 → Stockage → Cookies
- [ ] PHPSESSID présent ✓
- [ ] Cookies HTTP only ✓

### Tester Déconnexion
- [ ] Cliquer: 🚪 Déconnexion
- [ ] Redirection vers: login.php
- [ ] Session détruite
- [ ] Pas de cache

---

## 📊 Phase 5: Fonctionnalités (Tests Basiques)

### Tableau de Bord
- [ ] http://localhost/ins/dashboard.php
- [ ] Statistiques affichées:
  - [ ] Machines Total
  - [ ] Machines Actives
  - [ ] En Maintenance
- [ ] Machines récentes (vide initialement)
- [ ] Navigation visible (sidebar)

### Gestion des Machines
- [ ] Cliquer: 🖥️ Machines
- [ ] URL: machines.php
- [ ] Liste vide (normal au début)
- [ ] Bouton "+ Ajouter Machine" visible
- [ ] Cliquer: Ajouter Machine
- [ ] Formulaire complet et valide

### Ajouter Machine Test
- [ ] Nom: TEST-001
- [ ] Type: poste_travail
- [ ] Modèle: Test Model
- [ ] Localisation: Bureau 1
- [ ] Cliquer: Ajouter Machine
- [ ] Message succès ✓
- [ ] Machine apparaît dans la liste

### Gestion Maintenance
- [ ] Cliquer: 🔧 Maintenance
- [ ] URL: maintenance.php
- [ ] Bouton "+ Ajouter Maintenance"
- [ ] Cliquer: Ajouter
- [ ] Sélectionner machine: TEST-001
- [ ] Type: préventive
- [ ] Description: Test maintenance
- [ ] Coût: 0.00
- [ ] Date: aujourd'hui
- [ ] Cliquer: Ajouter Maintenance
- [ ] Message succès ✓

### Profil Utilisateur
- [ ] Cliquer: ⚙️ Mon Profil
- [ ] Informations visibles:
  - [ ] Nom complet
  - [ ] Nom d'utilisateur
  - [ ] Email
  - [ ] Rôle
- [ ] Historique activités visible
- [ ] Actions enregistrées:
  - [ ] Connexion
  - [ ] Ajout machines
  - [ ] Ajout maintenance

---

## 🛡️ Phase 6: Sécurité (Tests de Sécurité)

### Test Injection SQL
```
Champ utilisateur: admin' OR '1'='1
Résultat attendu: Erreur d'authentification ✓
```
- [ ] Injection bloquée
- [ ] Message d'erreur générique

### Test Accès Non Authentifié
- [ ] Déconnexion
- [ ] Accès direct: http://localhost/ins/machines.php
- [ ] Redirection vers: login.php ✓
- [ ] Pas d'accès aux données

### Test Accès Non Autorisé
- [ ] S'inscrire en tant qu'utilisateur normal
- [ ] Tenter d'accéder: http://localhost/ins/users.php
- [ ] Redirection vers: dashboard.php ✓
- [ ] Message: Pas d'accès

### Test Mot de Passe Faible
- [ ] S'inscrire avec: MDP: "123"
- [ ] Erreur: "au moins 8 caractères" ✓

### Test CSRF Protection (Optionnel)
- [ ] Inspecteur: F12
- [ ] Vérifier: Pas de token CSRF visible
- [ ] POST formule: données sécurisées

---

## 👥 Phase 7: Utilisateurs (Gestion Utilisateurs)

### Créer Utilisateur Test
- [ ] Aller à: login.php
- [ ] Onglet: Inscription
- [ ] Nom: Test User
- [ ] Username: testuser
- [ ] Email: test@ins.local
- [ ] MDP: TestPass@123
- [ ] Confirmer: TestPass@123
- [ ] Cliquer: S'Inscrire
- [ ] Message succès ✓
- [ ] Rédir. vers: login.php

### Vérifier Utilisateur dans BD
- [ ] PHPMyAdmin: basedins → users
- [ ] testuser présent
- [ ] role = 'user' ✓
- [ ] is_active = 1 ✓
- [ ] Mot de passe hashé ✓

### Gestion Admin (Changerrôle)
- [ ] Connecté en tant qu'admin
- [ ] Aller à: 👥 Utilisateurs
- [ ] Voir testuser dans la liste
- [ ] Cliquer: Éditer
- [ ] Changer rôle: manager
- [ ] Cliquer: Mettre à jour ✓
- [ ] Rôle changé dans la liste

---

## 📈 Phase 8: Rapports (Admin uniquement)

### Accès Rapports
- [ ] Connecté en tant qu'admin
- [ ] Cliquer: 📈 Rapports
- [ ] URL: reports.php
- [ ] Statistiques affichées:
  - [ ] Total utilisateurs
  - [ ] Utilisateurs actifs
  - [ ] Total machines
  - [ ] Total maintenances
  - [ ] Coût total

### Tableaux Statistiques
- [ ] Machines par type (vide ou rempli)
- [ ] Machines par statut (vide ou rempli)
- [ ] Utilisateurs actifs (admin au moins)
- [ ] Maintenances par mois (vide ou rempli)

### Test Impression
- [ ] Cliquer: 🖨️ Imprimer les Rapports
- [ ] Aperçu d'impression
- [ ] Imprimer ou enregistrer en PDF
- [ ] Contenu lisible

---

## 🔍 Phase 9: Audit (Traçabilité)

### Vérifier Activity Logs
- [ ] PHPMyAdmin: basedins → activity_logs
- [ ] Enregistrements présents:
  - [ ] Connexions
  - [ ] Ajouts de machines
  - [ ] Ajouts de maintenance
  - [ ] Changements de profil
- [ ] IP enregistrées ✓
- [ ] User-Agent enregistré ✓
- [ ] Timestamps corrects ✓

### Analyser Traces
```sql
SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT 10;
```
- [ ] Voir les 10 dernières actions
- [ ] user_id correct
- [ ] action descriptive
- [ ] IP valide
- [ ] Date/heure correcte

---

## 🎨 Phase 10: Interface (Design et UX)

### Responsivité
- [ ] Desktop: OK ✓
- [ ] Tablet (768px): Vérifier zoom
- [ ] Mobile (320px): Menu adaptif
- [ ] Pas de débordement de texte

### Compatibilité Navigateurs
- [ ] Chrome: ✓
- [ ] Firefox: ✓
- [ ] Edge: ✓
- [ ] Safari: ✓

### Éléments Visuels
- [ ] Gradient couleurs appliqué
- [ ] Sidebar visible et fonctionnelle
- [ ] Tableaux lisibles
- [ ] Formulaires accessibles
- [ ] Boutons cliquables
- [ ] Animations fluides

### Accessibilité
- [ ] Labels associés aux inputs
- [ ] Contraste suffisant
- [ ] Focus visible sur les champs
- [ ] Pas de flash excessif

---

## 💾 Phase 11: Sauvegarde (Backup)

### Sauvegarder BD
```bash
# Dans cmd:
mysqldump -u root basedins > backup_initial.sql
```
- [ ] Fichier .sql créé
- [ ] Contient CREATE TABLE
- [ ] Contient INSERT DATA
- [ ] Taille > 1 KB

### Sauvegarder Fichiers
- [ ] Copier C:\xampp\htdocs\ins vers un endroit sûr
- [ ] Dossier backup créé
- [ ] 16 fichiers présents
- [ ] Aucune erreur de copie

---

## 📝 Phase 12: Documentation (Finalisation)

### Fichiers Documentation
- [ ] README.md - Guide complet
- [ ] GUIDE_DEMARRAGE.md - Démarrage rapide
- [ ] DOCUMENTATION_TECHNIQUE.php - Architecture
- [ ] FICHIER_TEST.md - Tests
- [ ] RESUME_PROJET.md - Résumé

### Vérifier Liens
- [ ] Documentation lisible
- [ ] URLs fonctionnelles
- [ ] Pas de liens cassés
- [ ] Format Markdown correct

---

## ✨ Phase 13: Optimisation (Performance)

### Vitesse Chargement
- [ ] Dashboard < 1s
- [ ] Machines < 1s
- [ ] Maintenance < 1s
- [ ] Pas d'erreurs console (F12)

### Pas d'Erreurs
- [ ] Console: 0 erreurs
- [ ] Console: 0 avertissements critiques
- [ ] Network: 200 OK pour les ressources

### Compression CSS/JS
- [ ] CSS inline: ✓
- [ ] JS vanilla minimal: ✓
- [ ] Pas de dépendances externes
- [ ] Images optimisées

---

## 🚨 Phase 14: Problèmes Courants (Debug)

### La BD ne se crée pas
```
Solution:
1. Vérifier MySQL démarré
2. Consulter error logs
3. Réexécuter init_db.php
4. Vérifier permissions fichiers
```
- [ ] Problème résolu

### Erreur "Cannot connect to database"
```
Solution:
1. Vérifier credentials config.php
2. Vérifier MySQL en écoute
3. Vérifier port 3306 disponible
4. Relancer MySQL
```
- [ ] Problème résolu

### Session ne persiste pas
```
Solution:
1. Vérifier /tmp permissions
2. Vérifier session.save_path
3. Vérifier php.ini
4. Relancer Apache
```
- [ ] Problème résolu

### CSS ne s'applique pas
```
Solution:
1. Actualiser F5
2. Vider cache: Ctrl+Shift+Delete
3. Désactiver extensions
4. Vérifier .htaccess
```
- [ ] Problème résolu

---

## 🎯 Phase 15: Test Complet (Scénario Utilisateur)

### Scénario Complet
- [ ] 1. Accéder à login.php
- [ ] 2. Se connecter (admin)
- [ ] 3. Voir dashboard
- [ ] 4. Ajouter une machine
- [ ] 5. Éditer la machine
- [ ] 6. Ajouter une maintenance
- [ ] 7. Voir le profil
- [ ] 8. Changer le mot de passe
- [ ] 9. Vérifier les rapports
- [ ] 10. Se déconnecter

### Résultat Final
- [ ] Tous les étapes OK ✓
- [ ] Pas d'erreurs
- [ ] Données persistentes
- [ ] Audit complet

---

## ✅ VALIDATION FINALE

### Code Quality
- [ ] Pas de syntax errors
- [ ] Pas de warnings PHP
- [ ] Indentation correcte
- [ ] Commentaires présents

### Sécurité
- [ ] BCRYPT utilisé
- [ ] Sessions sécurisées
- [ ] Injections SQL bloquées
- [ ] Authentification requise

### Documentation
- [ ] README complet
- [ ] Guide démarrage OK
- [ ] Tech doc présente
- [ ] Tests documentés

### Production Ready
- [ ] ✅ Application fonctionnelle
- [ ] ✅ Sécurisée
- [ ] ✅ Documentée
- [ ] ✅ Testée
- [ ] ✅ Déployable

---

## 🎉 PRÊT POUR UTILISATION EN PRODUCTION

### Avant le Déploiement Production
```
[ ] Changer mot de passe admin
[ ] Changer credentials BD
[ ] Activer HTTPS (modification .htaccess)
[ ] Désactiver debug mode
[ ] Configurer backups auto
[ ] Tester sur serveur cible
[ ] Documenter accès administrateur
[ ] Configurer emails (optionnel)
[ ] Tester avec vrais données
[ ] Établir plan de maintenance
```

---

**Checklist Installation v1.0**
Dernière mise à jour: 22 Mai 2024

✅ **APPLICATION PRÊTE À L'EMPLOI!** 🚀
