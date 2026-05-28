<?php
include 'config.php';
check_session();

$action = $_GET['action'] ?? 'list';
$error = '';
$success = '';

// Traiter les actions POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_materiel'])) {
        $marque = $conn->real_escape_string($_POST['marque']);
        $numero_serie = $conn->real_escape_string($_POST['numero_serie']);
        $etat_actuel = $conn->real_escape_string($_POST['etat_actuel']);
        $id_service = intval($_POST['id_service']);
        
        $sql = "INSERT INTO materiels (marque, numero_serie, etat_actuel, id_service) 
                VALUES ('$marque', '$numero_serie', '$etat_actuel', $id_service)";
        
        if ($conn->query($sql) === TRUE) {
            $machine_id = $conn->insert_id;
            log_activity($conn, $_SESSION['user_id'], 'Ajout matériel', $machine_id);
            $success = 'Matériel ajouté avec succès!';
            $action = 'list';
        } else {
            $error = 'Erreur: ' . htmlspecialchars($conn->error);
        }
    } elseif (isset($_POST['update_materiel'])) {
        $id_materiel = intval($_POST['id_materiel']);
        $marque = $conn->real_escape_string($_POST['marque']);
        $numero_serie = $conn->real_escape_string($_POST['numero_serie']);
        $etat_actuel = $conn->real_escape_string($_POST['etat_actuel']);
        $id_service = intval($_POST['id_service']);
        
        $sql = "UPDATE materiels SET marque='$marque', numero_serie='$numero_serie', etat_actuel='$etat_actuel', id_service=$id_service 
                WHERE id_materiel=$id_materiel";
        
        if ($conn->query($sql) === TRUE) {
            log_activity($conn, $_SESSION['user_id'], 'Modification matériel', $id_materiel);
            $success = 'Matériel mis à jour avec succès!';
            $action = 'list';
        } else {
            $error = 'Erreur: ' . htmlspecialchars($conn->error);
        }
    } elseif (isset($_POST['delete_materiel'])) {
        $id_materiel = intval($_POST['id_materiel']);
        $sql = "DELETE FROM materiels WHERE id_materiel=$id_materiel";
        
        if ($conn->query($sql) === TRUE) {
            log_activity($conn, $_SESSION['user_id'], 'Suppression matériel', $id_materiel);
            $success = 'Matériel supprimé avec succès!';
            $action = 'list';
        } else {
            $error = 'Erreur: ' . htmlspecialchars($conn->error);
        }
    }
}

// Récupérer les matériels avec les informations du service
$sql = "SELECT m.*, s.nom_service, b.libelle_bureau, d.nom_division 
        FROM materiels m 
        LEFT JOIN services s ON m.id_service = s.id_service 
        LEFT JOIN bureaux b ON s.id_bureau = b.id_bureau 
        LEFT JOIN divisions d ON b.id_division = d.id_division 
        ORDER BY m.id_materiel DESC";
$materiels = $conn->query($sql);

if (!$materiels) {
    $error = 'Erreur base de données: ' . htmlspecialchars($conn->error);
    $materiels = null;
}

// Récupérer les services pour le dropdown
$services_result = $conn->query("SELECT s.id_service, s.nom_service, b.libelle_bureau, d.nom_division 
                               FROM services s 
                               LEFT JOIN bureaux b ON s.id_bureau = b.id_bureau 
                               LEFT JOIN divisions d ON b.id_division = d.id_division 
                               ORDER BY d.nom_division, b.libelle_bureau, s.nom_service");

// Récupérer les matériels récemment ajoutés
$recent_materiels = $conn->query("SELECT m.*, s.nom_service, m.etat_actuel 
                                 FROM materiels m 
                                 LEFT JOIN services s ON m.id_service = s.id_service 
                                 ORDER BY m.id_materiel DESC LIMIT 5");

$materiel_detail = null;
if (($action === 'edit' || $action === 'view') && isset($_GET['id'])) {
    $id_materiel = intval($_GET['id']);
    $result = $conn->query("SELECT m.*, s.nom_service FROM materiels m 
                          LEFT JOIN services s ON m.id_service = s.id_service 
                          WHERE m.id_materiel=$id_materiel");
    if ($result) {
        $materiel_detail = $result->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matériels - INS</title>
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
        
        .sidebar nav a, .sidebar nav button {
            display: block;
            padding: 12px;
            margin-bottom: 5px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            background: none;
            text-align: left;
            width: 100%;
        }
        
        .sidebar nav a:hover, .sidebar nav button:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .sidebar nav a.active {
            background: rgba(255, 255, 255, 0.3);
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
        
        .btn-primary:hover {
            background: #764ba2;
        }
        
        .btn-success {
            background: #4caf50;
            color: white;
        }
        
        .btn-success:hover {
            background: #45a049;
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
            border: 1px solid #fcc;
        }
        
        .alert-success {
            background: #efe;
            color: #3c3;
            border: 1px solid #cfc;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            max-width: 600px;
        }
        
        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            margin-bottom: 30px;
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
        
        .badge-Opérationnel {
            background: #e8f5e9;
            color: #2e7d32;
        }
        
        .badge-En\ maintenance {
            background: #fff3e0;
            color: #e65100;
        }
        
        .badge-Hors\ service {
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
            text-decoration: none;
            display: inline-block;
        }
        
        .action-btn:hover {
            background: #764ba2;
        }
        
        .action-btn.delete {
            background: #f44336;
        }
        
        .action-btn.delete:hover {
            background: #d32f2f;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>🖥️ INS</h2>
        <nav>
            <a href="dashboard.php">📊 Tableau de Bord</a>
            <a href="materiels.php" class="active">🖥️ Matériels</a>
            <a href="users.php">👥 Utilisateurs</a>
            <a href="maintenance.php">🔧 Maintenance</a>
            <a href="change_password.php">⚙️ Changer Mot de Passe</a>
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
                <h1>Gestion des Matériels</h1>
                <a href="materiels.php?action=add" class="btn btn-primary">+ Ajouter Matériel</a>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Marque</th>
                            <th>Numéro de Série</th>
                            <th>Service</th>
                            <th>Bureau</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($materiels && $materiels->num_rows > 0): ?>
                            <?php while ($materiel = $materiels->fetch_assoc()): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($materiel['marque']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($materiel['numero_serie'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($materiel['nom_service'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($materiel['libelle_bureau'] ?? '-'); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo htmlspecialchars(str_replace(' ', '\ ', $materiel['etat_actuel'])); ?>">
                                            <?php echo htmlspecialchars($materiel['etat_actuel']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="materiels.php?action=view&id=<?php echo $materiel['id_materiel']; ?>" class="action-btn">Voir</a>
                                        <a href="materiels.php?action=edit&id=<?php echo $materiel['id_materiel']; ?>" class="action-btn">Éditer</a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr?')">
                                            <input type="hidden" name="id_materiel" value="<?php echo $materiel['id_materiel']; ?>">
                                            <button type="submit" name="delete_materiel" class="action-btn delete">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align: center; padding: 20px;">Aucun matériel enregistré</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
        <?php elseif ($action === 'add'): ?>
            <div class="header">
                <h1>Ajouter un Matériel</h1>
                <a href="materiels.php" class="btn btn-secondary">← Retour</a>
            </div>
            
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label for="marque">Marque *</label>
                        <input type="text" id="marque" name="marque" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="numero_serie">Numéro de Série *</label>
                        <input type="text" id="numero_serie" name="numero_serie" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="etat_actuel">État *</label>
                        <select id="etat_actuel" name="etat_actuel" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="Opérationnel">Opérationnel</option>
                            <option value="En maintenance">En maintenance</option>
                            <option value="Hors service">Hors service</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="id_service">Service *</label>
                        <select id="id_service" name="id_service" required>
                            <option value="">-- Sélectionner un service --</option>
                            <?php 
                            if ($services_result && $services_result->num_rows > 0) {
                                while ($service = $services_result->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $service['id_service']; ?>">
                                    <?php echo htmlspecialchars($service['nom_division']); ?> - 
                                    <?php echo htmlspecialchars($service['libelle_bureau']); ?> - 
                                    <?php echo htmlspecialchars($service['nom_service']); ?>
                                </option>
                            <?php 
                                endwhile;
                            }
                            ?>
                        </select>
                    </div>
                    
                    <button type="submit" name="add_materiel" class="btn btn-success">Ajouter Matériel</button>
                </form>
            </div>
            
        <?php elseif (($action === 'edit' || $action === 'view') && $materiel_detail): ?>
            <div class="header">
                <h1><?php echo $action === 'view' ? 'Détails' : 'Éditer'; ?> - <?php echo htmlspecialchars($materiel_detail['marque']); ?></h1>
                <a href="materiels.php" class="btn btn-secondary">← Retour</a>
            </div>
            
            <?php if ($action === 'view'): ?>
                <div class="form-container">
                    <div class="form-group">
                        <label>Marque</label>
                        <input type="text" value="<?php echo htmlspecialchars($materiel_detail['marque']); ?>" disabled>
                    </div>
                    
                    <div class="form-group">
                        <label>Numéro de Série</label>
                        <input type="text" value="<?php echo htmlspecialchars($materiel_detail['numero_serie']); ?>" disabled>
                    </div>
                    
                    <div class="form-group">
                        <label>État</label>
                        <input type="text" value="<?php echo htmlspecialchars($materiel_detail['etat_actuel']); ?>" disabled>
                    </div>
                    
                    <div class="form-group">
                        <label>Service</label>
                        <input type="text" value="<?php echo htmlspecialchars($materiel_detail['nom_service'] ?? '-'); ?>" disabled>
                    </div>
                    
                    <a href="materiels.php?action=edit&id=<?php echo $materiel_detail['id_materiel']; ?>" class="btn btn-primary">Éditer</a>
                </div>
            <?php else: ?>
                <div class="form-container">
                    <form method="POST">
                        <input type="hidden" name="id_materiel" value="<?php echo $materiel_detail['id_materiel']; ?>">
                        
                        <div class="form-group">
                            <label for="marque">Marque *</label>
                            <input type="text" id="marque" name="marque" value="<?php echo htmlspecialchars($materiel_detail['marque']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="numero_serie">Numéro de Série *</label>
                            <input type="text" id="numero_serie" name="numero_serie" value="<?php echo htmlspecialchars($materiel_detail['numero_serie']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="etat_actuel">État *</label>
                            <select id="etat_actuel" name="etat_actuel" required>
                                <option value="Opérationnel" <?php if ($materiel_detail['etat_actuel'] === 'Opérationnel') echo 'selected'; ?>>Opérationnel</option>
                                <option value="En maintenance" <?php if ($materiel_detail['etat_actuel'] === 'En maintenance') echo 'selected'; ?>>En maintenance</option>
                                <option value="Hors service" <?php if ($materiel_detail['etat_actuel'] === 'Hors service') echo 'selected'; ?>>Hors service</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="id_service">Service *</label>
                            <select id="id_service" name="id_service" required>
                                <?php 
                                $services_result->data_seek(0);
                                if ($services_result && $services_result->num_rows > 0) {
                                    while ($service = $services_result->fetch_assoc()): 
                                ?>
                                    <option value="<?php echo $service['id_service']; ?>" 
                                        <?php if ($materiel_detail['id_service'] == $service['id_service']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($service['nom_division']); ?> - 
                                        <?php echo htmlspecialchars($service['libelle_bureau']); ?> - 
                                        <?php echo htmlspecialchars($service['nom_service']); ?>
                                    </option>
                                <?php 
                                    endwhile;
                                }
                                ?>
                            </select>
                        </div>
                        
                        <button type="submit" name="update_materiel" class="btn btn-success">Mettre à jour</button>
                    </form>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
