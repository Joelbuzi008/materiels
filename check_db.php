<?php
// Diagnostic complet de la base de données
echo "<h1>🔍 Diagnostic Base de Données</h1>";

// Connexion directe
$conn = new mysqli('localhost', 'root', '', 'basedins');

if ($conn->connect_error) {
    die("<div style='color: red;'><strong>❌ ERREUR CONNEXION:</strong> " . $conn->connect_error . "</div>");
}

echo "<div style='color: green;'><strong>✅ Connexion réussie</strong></div>";

// Vérifier les tables
echo "<h2>📊 Tables existantes:</h2>";
$result = $conn->query("SHOW TABLES");
if ($result->num_rows == 0) {
    echo "<div style='color: orange;'><strong>⚠️ AUCUNE TABLE</strong> - Je vais les créer...</div>";
    
    // Créer les tables
    $tables = [
        "CREATE TABLE users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            username VARCHAR(50) UNIQUE NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            full_name VARCHAR(100) NOT NULL,
            role ENUM('admin', 'manager', 'user') DEFAULT 'user',
            is_active TINYINT DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) CHARACTER SET utf8mb4",
        
        "CREATE TABLE machines (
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
        ) CHARACTER SET utf8mb4",
        
        "CREATE TABLE maintenance_logs (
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
        ) CHARACTER SET utf8mb4",
        
        "CREATE TABLE activity_logs (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NOT NULL,
            action VARCHAR(255),
            machine_id INT,
            ip_address VARCHAR(15),
            user_agent TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id),
            FOREIGN KEY (machine_id) REFERENCES machines(id) ON DELETE SET NULL
        ) CHARACTER SET utf8mb4"
    ];
    
    $created = 0;
    foreach ($tables as $sql) {
        if ($conn->query($sql)) {
            $created++;
        } else {
            echo "<div style='color: red;'>❌ Erreur: " . $conn->error . "</div>";
        }
    }
    
    echo "<div style='color: green;'><strong>✅ $created tables créées</strong></div>";
} else {
    while ($row = $result->fetch_array()) {
        echo "✅ " . $row[0] . "<br>";
    }
}

// Vérifier les utilisateurs
echo "<h2>👥 Utilisateurs:</h2>";
$users = $conn->query("SELECT id, username, email, role FROM users");
if ($users && $users->num_rows > 0) {
    while ($user = $users->fetch_assoc()) {
        echo "✅ " . $user['username'] . " (" . $user['role'] . ")<br>";
    }
} else {
    echo "<div style='color: orange;'><strong>⚠️ AUCUN UTILISATEUR</strong> - Je vais créer l'admin...</div>";
    
    $admin_pass = password_hash('Admin@123', PASSWORD_BCRYPT, ['cost' => 12]);
    $sql = "INSERT INTO users (username, email, password, full_name, role, is_active) 
            VALUES ('admin', 'admin@ins.local', '$admin_pass', 'Administrateur', 'admin', 1)";
    
    if ($conn->query($sql)) {
        echo "<div style='color: green;'><strong>✅ Admin créé:</strong><br>";
        echo "User: <code>admin</code><br>";
        echo "Pass: <code>Admin@123</code></div>";
    } else {
        echo "<div style='color: red;'><strong>❌ Erreur création admin:</strong> " . $conn->error . "</div>";
    }
}

// Résumé
echo "<h2>✅ Base de données prête!</h2>";
echo "<p><a href='login.php' style='background: #4caf50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Aller à la connexion →</a></p>";

$conn->close();
?>
