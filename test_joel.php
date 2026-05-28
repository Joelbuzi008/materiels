<?php
// Test complet avec l'utilisateur joel / 12345Buzi

echo "<h1>🔍 Test Utilisateur Joel</h1>";

$conn = new mysqli('localhost', 'root', '', 'basedins');

if ($conn->connect_error) {
    die("❌ Erreur connexion: " . $conn->connect_error);
}

echo "<h2>1. Récupérer l'utilisateur joel</h2>";

$result = $conn->query("SELECT id_user, username, password_user FROM users WHERE username = 'joel'");

if (!$result || $result->num_rows == 0) {
    die("❌ Utilisateur joel non trouvé!");
}

$user = $result->fetch_assoc();

echo "<pre>";
echo "ID: " . $user['id_user'] . "\n";
echo "Username: " . $user['username'] . "\n";
echo "Password Hash: " . substr($user['password_user'], 0, 50) . "...\n";
echo "Password Length: " . strlen($user['password_user']) . " caractères\n";
echo "Premiers caractères: " . substr($user['password_user'], 0, 10) . "\n";
echo "</pre>";

echo "<h2>2. Analyser le type de hash</h2>";

$hash = $user['password_user'];

if (substr($hash, 0, 4) === '$2y$' || substr($hash, 0, 4) === '$2a$' || substr($hash, 0, 4) === '$2b$') {
    echo "<div style='color: green; background: #e8f5e9; padding: 10px;'>";
    echo "✅ Le mot de passe est hashé en BCRYPT<br>";
    echo "Type: " . substr($hash, 0, 4) . "\n";
    echo "</div>";
    
    // Test avec password_verify
    echo "<h2>3. Test avec password_verify()</h2>";
    
    $test_password = '12345Buzi';
    
    if (password_verify($test_password, $hash)) {
        echo "<div style='color: green; background: #e8f5e9; padding: 10px;'>";
        echo "✅ <strong>MOT DE PASSE CORRECT avec password_verify()!</strong><br>";
        echo "Vous pouvez vous connecter avec:<br>";
        echo "Username: <code>joel</code><br>";
        echo "Password: <code>12345Buzi</code><br>";
        echo "<br><a href='login.php' style='color: white; background: #4caf50; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Aller à la connexion →</a>";
        echo "</div>";
    } else {
        echo "<div style='color: red; background: #ffebee; padding: 10px;'>";
        echo "❌ Mot de passe incorrect avec password_verify()<br>";
        echo "Le mot de passe en texte brut <code>12345Buzi</code> ne correspond pas au hash BCRYPT";
        echo "</div>";
    }
} else {
    echo "<div style='color: orange; background: #fff3e0; padding: 10px;'>";
    echo "⚠️ Le mot de passe n'est PAS hashé en BCRYPT<br>";
    echo "Probablement en texte brut ou autre hash<br>";
    echo "Je vais adapter le code...";
    echo "</div>";
    
    // Tester si c'est du texte brut
    echo "<h2>3. Test texte brut</h2>";
    
    if ($hash === '12345Buzi') {
        echo "<div style='color: green; background: #e8f5e9; padding: 10px;'>";
        echo "✅ <strong>MOT DE PASSE EN TEXTE BRUT!</strong><br>";
        echo "Le mot de passe est stocké en texte brut dans la BD.<br>";
        echo "Je vais adapter login.php pour accepter les mots de passe en texte brut.";
        echo "</div>";
    } else {
        echo "<div style='color: red; background: #ffebee; padding: 10px;'>";
        echo "❌ Le mot de passe n'est ni BCRYPT ni texte brut<br>";
        echo "Hash trouvé: <code>" . htmlspecialchars($hash) . "</code>";
        echo "</div>";
    }
}

$conn->close();
?>
