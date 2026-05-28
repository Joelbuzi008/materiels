<?php
// Vérifier la structure de la table users

$conn = new mysqli('localhost', 'root', '', 'basedins');

if ($conn->connect_error) {
    die("❌ Erreur connexion: " . $conn->connect_error);
}

echo "<h1>📋 Structure de la table users</h1>";

$result = $conn->query("DESCRIBE users");

if (!$result) {
    die("❌ La table users n'existe pas ou erreur: " . $conn->error);
}

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Default']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<h2>Données existantes:</h2>";
$data = $conn->query("SELECT * FROM users LIMIT 5");
if ($data && $data->num_rows > 0) {
    echo "<p><strong>" . $data->num_rows . " utilisateurs trouvés</strong></p>";
    while ($row = $data->fetch_assoc()) {
        echo "<pre>";
        print_r($row);
        echo "</pre>";
    }
} else {
    echo "<p>❌ Aucun utilisateur</p>";
}

$conn->close();
?>
