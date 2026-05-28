<?php
// Test de connexion avec votre structure users
echo "<h1>🔐 Test de Connexion</h1>";

$conn = new mysqli('localhost', 'root', '', 'basedins');

if ($conn->connect_error) {
    die("❌ Erreur: " . $conn->connect_error);
}

echo "<h2>1. Vérifier la structure de la table users</h2>";
$result = $conn->query("DESCRIBE users");
echo "<pre>";
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
echo "</pre>";

echo "<h2>2. Vérifier les utilisateurs existants</h2>";
$users = $conn->query("SELECT id_user, username FROM users");
if ($users && $users->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Username</th></tr>";
    while ($user = $users->fetch_assoc()) {
        echo "<tr><td>" . $user['id_user'] . "</td><td>" . $user['username'] . "</td></tr>";
    }
    echo "</table>";
} else {
    echo "❌ Aucun utilisateur trouvé";
}

echo "<h2>3. Test de authentification</h2>";
echo "<form method='POST' style='padding: 20px; border: 1px solid #ccc;'>";
echo "<label>Username: <input type='text' name='username' placeholder='admin'></label><br><br>";
echo "<label>Password: <input type='password' name='password' placeholder='votre mot de passe'></label><br><br>";
echo "<button type='submit'>Tester</button>";
echo "</form>";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    
    $sql = "SELECT id_user, username, password_user FROM users WHERE username = '$username'";
    $result = $conn->query($sql);
    
    echo "<h3>Résultat du test:</h3>";
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo "✅ Utilisateur trouvé!<br>";
        echo "ID: " . $user['id_user'] . "<br>";
        echo "Username: " . $user['username'] . "<br>";
        echo "Hash du mot de passe: " . substr($user['password_user'], 0, 30) . "...<br>";
        
        // Test du mot de passe
        if (password_verify($password, $user['password_user'])) {
            echo "<div style='color: green; background: #e8f5e9; padding: 10px;'>";
            echo "✅ <strong>MOT DE PASSE CORRECT!</strong><br>";
            echo "Vous pouvez vous connecter à: <a href='login.php'>login.php</a>";
            echo "</div>";
        } else {
            echo "<div style='color: red; background: #ffebee; padding: 10px;'>";
            echo "❌ Mot de passe incorrect";
            echo "</div>";
        }
    } else {
        echo "❌ Utilisateur non trouvé";
    }
}

$conn->close();
?>
