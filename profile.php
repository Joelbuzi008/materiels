<?php
include 'config.php';
check_session();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        $full_name = $conn->real_escape_string($_POST['full_name']);
        $email = $conn->real_escape_string($_POST['email']);
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        $user_id = (int)$_SESSION['user_id'];
        
        // Vérifier le mot de passe actuel si changement
        if (!empty($new_password)) {
            $result = $conn->query("SELECT password FROM users WHERE id = $user_id");
            
            if (!$result) {
                $error = 'Erreur de base de données: ' . htmlspecialchars($conn->error);
            } else {
                $row = $result->fetch_assoc();
                
                if (!$row || !verify_password($current_password, $row['password'])) {
                    $error = 'Mot de passe actuel incorrect!';
                } elseif (strlen($new_password) < 8) {
                    $error = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
                } elseif ($new_password !== $confirm_password) {
                    $error = 'Les mots de passe ne correspondent pas.';
                } else {
                    $hashed_password = hash_password($new_password);
                    $sql = "UPDATE users SET full_name='$full_name', email='$email', password='$hashed_password' WHERE id = $user_id";
                    $result2 = $conn->query($sql);
                    
                    if ($result2 === TRUE) {
                        $_SESSION['full_name'] = $full_name;
                        $success = 'Profil mis à jour avec succès (mot de passe changé)!';
                    } else {
                        $error = 'Erreur: ' . htmlspecialchars($conn->error);
                    }
                }
            }
        } else {
            $sql = "UPDATE users SET full_name='$full_name', email='$email' WHERE id = $user_id";
            $result2 = $conn->query($sql);
            
            if ($result2 === TRUE) {
                $_SESSION['full_name'] = $full_name;
                $success = 'Profil mis à jour avec succès!';
            } else {
                $error = 'Erreur: ' . htmlspecialchars($conn->error);
            }
        }
    }
}

// Récupérer les informations utilisateur
$user_id = (int)$_SESSION['user_id'];

// Récupérer l'utilisateur
$result = $conn->query("SELECT * FROM users WHERE id = $user_id LIMIT 1");

if (!$result) {
    die("Erreur de base de données: " . htmlspecialchars($conn->error));
}

$user = $result->fetch_assoc();

if (!$user) {
    die("Utilisateur non trouvé.");
}

// Récupérer les activités récentes
$activities = $conn->query("SELECT action, machine_id, created_at FROM activity_logs WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 10");

if (!$activities) {
    $activities = null;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - INS</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #333;
        }
        
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            padding: 20px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 30px;
        }
        
        .sidebar nav a {
            display: block;
            padding: 12px;
            margin-bottom: 5px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .sidebar nav a:hover, .sidebar nav a.active {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }
        
        .header {
            margin-bottom: 30px;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        
        .form-container, .activity-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .form-container h2, .activity-container h2 {
            font-size: 20px;
            margin-bottom: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #764ba2;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-error {
            background: #fee;
            color: #c33;
        }
        
        .alert-success {
            background: #efe;
            color: #3c3;
        }
        
        .activity-list {
            list-style: none;
        }
        
        .activity-list li {
            padding: 10px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }
        
        .activity-list li:last-child {
            border-bottom: none;
        }
        
        .activity-time {
            color: #999;
            font-size: 12px;
        }
        
        @media (max-width: 1024px) {
            .container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>🖥️ INS</h2>
        <nav>
            <a href="dashboard.php">📊 Tableau de Bord</a>
            <a href="machines.php">🖥️ Machines</a>
            <?php if ((($_SESSION['role'] ?? 'user') === 'admin')): ?>
                <a href="users.php">👥 Utilisateurs</a>
            <?php endif; ?>
            <a href="maintenance.php">🔧 Maintenance</a>
            <a href="profile.php" class="active">⚙️ Mon Profil</a>
            <a href="logout.php" style="margin-top: 30px; background: rgba(255, 255, 255, 0.2);">🚪 Déconnexion</a>
        </nav>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Mon Profil</h1>
            <p>Gérez vos informations personnelles et votre sécurité</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="container">
            <div class="form-container">
                <h2>Modifier mon Profil</h2>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="full_name">Nom Complet</label>
                        <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">Nom d'utilisateur</label>
                        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" disabled>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="role">Rôle</label>
                        <input type="text" id="role" name="role" value="<?php echo htmlspecialchars($user['role'] ?? 'user'); ?>" disabled>
                    </div>
                    
                    <hr style="margin: 30px 0;">
                    
                    <h3 style="margin-bottom: 20px;">Changer mon Mot de Passe</h3>
                    
                    <div class="form-group">
                        <label for="current_password">Mot de passe actuel</label>
                        <input type="password" id="current_password" name="current_password">
                    </div>
                    
                    <div class="form-group">
                        <label for="new_password">Nouveau mot de passe</label>
                        <input type="password" id="new_password" name="new_password">
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirmer le mot de passe</label>
                        <input type="password" id="confirm_password" name="confirm_password">
                    </div>
                    
                    <button type="submit" name="update_profile" class="btn btn-primary">Mettre à jour</button>
                </form>
            </div>
            
            <div class="activity-container">
                <h2>Activités Récentes</h2>
                
                <ul class="activity-list">
                    <?php if ($activities && $activities->num_rows > 0): ?>
                        <?php while ($activity = $activities->fetch_assoc()): ?>
                            <li>
                                <strong><?php echo htmlspecialchars($activity['action']); ?></strong>
                                <div class="activity-time"><?php echo date('d/m/Y à H:i', strtotime($activity['created_at'])); ?></div>
                            </li>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <li style="text-align:center; color:#999;">Aucune activité enregistrée</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
