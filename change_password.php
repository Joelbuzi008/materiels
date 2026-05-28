<?php
include 'config.php';
check_session();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Vérifier le mot de passe actuel
        $user_result = $conn->query("SELECT password_user FROM users WHERE id_user=" . intval($_SESSION['user_id']));
        $user = $user_result->fetch_assoc();
        
        if (!verify_password($current_password, $user['password_user'])) {
            $error = 'Mot de passe actuel incorrect.';
        } elseif (strlen($new_password) < 6) {
            $error = 'Le nouveau mot de passe doit contenir au moins 6 caractères.';
        } elseif ($new_password !== $confirm_password) {
            $error = 'Les nouveaux mots de passe ne correspondent pas.';
        } else {
            $hashed_password = hash_password($new_password);
            $sql = "UPDATE users SET password_user='$hashed_password' WHERE id_user=" . intval($_SESSION['user_id']);
            if ($conn->query($sql) === TRUE) {
                $success = 'Mot de passe changé avec succès!';
            } else {
                $error = 'Erreur: ' . $conn->error;
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Changer Mot de Passe - INS</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f7fa;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #667eea;
            margin-bottom: 20px;
        }
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
        .success {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
        label {
            display: block;
            margin: 15px 0 5px 0;
            font-weight: bold;
            color: #333;
        }
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }
        button {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 15px;
            width: 100%;
        }
        button:hover {
            background: #5568d3;
        }
        a {
            color: #667eea;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Changer Mot de Passe</h1>
        
        <?php if ($error): ?>
            <div class="error">⚠️ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success">✅ <?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <label>Mot de passe actuel:</label>
            <input type="password" name="current_password" required>
            
            <label>Nouveau mot de passe:</label>
            <input type="password" name="new_password" required>
            
            <label>Confirmer le nouveau mot de passe:</label>
            <input type="password" name="confirm_password" required>
            
            <button type="submit" name="change_password">Changer le mot de passe</button>
        </form>
        
        <a href="dashboard.php">← Retour au tableau de bord</a>
    </div>
</body>
</html>
