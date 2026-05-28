# 📚 GUIDE DE DÉMARRAGE RAPIDE

## ✅ Prérequis Vérifiés

Avant de commencer, assurez-vous que:
- ✓ XAMPP est installé
- ✓ Apache fonctionne
- ✓ MySQL fonctionne
- ✓ Vous avez les fichiers dans `C:\xampp\htdocs\ins`

## 🚀 Démarrage en 5 Étapes

### Étape 1: Démarrer XAMPP
```
1. Ouvrez le dossier: C:\xampp\
2. Double-cliquez sur xampp-control.exe
3. Cliquez sur "Start" pour Apache
4. Cliquez sur "Start" pour MySQL
5. Attendez que les services soient verts ✓
```

### Étape 2: Initialiser la Base de Données
```
1. Ouvrez votre navigateur
2. Accédez à: http://localhost/ins/init_db.php
3. Vous devriez voir le message: "Base de données initialisée avec succès!"
4. La base de données basedins est maintenant créée
```

### Étape 3: Première Connexion
```
1. Allez à: http://localhost/ins/login.php
2. Entrez les identifiants:
   - Utilisateur: admin
   - Mot de passe: Admin@123
3. Cliquez sur "Se Connecter"
4. Vous arrivez au tableau de bord
```

### Étape 4: Changer le Mot de Passe Admin
```
1. Une fois connecté, cliquez sur "⚙️ Mon Profil"
2. Cliquez sur "Modifier mon Profil"
3. Remplissez les champs:
   - Mot de passe actuel: Admin@123
   - Nouveau mot de passe: [Entrez votre MDP sécurisé]
   - Confirmer: [Confirmez votre MDP]
4. Cliquez sur "Mettre à jour"
5. IMPORTANT: Sauvegardez ce mot de passe!
```

### Étape 5: Créer Vos Premiers Utilisateurs
```
1. Cliquez sur "👥 Utilisateurs" (admin uniquement)
2. Voir la liste actuelle
3. Les utilisateurs créent leurs propres comptes via inscription
   OU vous pouvez les créer manuellement
```

## 📖 Scénario d'Utilisation Type

### Jour 1: Configuration Initiale

```
1. Initialiser la BD (étape 2 ci-dessus)
2. Connectez-vous en tant qu'admin
3. Changez le mot de passe admin
4. Attendez que les utilisateurs créent leurs comptes
5. Validez les comptes si nécessaire
```

### Jour 2: Ajouter des Machines

```
1. Connectez-vous en tant qu'admin ou manager
2. Cliquez sur "🖥️ Machines"
3. Cliquez sur "+ Ajouter Machine"
4. Remplissez les informations:
   - Nom: [ex: PC-BUREAU-01]
   - Type: [serveur/poste_travail/imprimante/etc]
   - Modèle: [ex: HP ProDesk 400]
   - Numéro de série: [ex: ABC123DEF]
   - Localisation: [ex: Bureau 2ème étage]
   - Adresse IP: [ex: 192.168.1.100]
   - Adresse MAC: [ex: 00:11:22:33:44:55]
5. Cliquez sur "Ajouter Machine"
```

### Jour 3: Assigner des Machines

```
1. Cliquez sur "🖥️ Machines"
2. Cliquez sur "Éditer" pour une machine
3. Dans le champ "Assigné à", sélectionnez un utilisateur
4. Cliquez sur "Mettre à jour"
5. L'utilisateur verra maintenant sa machine assignée
```

### Jour 4: Enregistrer une Maintenance

```
1. Cliquez sur "🔧 Maintenance"
2. Cliquez sur "+ Ajouter Maintenance"
3. Remplissez les informations:
   - Machine: [sélectionnez une machine]
   - Type: [préventive/corrective/remplacement pièce]
   - Description: [détails de l'intervention]
   - Coût: [montant dépensé]
   - Date d'exécution: [date de l'intervention]
   - Prochaine maintenance: [date prévue]
4. Cliquez sur "Ajouter Maintenance"
```

### Jour 5: Consulter les Rapports

```
1. Cliquez sur "📈 Rapports" (admin uniquement)
2. Consultez:
   - Statistiques globales
   - Machines par type
   - Machines par statut
   - Utilisateurs actifs
   - Maintenances par mois
3. Cliquez sur "🖨️ Imprimer" pour générer un PDF
```

## 🔐 Sécurité: Points Importants

### Mots de Passe
```
✓ Minimum 8 caractères
✓ Majuscules, minuscules, chiffres
✓ Pas d'informations personnelles
✗ Ne pas partager les mots de passe
✗ Ne pas les stocker en texte brut
```

### Comptes Utilisateur
```
✓ Un compte = une personne
✓ Changer le MDP régulièrement
✓ Désactiver les comptes inutilisés
✓ Vérifier les activités dans l'historique
```

### Données Sensibles
```
✓ Les adresses IP sont utilisées pour l'audit
✓ Les actions sont tracées (activity_logs)
✓ Les rapports sont générés pour la conformité
✓ Les coûts sont enregistrés précisément
```

## 🛠️ Dépannage Rapide

### La page login.php affiche une erreur

**Symptôme**: "Erreur de connexion"

**Solution**:
1. Vérifiez que MySQL est démarré
2. Visitez http://localhost/ins/init_db.php
3. Si aucun message, vérifiez config.php

### La base de données n'existe pas

**Symptôme**: "Unknown database 'basedins'"

**Solution**:
1. Accédez à: http://localhost/phpmyadmin
2. Vérifiez que MySQL est activé
3. Allez à: http://localhost/ins/init_db.php
4. Attendez le message de succès

### Je ne peux pas me connecter

**Symptôme**: "Identifiants invalides"

**Solution**:
1. Vérifiez que vous utilisez: admin / Admin@123
2. Assurez-vous que le compte admin existe
3. Visitez: http://localhost/phpmyadmin
4. Cliquez sur basedins → users
5. Cherchez l'utilisateur admin
6. Si absent, réexécutez init_db.php

### Les machines ne s'affichent pas

**Symptôme**: Liste vide

**Solution**:
1. Vérifiez votre rôle (admin peut voir toutes)
2. En tant qu'utilisateur, vous voyez seulement les vôtres
3. Connectez-vous en admin pour tout voir
4. Ajoutez des machines via "+ Ajouter Machine"

## 📞 Commandes Utiles

### Terminal/Invite de Commande

```bash
# Accéder au dossier XAMPP
cd C:\xampp

# Voir le statut des services
xampp-control.exe

# Accéder à MySQL depuis cmd
mysql -u root -p
# (pas de mot de passe par défaut, appuyez sur Entrée)

# Sauvegarder la base de données
mysqldump -u root basedins > backup_ins.sql

# Restaurer la base de données
mysql -u root basedins < backup_ins.sql
```

## 🔗 URLs Utiles

| Page | URL |
|---|---|
| Accueil | http://localhost/ins |
| Connexion | http://localhost/ins/login.php |
| Inscription | http://localhost/ins/login.php (onglet) |
| Dashboard | http://localhost/ins/dashboard.php |
| Machines | http://localhost/ins/machines.php |
| Maintenance | http://localhost/ins/maintenance.php |
| Utilisateurs | http://localhost/ins/users.php |
| Profil | http://localhost/ins/profile.php |
| Rapports | http://localhost/ins/reports.php |
| PHPMyAdmin | http://localhost/phpmyadmin |

## 💾 Fichiers Importants

```
config.php              → Configuration connexion BD
init_db.php             → Initialisation + création tables
login.php               → Authentification
dashboard.php           → Vue principale
machines.php            → Gestion machines
maintenance.php         → Suivi maintenance
users.php               → Gestion utilisateurs
reports.php             → Statistiques
```

## 📋 Checklist de Configuration

```
☐ XAMPP démarré (Apache + MySQL)
☐ Base de données initialisée
☐ Connexion admin testée
☐ Mot de passe admin changé
☐ Premier utilisateur créé
☐ Machine test ajoutée
☐ Maintenance test enregistrée
☐ Rapports consultés
☐ Accès utilisateurs vérifiés
```

## ⚡ Raccourcis Clavier

| Raccourci | Action |
|---|---|
| F5 | Actualiser la page |
| F12 | Ouvrir DevTools (pour déboguer) |
| Ctrl+A | Sélectionner tout |
| Ctrl+C | Copier |
| Ctrl+V | Coller |
| Tab | Aller au champ suivant |
| Shift+Tab | Aller au champ précédent |
| Enter | Valider le formulaire |

## 🎓 Prochaines Étapes

Après avoir maîtrisé les bases:

1. **Explorez les rôles**: Testez chaque rôle (admin, manager, user)
2. **Personnalisez**: Modifiez les textes et couleurs si besoin
3. **Automatisez**: Créez des scripts de maintenance
4. **Sauvegardez**: Établissez une routine de backup
5. **Documentez**: Créez un manuel pour votre équipe
6. **Upgradez**: Ajoutez des fonctionnalités au besoin

## 📞 Besoin d'Aide?

Si vous rencontrez un problème:

1. Consultez la section "Dépannage Rapide" ci-dessus
2. Vérifiez les logs d'erreur PHP
3. Vérifiez que MySQL est bien activé
4. Réinitialisez la base de données si nécessaire

---

**Guide de Démarrage Rapide v1.0**

Bon courage! 🚀
