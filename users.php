<?php
include 'config.php';
check_session();

// Gestion des utilisateurs - Utilise les colonnes: id, username, password, full_name, email, role, is_active

$error = '';
$success = '';

$action = $_GET['action'] ?? 'list';

// Récupérer les utilisateurs
$users = $conn->query("SELECT id, username, full_name, email, role FROM users ORDER BY username");

$user_detail = null;
if (($action === 'edit' || $action === 'view') && isset($_GET['id'])) {
    $user_id = (int)$_GET['id'];
    $result = $conn->query("SELECT id, username, full_name, email, role FROM users WHERE id=$user_id");
    if ($result) {
        $user_detail = $result->fetch_assoc();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['change_password'])) {
        $user_id = (int)$_POST['user_id'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if (strlen($new_password) < 6) {
            $error = 'Le mot de passe doit contenir au moins 6 caractères.';
        } elseif ($new_password !== $confirm_password) {
            $error = 'Les mots de passe ne correspondent pas.';
        } else {
            $hashed_password = hash_password($new_password);
            $sql = "UPDATE users SET password='$hashed_password' WHERE id=$user_id";
            if ($conn->query($sql) === TRUE) {
                $success = 'Mot de passe changé avec succès!';
                $action = 'list';
            } else {
                $error = 'Erreur: ' . htmlspecialchars($conn->error);
            }
        }
    } elseif (isset($_POST['add_user'])) {
        $username = $conn->real_escape_string($_POST['username']);
        $password = $_POST['password'];
        
        if (strlen($password) < 6) {
            $error = 'Le mot de passe doit contenir au moins 6 caractères.';
        } else {
            $hashed_password = hash_password($password);
            $sql = "INSERT INTO users (username, password, role, is_active) VALUES ('$username', '$hashed_password', 'user', 1)";
            
            if ($conn->query($sql) === TRUE) {
                $success = 'Utilisateur créé avec succès!';
                $action = 'list';
            } else {
                if ($conn->errno == 1062) {
                    $error = 'Cet utilisateur existe déjà.';
                } else {
                    $error = 'Erreur: ' . htmlspecialchars($conn->error);
                }
            }
        }
    } elseif (isset($_POST['delete_user'])) {
        $user_id = (int)$_POST['user_id'];
        
        if ($user_id == $_SESSION['user_id']) {
            $error = 'Vous ne pouvez pas supprimer votre propre compte!';
        } else {
            $sql = "DELETE FROM users WHERE id=$user_id";
            if ($conn->query($sql) === TRUE) {
                $success = 'Utilisateur supprimé avec succès!';
                $action = 'list';
            } else {
                $error = 'Erreur: ' . htmlspecialchars($conn->error);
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
    <title>Utilisateurs - INS</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .header h1 {
            font-size: 28px;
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
        
        .btn-success {
            background: #4caf50;
            color: white;
        }
        
        .btn-danger {
            background: #f44336;
            color: white;
        }
        
        .btn-secondary {
            background: #999;
            color: white;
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
        
        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #f5f7fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #eee;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        tr:hover {
            background: #f9fafb;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-admin {
            background: #ffebee;
            color: #c62828;
        }
        
        .badge-manager {
            background: #fff3e0;
            color: #e65100;
        }
        
        .badge-user {
            background: #e3f2fd;
            color: #1565c0;
        }
        
        .badge-active {
            background: #e8f5e9;
            color: #2e7d32;
        }
        
        .badge-inactive {
            background: #f3e5f5;
            color: #6a1b9a;
        }
        
        .action-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 3px;
            cursor: pointer;
            margin-right: 5px;
            font-size: 12px;
        }
        
        .action-btn.delete {
            background: #f44336;
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            max-width: 600px;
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
        
        .checkbox-group {
            display: flex;
            align-items: center;
        }
        
        input[type="checkbox"] {
            width: auto;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>🖥️ INS</h2>
        <nav>
            <a href="dashboard.php">📊 Tableau de Bord</a>
            <a href="machines.php">🖥️ Machines</a>
            <a href="users.php" class="active">👥 Utilisateurs</a>
            <a href="reports.php">📈 Rapports</a>
            <a href="logout.php" style="margin-top: 30px; background: rgba(255, 255, 255, 0.2);">🚪 Déconnexion</a>
        </nav>
    </div>
    
    <div class="main-content">
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($action === 'list'): ?>
            <div class="header">
                <h1>Gestion des Utilisateurs</h1>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($user = $users->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['username'] ?? '-'); ?></td>
                                <td>
                                    <a href="users.php?action=view&id=<?php echo (int)($user['id'] ?? 0); ?>" class="action-btn">Voir</a>
                                    <a href="users.php?action=edit&id=<?php echo (int)($user['id'] ?? 0); ?>" class="action-btn">Éditer</a>
                                    <?php if (($user['id'] ?? 0) != $_SESSION['user_id']): ?>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr?')">
                                            <input type="hidden" name="user_id" value="<?php echo (int)($user['id'] ?? 0); ?>">
                                            <button type="submit" name="delete_user" class="action-btn delete">Supprimer</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
        <?php elseif (($action === 'edit' || $action === 'view') && $user_detail): ?>
            <div class="header">
                <h1><?php echo $action === 'view' ? 'Détails' : 'Éditer'; ?> - <?php echo htmlspecialchars($user_detail['username'] ?? 'Utilisateur'); ?></h1>
                <a href="users.php" class="btn btn-secondary">← Retour</a>
            </div>
            
            <div class="form-container">
                <form method="POST">
                    <input type="hidden" name="user_id" value="<?php echo (int)($user_detail['id'] ?? 0); ?>">
                    
                    <div class="form-group">
                        <label for="username">Nom d'utilisateur</label>
                        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user_detail['username'] ?? ''); ?>" disabled>
                    </div>
                    
                    <?php if ($action === 'edit'): ?>
                        <hr style="margin: 30px 0;">
                        <h3>Changer le Mot de Passe</h3>
                        
                        <div class="form-group">
                            <label for="new_password">Nouveau Mot de Passe</label>
                            <input type="password" id="new_password" name="new_password" minlength="6">
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Confirmer le Mot de Passe</label>
                            <input type="password" id="confirm_password" name="confirm_password" minlength="6">
                        </div>
                        
                        <button type="submit" name="change_password" class="btn btn-success">Mettre à jour le Mot de Passe</button>
                    <?php endif; ?>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
