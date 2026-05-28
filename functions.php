<?php
// ============================================================
// FONCTIONS COMMUNES - INS
// ============================================================

/**
 * Vérifier la session utilisateur et rediriger si non connecté
 */
function check_session() {
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
    
    // Vérifier que les données essentielles de session sont présentes
    if (!isset($_SESSION['username'])) {
        $_SESSION['username'] = '';
    }
    if (!isset($_SESSION['full_name'])) {
        $_SESSION['full_name'] = 'Utilisateur';
    }
    if (!isset($_SESSION['role'])) {
        $_SESSION['role'] = 'user';
    }
}

/**
 * Rediriger vers une page
 */
function redirect($page) {
    header("Location: $page");
    exit();
}

/**
 * Hacher un mot de passe
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Vérifier un mot de passe
 * Gère BCRYPT et texte brut pour compatibilité
 */
function verify_password($password, $hash) {
    // D'abord essayer BCRYPT
    if (substr($hash, 0, 4) === '$2y$' || substr($hash, 0, 4) === '$2a$' || substr($hash, 0, 4) === '$2b$') {
        return password_verify($password, $hash);
    } 
    // Sinon comparer en texte brut
    else {
        return ($password === $hash);
    }
}

/**
 * Nettoyer les entrées pour prévenir XSS (affichage uniquement, pas SQL)
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Valider une adresse email
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Valider une adresse IP
 */
function validate_ip($ip) {
    return filter_var($ip, FILTER_VALIDATE_IP);
}

/**
 * Valider une adresse MAC
 */
function validate_mac($mac) {
    return preg_match('/^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$/', $mac) === 1;
}

/**
 * Formater une date
 */
function format_date($date) {
    if (empty($date) || $date === '0000-00-00') {
        return '-';
    }
    return date('d/m/Y', strtotime($date));
}

/**
 * Formater une date avec heure
 */
function format_datetime($datetime) {
    if (empty($datetime) || $datetime === '0000-00-00 00:00:00') {
        return '-';
    }
    return date('d/m/Y H:i', strtotime($datetime));
}

/**
 * Obtenir le statut avec couleur
 */
function get_status_badge($status) {
    $colors = [
        'actif' => ['bg' => '#4caf50', 'text' => 'Actif'],
        'inactif' => ['bg' => '#f44336', 'text' => 'Inactif'],
        'maintenance' => ['bg' => '#ff9800', 'text' => 'Maintenance'],
        'retraite' => ['bg' => '#9e9e9e', 'text' => 'Retraite'],
    ];
    
    if (isset($colors[$status])) {
        return '<span style="background-color: ' . $colors[$status]['bg'] . '; color: white; padding: 5px 10px; border-radius: 3px; font-size: 12px;">' . $colors[$status]['text'] . '</span>';
    }
    return sanitize($status);
}

/**
 * Enregistrer une activité
 */
function log_activity($conn, $user_id, $action, $machine_id = null) {
    $ip = $_SERVER['REMOTE_ADDR'];
    $user_agent = $conn->real_escape_string($_SERVER['HTTP_USER_AGENT']);
    
    $machine_id_sql = $machine_id ? $machine_id : 'NULL';
    
    $sql = "INSERT INTO activity_logs (user_id, action, machine_id, ip_address, user_agent) 
            VALUES ($user_id, '" . $conn->real_escape_string($action) . "', $machine_id_sql, '$ip', '$user_agent')";
    
    return $conn->query($sql);
}

/**
 * Obtenir le rôle formaté
 */
function get_role_label($role) {
    $roles = [
        'admin' => 'Administrateur',
        'manager' => 'Gestionnaire',
        'user' => 'Utilisateur',
    ];
    return $roles[$role] ?? sanitize($role);
}

/**
 * Obtenir le type de machine formaté
 */
function get_machine_type_label($type) {
    $types = [
        'serveur' => 'Serveur',
        'poste_travail' => 'Poste de travail',
        'imprimante' => 'Imprimante',
        'scanner' => 'Scanner',
        'autre' => 'Autre',
    ];
    return $types[$type] ?? sanitize($type);
}

/**
 * Obtenir le type de maintenance formaté
 */
function get_maintenance_type_label($type) {
    $types = [
        'preventif' => 'Préventive',
        'correctif' => 'Corrective',
        'remplacement_piece' => 'Remplacement pièce',
    ];
    return $types[$type] ?? sanitize($type);
}

?>
