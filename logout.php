<?php
include 'config.php';

// Enregistrer l'activité de déconnexion
$ip = $_SERVER['REMOTE_ADDR'];
$user_agent = $conn->real_escape_string($_SERVER['HTTP_USER_AGENT']);
if (isset($_SESSION['user_id'])) {
    $conn->query("INSERT INTO activity_logs (user_id, action, ip_address, user_agent) 
                VALUES ({$_SESSION['user_id']}, 'Déconnexion', '$ip', '$user_agent')");
}

// Détruire la session
session_destroy();

// Rediriger vers la page de connexion
header('Location: login.php');
exit();
?>
