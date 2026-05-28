<?php
// Fichier de diagnostic - test_diagnostic.php

echo "<h1>🔍 Diagnostic de l'Application INS</h1>";

// 1. Vérifier la version PHP
echo "<h2>1. Version PHP</h2>";
echo "PHP: " . phpversion() . "<br>";
echo "Serveur: " . $_SERVER['SERVER_SOFTWARE'] . "<br><br>";

// 2. Vérifier les extensions
echo "<h2>2. Extensions Chargées</h2>";
echo "MySQLi: " . (extension_loaded('mysqli') ? '✅ OK' : '❌ KO') . "<br>";
echo "PDO: " . (extension_loaded('pdo') ? '✅ OK' : '❌ KO') . "<br>";
echo "JSON: " . (extension_loaded('json') ? '✅ OK' : '❌ KO') . "<br><br>";

// 3. Vérifier la connexion MySQL
echo "<h2>3. Connexion MySQL</h2>";
$conn = new mysqli("localhost", "root", "");
if ($conn->connect_error) {
    echo "❌ Erreur connexion: " . $conn->connect_error . "<br>";
} else {
    echo "✅ Connexion réussie<br>";
    
    // Vérifier la base de données
    if ($conn->select_db('basedins')) {
        echo "✅ Base de données 'basedins' trouvée<br>";
        
        // Vérifier les tables
        $result = $conn->query("SHOW TABLES");
        $count = $result->num_rows;
        echo "✅ Tables trouvées: " . $count . "<br>";
        
        // Lister les tables
        $result->data_seek(0);
        while ($row = $result->fetch_row()) {
            echo "   - " . $row[0] . "<br>";
        }
    } else {
        echo "❌ Base de données 'basedins' NON trouvée<br>";
    }
    
    $conn->close();
}

echo "<br><h2>4. Fichiers PHP</h2>";
$files = ['config.php', 'login.php', 'dashboard.php', 'machines.php', 'maintenance.php', 'users.php', 'profile.php', 'reports.php'];
foreach ($files as $file) {
    $exists = file_exists($file) ? '✅' : '❌';
    echo "$exists $file<br>";
}

echo "<br><h2>5. Sessions</h2>";
echo "Session Status: " . session_status() . " (2=actif)<br>";
echo "Session ID: " . (session_id() ?: '(vide)') . "<br>";

echo "<br><h2>6. Dossiers et Permissions</h2>";
echo "Dossier courant: " . getcwd() . "<br>";
echo "Upload tmp: " . ini_get('upload_tmp_dir') . "<br>";
echo "Session save path: " . ini_get('session.save_path') . "<br>";

echo "<br><hr><h2>✅ Diagnostic Terminé</h2>";
echo "<p><a href='login.php'>← Retour à login.php</a> | ";
echo "<a href='init_db.php'>→ Initialiser BD</a></p>";
?>
