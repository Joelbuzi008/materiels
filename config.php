<?php
// Configuration de la base de données - INS Gestion des Machines
// ============================================================

// Définir le fuseau horaire avant toute opération
date_default_timezone_set('Europe/Paris');

// Démarrer la session AVANT tout output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuration base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'basedins');

// Variables globales pour la connexion
$conn = null;
$db_error = null;

// Créer la connexion
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    // Vérifier la connexion
    if ($conn->connect_error) {
        throw new Exception("Erreur de connexion: " . $conn->connect_error);
    }
    
    // Définir le charset UTF-8
    $conn->set_charset("utf8mb4");
    
    // Sélectionner la base de données
    if (!$conn->select_db(DB_NAME)) {
        // Si la base n'existe pas, la créer
        $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
        if ($conn->query($sql)) {
            $conn->select_db(DB_NAME);
        } else {
            throw new Exception("Impossible de créer la base de données");
        }
    }
    
} catch (Exception $e) {
    $db_error = $e->getMessage();
    // Ne pas afficher l'erreur directement pour des raisons de sécurité
}

// Inclure les fonctions communes
include 'functions.php';

// ============================================================
// NOTE: Tables existantes avec structure simplifiée
// Structure: users(id, username, password, email, full_name, role, is_active)
// ============================================================
// Pas de création auto - utiliser votre structure existante

// ============================================================
// Fonctions utilitaires locales (affichage)
// ============================================================

/**
 * Afficher un message d'erreur sécurisé
 */
function show_error($message) {
    return "<div class='alert alert-error'>⚠️ " . htmlspecialchars($message) . "</div>";
}

/**
 * Afficher un message de succès
 */
function show_success($message) {
    return "<div class='alert alert-success'>✅ " . htmlspecialchars($message) . "</div>";
}

?>
