<?php
// Inclure la configuration
include 'config.php';

// Vérifier la connexion BD
if ($db_error || !$conn) {
    die("<h1>Erreur: Impossible de se connecter à la base de données</h1><p>" . htmlspecialchars($db_error ?? 'Erreur inconnue') . "</p><p><a href='test_diagnostic.php'>Cliquez ici pour diagnostiquer</a></p>");
}

$error = '';
$success = '';

// Récupérer les tables de la base de données
$result = $conn->query("SHOW TABLES");
if (!$result || $result->num_rows == 0) {
    // Les tables n'existent pas, rediriger vers l'initialisation
    header('Location: init_db.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['login'])) {
        // Connexion
        $username = $conn->real_escape_string($_POST['username']);
        $password = $_POST['password'];
        
        $sql = "SELECT u.id_user, u.username, u.password_user, u.id_role, r.nom_role 
                FROM users u 
                LEFT JOIN role r ON u.id_role = r.id_role 
                WHERE u.username = '$username'";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (verify_password($password, $user['password_user'])) {
                $_SESSION['user_id'] = $user['id_user'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['nom_role'] ?? 'user';
                
                // Enregistrer l'activité_user
                log_activity($conn, $user['id'], 'Connexion');
                
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Identifiants invalides.';
            }
        } else {
            $error = 'Utilisateur non trouvé.';
        }
    } elseif (isset($_POST['register'])) {
        // Inscription - SIMPLIFIÉ (utiliser le formulaire de login uniquement)
        $error = 'L\'inscription doit être faite par l\'administrateur.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Machines INS - Connexion</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }
        
        .auth-box {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        
        .auth-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .auth-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .auth-header p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .auth-content {
            padding: 30px;
        }
        
        .tab-buttons {
            display: flex;
            margin-bottom: 30px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .tab-buttons button {
            flex: 1;
            padding: 12px;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 16px;
            color: #666;
            font-weight: 500;
            transition: all 0.3s;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
        }
        
        .tab-buttons button.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }
        
        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-error {
            background: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }
        
        .alert-success {
            background: #efe;
            color: #3c3;
            border: 1px solid #cfc;
        }
        
        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        
        .password-strength {
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            margin-top: 5px;
            overflow: hidden;
        }
        
        .password-strength-bar {
            height: 100%;
            width: 0%;
            background: #f44336;
            transition: all 0.3s;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="auth-box">
            <div class="auth-header">
                <h1>🖥️ INS Machines</h1>
                <p>Gestion des Machines Informatiques</p>
            </div>
            
            <div class="auth-content">
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <div class="tab-buttons">
                    <button class="tab-btn active" onclick="switchTab('login')">Connexion</button>
                    <button class="tab-btn" onclick="switchTab('register')">Inscription</button>
                </div>
                
                <!-- Formulaire de Connexion -->
                <form id="login" class="tab-content active" method="POST">
                    <div class="form-group">
                        <label for="login_username">Nom d'utilisateur</label>
                        <input type="text" id="login_username" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="login_password">Mot de passe</label>
                        <input type="password" id="login_password" name="password" required>
                    </div>
                    
                    <button type="submit" name="login" class="btn btn-primary">Se Connecter</button>
                </form>
                
                <!-- Formulaire d'Inscription -->
                <form id="register" class="tab-content" method="POST">
                    <div class="form-group">
                        <label for="register_full_name">Nom Complet</label>
                        <input type="text" id="register_full_name" name="full_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="register_username">Nom d'utilisateur</label>
                        <input type="text" id="register_username" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="register_email">Email</label>
                        <input type="email" id="register_email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="register_password">Mot de passe</label>
                        <input type="password" id="register_password" name="password" required onkeyup="checkPasswordStrength(this.value)">
                        <div class="password-strength">
                            <div class="password-strength-bar" id="strengthBar"></div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="register_confirm_password">Confirmer le mot de passe</label>
                        <input type="password" id="register_confirm_password" name="confirm_password" required>
                    </div>
                    
                    <button type="submit" name="register" class="btn btn-primary">S'Inscrire</button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function switchTab(tab) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
            
            document.getElementById(tab).classList.add('active');
            event.target.classList.add('active');
        }
        
        function checkPasswordStrength(password) {
            let strength = 0;
            const bar = document.getElementById('strengthBar');
            
            if (password.length >= 8) strength += 25;
            if (/[a-z]/.test(password)) strength += 25;
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 25;
            
            bar.style.width = strength + '%';
            bar.style.background = strength <= 25 ? '#f44336' : strength <= 50 ? '#ff9800' : strength <= 75 ? '#ffc107' : '#4caf50';
        }
    </script>
</body>
</html>
