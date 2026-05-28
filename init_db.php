<?php
// ============================================================
// INITIALISATION BASE DE DONNÉES - INS
// ============================================================

// Inclure la configuration
include 'config.php';

// Vérifier la connexion à la base de données
if ($db_error) {
    die("❌ <strong>Erreur de connexion à MySQL:</strong><br>" . htmlspecialchars($db_error));
}

if (!$conn) {
    die("❌ <strong>Erreur:</strong> Connexion à la base de données échouée");
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Initialisation Base de Données - INS</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 800px;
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
        h1 { color: #667eea; }
        .success { color: #4caf50; background: #e8f5e9; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .error { color: #f44336; background: #ffebee; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .info { color: #1976d2; background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 10px 0; }
        a { color: #667eea; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🗄️ Initialisation Base de Données INS</h1>
        
        <?php
        // Créer les tables
        $tables = [
            "CREATE TABLE IF NOT EXISTS users (
                id INT PRIMARY KEY AUTO_INCREMENT,
                username VARCHAR(50) UNIQUE NOT NULL,
                email VARCHAR(100) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                full_name VARCHAR(100) NOT NULL,
                role ENUM('admin', 'manager', 'user') DEFAULT 'user',
                is_active TINYINT DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )",
            
            "CREATE TABLE IF NOT EXISTS machines (
                id INT PRIMARY KEY AUTO_INCREMENT,
                name VARCHAR(100) NOT NULL,
                model VARCHAR(100),
                serial_number VARCHAR(100) UNIQUE,
                type ENUM('serveur', 'poste_travail', 'imprimante', 'scanner', 'autre') DEFAULT 'poste_travail',
                status ENUM('actif', 'inactif', 'maintenance', 'retraite') DEFAULT 'actif',
                location VARCHAR(100),
                owner_id INT,
                assigned_user_id INT,
                purchase_date DATE,
                warranty_expiry DATE,
                ip_address VARCHAR(15),
                mac_address VARCHAR(17),
                notes TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (owner_id) REFERENCES users(id),
                FOREIGN KEY (assigned_user_id) REFERENCES users(id)
            )",
            
            "CREATE TABLE IF NOT EXISTS maintenance_logs (
                id INT PRIMARY KEY AUTO_INCREMENT,
                machine_id INT NOT NULL,
                maintenance_type ENUM('preventif', 'correctif', 'remplacement_piece') DEFAULT 'correctif',
                description TEXT,
                performed_by INT,
                cost DECIMAL(10, 2),
                date_performed DATE NOT NULL,
                date_next_maintenance DATE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (machine_id) REFERENCES machines(id) ON DELETE CASCADE,
                FOREIGN KEY (performed_by) REFERENCES users(id)
            )",
            
            "CREATE TABLE IF NOT EXISTS activity_logs (
                id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT NOT NULL,
                action VARCHAR(255),
                machine_id INT,
                ip_address VARCHAR(15),
                user_agent TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id),
                FOREIGN KEY (machine_id) REFERENCES machines(id) ON DELETE SET NULL
            )"
        ];
        
        $created_count = 0;
        $errors = [];
        
        foreach ($tables as $table) {
            if ($conn->query($table) === TRUE) {
                $created_count++;
            } else {
                $errors[] = $conn->error;
            }
        }
        
        if ($created_count > 0) {
            echo "<div class='success'>✅ " . $created_count . " table(s) créée(s)</div>";
        }
        
        if (!empty($errors)) {
            foreach ($errors as $error) {
                echo "<div class='error'>⚠️ " . htmlspecialchars($error) . "</div>";
            }
        }
        
        // Créer un utilisateur admin par défaut
        echo "<h2>Création utilisateur admin...</h2>";
        
        $admin_username = 'admin';
        $admin_email = 'admin@ins.local';
        $admin_password = hash_password('Admin@123');
        $admin_name = 'Administrateur';
        
        $check = $conn->query("SELECT id FROM users WHERE username = 'admin'");
        if ($check && $check->num_rows == 0) {
            $sql = "INSERT INTO users (username, email, password, full_name, role, is_active) 
                    VALUES ('" . $conn->real_escape_string($admin_username) . "', '" . $conn->real_escape_string($admin_email) . "', '" . $conn->real_escape_string($admin_password) . "', '" . $conn->real_escape_string($admin_name) . "', 'admin', 1)";
            if ($conn->query($sql) === TRUE) {
                echo "<div class='success'>✅ Utilisateur admin créé</div>";
                echo "<div class='info'><strong>Identifiants temporaires:</strong><br>";
                echo "Veuillez noter ces identifiants de manière sécurisée, ils ne s'afficheront qu'une seule fois.<br>";
                echo "Utilisateur: <code>admin</code></div>";
            } else {
                echo "<div class='error'>⚠️ Erreur création admin: " . htmlspecialchars($conn->error) . "</div>";
            }
        } else {
            echo "<div class='info'>ℹ️ Utilisateur admin existe déjà</div>";
        }
        
        echo "<h2>Résumé</h2>";
        echo "<div class='success'><strong>✅ Base de données initialisée avec succès!</strong><br>";
        echo "Rendez-vous à: <a href='login.php'>login.php</a></div>";
        
        $conn->close();
        ?>
    </div>
</body>
</html>
