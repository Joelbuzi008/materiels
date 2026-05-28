<?php
include 'config.php';
check_session();

$action = $_GET['action'] ?? 'list';
$error = '';
$success = '';

// Traiter les actions POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_machine'])) {
        $name = $conn->real_escape_string($_POST['names']);
        $model = $conn->real_escape_string($_POST['model'] ?? '');
        $serial = $conn->real_escape_string($_POST['serial_number'] ?? '');
        $type = $conn->real_escape_string($_POST['type'] ?? 'poste_travail');
        $location = $conn->real_escape_string($_POST['location'] ?? '');
        $assigned_user_id = !empty($_POST['assigned_user_id']) ? (int)$_POST['assigned_user_id'] : NULL;
        $purchase_date = !empty($_POST['purchase_date']) ? $conn->real_escape_string($_POST['purchase_date']) : NULL;
        $warranty_expiry = !empty($_POST['warranty_expiry']) ? $conn->real_escape_string($_POST['warranty_expiry']) : NULL;
        $ip_address = $conn->real_escape_string($_POST['ip_address'] ?? '');
        $mac_address = $conn->real_escape_string($_POST['mac_address'] ?? '');
        $notes = $conn->real_escape_string($_POST['notes'] ?? '');
        
        $sql = "INSERT INTO materiels (name, model, serial_number, type, location, assigned_user_id, purchase_date, warranty_expiry, ip_address, mac_address, notes, status) 
                VALUES ('$name', '$model', '$serial', '$type', '$location', " . ($assigned_user_id ? $assigned_user_id : 'NULL') . ", " . ($purchase_date ? "'$purchase_date'" : 'NULL') . ", " . ($warranty_expiry ? "'$warranty_expiry'" : 'NULL') . ", '$ip_address', '$mac_address', '$notes', 'actif')";
        
        if ($conn->query($sql) === TRUE) {
            $machine_id = $conn->insert_id;
            log_activity($conn, $_SESSION['user_id'], 'Ajout machine', $machine_id);
            $success = 'Machine ajoutée avec succès!';
            $action = 'list';
        } else {
            $error = 'Erreur: ' . htmlspecialchars($conn->error);
        }
    } elseif (isset($_POST['update_machine'])) {
        $machine_id = (int)$_POST['machine_id'];
        $name = $conn->real_escape_string($_POST['names']);
        $model = $conn->real_escape_string($_POST['model'] ?? '');
        $serial = $conn->real_escape_string($_POST['serial_number'] ?? '');
        $type = $conn->real_escape_string($_POST['type'] ?? 'poste_travail');
        $location = $conn->real_escape_string($_POST['location'] ?? '');
        $assigned_user_id = !empty($_POST['assigned_user_id']) ? (int)$_POST['assigned_user_id'] : NULL;
        $purchase_date = !empty($_POST['purchase_date']) ? $conn->real_escape_string($_POST['purchase_date']) : NULL;
        $warranty_expiry = !empty($_POST['warranty_expiry']) ? $conn->real_escape_string($_POST['warranty_expiry']) : NULL;
        $ip_address = $conn->real_escape_string($_POST['ip_address'] ?? '');
        $mac_address = $conn->real_escape_string($_POST['mac_address'] ?? '');
        $notes = $conn->real_escape_string($_POST['notes'] ?? '');
        $status = $conn->real_escape_string($_POST['status'] ?? 'actif');
        
        $sql = "UPDATE materiels SET name='$name', model='$model', serial_number='$serial', type='$type', location='$location', assigned_user_id=" . ($assigned_user_id ? $assigned_user_id : 'NULL') . ", purchase_date=" . ($purchase_date ? "'$purchase_date'" : 'NULL') . ", warranty_expiry=" . ($warranty_expiry ? "'$warranty_expiry'" : 'NULL') . ", ip_address='$ip_address', mac_address='$mac_address', notes='$notes', status='$status', updated_at=CURRENT_TIMESTAMP
                WHERE id=$machine_id";
        
        if ($conn->query($sql) === TRUE) {
            log_activity($conn, $_SESSION['user_id'], 'Modification machine', $machine_id);
            $success = 'Machine mise à jour avec succès!';
            $action = 'list';
        } else {
            $error = 'Erreur: ' . htmlspecialchars($conn->error);
        }
    } elseif (isset($_POST['delete_machine'])) {
        $machine_id = (int)$_POST['machine_id'];
        $sql = "DELETE FROM materiels WHERE id=$machine_id";
        
        if ($conn->query($sql) === TRUE) {
            log_activity($conn, $_SESSION['user_id'], 'Suppression machine', $machine_id);
            $success = 'Machine supprimée avec succès!';
            $action = 'list';
        } else {
            $error = 'Erreur: ' . htmlspecialchars($conn->error);
        }
    }
}

// Récupérer les machines
$sql = "SELECT * FROM materiels ORDER BY created_at DESC";
$machines = $conn->query($sql);

if (!$machines) {
    $error = 'Erreur base de données: ' . htmlspecialchars($conn->error);
    $machines = null;
}

// Récupérer les utilisateurs disponibles
$users_result = $conn->query("SELECT id, full_name FROM users WHERE is_active = 1 ORDER BY full_name");

// Récupérer les machines récemment ajoutées
$recent_machines = $conn->query("SELECT id, name, type, status, location, created_at FROM materiels ORDER BY created_at DESC LIMIT 5");

$machine_detail = null;
if (($action === 'edit' || $action === 'view') && isset($_GET['id'])) {
    $machine_id = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM materiels WHERE id=$machine_id");
    if ($result) {
        $machine_detail = $result->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Machines - INS</title>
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
        
        .btn-danger {
            background: #f44336;
            color: white;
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
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            max-width: 800px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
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
        
        .badge-actif {
            background: #e8f5e9;
            color: #2e7d32;
        }
        
        .badge-maintenance {
            background: #fff3e0;
            color: #e65100;
        }
        
        .badge-inactif {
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
        
        .recent-machines {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .machine-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #667eea;
        }
        
        .machine-card h3 {
            margin-bottom: 10px;
            color: #667eea;
        }
        
        .machine-card p {
            margin-bottom: 8px;
            font-size: 14px;
            color: #666;
        }
        
        .machine-card .badge {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>🖥️ INS</h2>
        <nav>
            <a href="dashboard.php">📊 Tableau de Bord</a>
            <a href="machines.php" class="active">🖥️ Machines</a>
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
                <h1>Gestion des Machines</h1>
                <a href="machines.php?action=add" class="btn btn-primary">+ Ajouter Machine</a>
            </div>
            
            <!-- Machines récemment ajoutées -->
            <?php if ($recent_machines && $recent_machines->num_rows > 0): ?>
                <h2 style="margin-bottom: 20px; margin-top: 30px;">Machines Récemment Ajoutées</h2>
                <div class="recent-machines">
                    <?php while ($recent = $recent_machines->fetch_assoc()): ?>
                        <div class="machine-card">
                            <h3><?php echo htmlspecialchars($recent['name']); ?></h3>
                            <p><strong>Type:</strong> <?php echo htmlspecialchars($recent['type']); ?></p>
                            <p><strong>Localisation:</strong> <?php echo htmlspecialchars($recent['location'] ?? '-'); ?></p>
                            <p><strong>Ajoutée:</strong> <?php echo date('d/m/Y', strtotime($recent['created_at'])); ?></p>
                            <span class="badge badge-<?php echo htmlspecialchars($recent['status']); ?>">
                                <?php echo htmlspecialchars($recent['status']); ?>
                            </span>
                            <a href="machines.php?action=view&id=<?php echo $recent['id']; ?>" class="action-btn" style="margin-top: 10px; display: inline-block;">Voir</a>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
            
            <h2 style="margin-bottom: 20px; margin-top: 30px;">Toutes les Machines</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Marque/Modèle</th>
                            <th>Série</th>
                            <th>Type</th>
                            <th>Localisation</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($machines && $machines->num_rows > 0): ?>
                            <?php while ($machine = $machines->fetch_assoc()): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($machine['name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($machine['model'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($machine['serial_number'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($machine['type']); ?></td>
                                    <td><?php echo htmlspecialchars($machine['location'] ?? '-'); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo htmlspecialchars($machine['status']); ?>">
                                            <?php echo htmlspecialchars($machine['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="machines.php?action=view&id=<?php echo $machine['id']; ?>" class="action-btn">Voir</a>
                                        <a href="machines.php?action=edit&id=<?php echo $machine['id']; ?>" class="action-btn">Éditer</a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr?')">
                                            <input type="hidden" name="machine_id" value="<?php echo $machine['id']; ?>">
                                            <button type="submit" name="delete_machine" class="action-btn delete">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" style="text-align: center; padding: 20px;">Aucune machine enregistrée</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
        <?php elseif ($action === 'add'): ?>
            <div class="header">
                <h1>Ajouter une Machine</h1>
                <a href="machines.php" class="btn btn-secondary">← Retour</a>
            </div>
            
            <div class="form-container">
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Nom de la Machine *</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="model">Marque/Modèle</label>
                            <input type="text" id="model" name="model">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="serial_number">Numéro de Série</label>
                            <input type="text" id="serial_number" name="serial_number">
                        </div>
                        <div class="form-group">
                            <label for="type">Type *</label>
                            <select id="type" name="type" required>
                                <option value="">-- Sélectionner --</option>
                                <option value="poste_travail">Poste de Travail</option>
                                <option value="serveur">Serveur</option>
                                <option value="imprimante">Imprimante</option>
                                <option value="scanner">Scanner</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="location">Localisation</label>
                            <input type="text" id="location" name="location">
                        </div>
                        <div class="form-group">
                            <label for="assigned_user_id">Assigné à</label>
                            <select id="assigned_user_id" name="assigned_user_id">
                                <option value="">-- Non assigné --</option>
                                <?php 
                                if ($users_result && $users_result->num_rows > 0) {
                                    while ($user = $users_result->fetch_assoc()): 
                                ?>
                                    <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['full_name']); ?></option>
                                <?php 
                                    endwhile;
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="purchase_date">Date d'Achat</label>
                            <input type="date" id="purchase_date" name="purchase_date">
                        </div>
                        <div class="form-group">
                            <label for="warranty_expiry">Date Fin Garantie</label>
                            <input type="date" id="warranty_expiry" name="warranty_expiry">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="ip_address">Adresse IP</label>
                            <input type="text" id="ip_address" name="ip_address" placeholder="192.168.1.100">
                        </div>
                        <div class="form-group">
                            <label for="mac_address">Adresse MAC</label>
                            <input type="text" id="mac_address" name="mac_address" placeholder="00:11:22:33:44:55">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes"></textarea>
                    </div>
                    
                    <button type="submit" name="add_machine" class="btn btn-success">Ajouter Machine</button>
                </form>
            </div>
            
        <?php elseif (($action === 'edit' || $action === 'view') && $machine_detail): ?>
            <div class="header">
                <h1><?php echo $action === 'view' ? 'Détails' : 'Éditer'; ?> - <?php echo htmlspecialchars($machine_detail['name']); ?></h1>
                <a href="machines.php" class="btn btn-secondary">← Retour</a>
            </div>
            
            <?php if ($action === 'view'): ?>
                <div class="form-container">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nom</label>
                            <input type="text" value="<?php echo htmlspecialchars($machine_detail['name']); ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label>Marque/Modèle</label>
                            <input type="text" value="<?php echo htmlspecialchars($machine_detail['model'] ?? '-'); ?>" disabled>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Numéro de Série</label>
                            <input type="text" value="<?php echo htmlspecialchars($machine_detail['serial_number'] ?? '-'); ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label>Type</label>
                            <input type="text" value="<?php echo htmlspecialchars($machine_detail['type']); ?>" disabled>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Localisation</label>
                            <input type="text" value="<?php echo htmlspecialchars($machine_detail['location'] ?? '-'); ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label>Statut</label>
                            <input type="text" value="<?php echo htmlspecialchars($machine_detail['status']); ?>" disabled>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Adresse IP</label>
                            <input type="text" value="<?php echo htmlspecialchars($machine_detail['ip_address'] ?? '-'); ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label>Adresse MAC</label>
                            <input type="text" value="<?php echo htmlspecialchars($machine_detail['mac_address'] ?? '-'); ?>" disabled>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Notes</label>
                        <textarea disabled><?php echo htmlspecialchars($machine_detail['notes'] ?? '-'); ?></textarea>
                    </div>
                    
                    <a href="machines.php?action=edit&id=<?php echo $machine_detail['id']; ?>" class="btn btn-primary">Éditer</a>
                </div>
            <?php else: ?>
                <div class="form-container">
                    <form method="POST">
                        <input type="hidden" name="machine_id" value="<?php echo $machine_detail['id']; ?>">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Nom *</label>
                                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($machine_detail['name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="model">Marque/Modèle</label>
                                <input type="text" id="model" name="model" value="<?php echo htmlspecialchars($machine_detail['model'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="serial_number">Numéro de Série</label>
                                <input type="text" id="serial_number" name="serial_number" value="<?php echo htmlspecialchars($machine_detail['serial_number'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="type">Type *</label>
                                <select id="type" name="type" required>
                                    <option value="poste_travail" <?php if ($machine_detail['type'] === 'poste_travail') echo 'selected'; ?>>Poste de Travail</option>
                                    <option value="serveur" <?php if ($machine_detail['type'] === 'serveur') echo 'selected'; ?>>Serveur</option>
                                    <option value="imprimante" <?php if ($machine_detail['type'] === 'imprimante') echo 'selected'; ?>>Imprimante</option>
                                    <option value="scanner" <?php if ($machine_detail['type'] === 'scanner') echo 'selected'; ?>>Scanner</option>
                                    <option value="autre" <?php if ($machine_detail['type'] === 'autre') echo 'selected'; ?>>Autre</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="status">Statut *</label>
                                <select id="status" name="status" required>
                                    <option value="actif" <?php if ($machine_detail['status'] === 'actif') echo 'selected'; ?>>Actif</option>
                                    <option value="inactif" <?php if ($machine_detail['status'] === 'inactif') echo 'selected'; ?>>Inactif</option>
                                    <option value="maintenance" <?php if ($machine_detail['status'] === 'maintenance') echo 'selected'; ?>>Maintenance</option>
                                    <option value="retraite" <?php if ($machine_detail['status'] === 'retraite') echo 'selected'; ?>>Retraité</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="location">Localisation</label>
                                <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($machine_detail['location'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="assigned_user_id">Assigné à</label>
                                <select id="assigned_user_id" name="assigned_user_id">
                                    <option value="">-- Non assigné --</option>
                                    <?php 
                                    $users_result->data_seek(0);
                                    if ($users_result && $users_result->num_rows > 0) {
                                        while ($user = $users_result->fetch_assoc()): 
                                    ?>
                                        <option value="<?php echo $user['id']; ?>" <?php if ($machine_detail['assigned_user_id'] === $user['id']) echo 'selected'; ?>><?php echo htmlspecialchars($user['full_name']); ?></option>
                                    <?php 
                                        endwhile;
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="purchase_date">Date d'Achat</label>
                                <input type="date" id="purchase_date" name="purchase_date" value="<?php echo htmlspecialchars($machine_detail['purchase_date'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="warranty_expiry">Date Fin Garantie</label>
                                <input type="date" id="warranty_expiry" name="warranty_expiry" value="<?php echo htmlspecialchars($machine_detail['warranty_expiry'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="ip_address">Adresse IP</label>
                                <input type="text" id="ip_address" name="ip_address" value="<?php echo htmlspecialchars($machine_detail['ip_address'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="mac_address">Adresse MAC</label>
                                <input type="text" id="mac_address" name="mac_address" value="<?php echo htmlspecialchars($machine_detail['mac_address'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea id="notes" name="notes"><?php echo htmlspecialchars($machine_detail['notes'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" name="update_machine" class="btn btn-success">Mettre à jour</button>
                    </form>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
