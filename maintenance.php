<?php
include 'config.php';
check_session();

$error = '';
$success = '';

$action = $_GET['action'] ?? 'list';

// Récupérer les machines actives
$machines_list = $conn->query("SELECT id, name FROM machines WHERE status = 'actif' ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_maintenance'])) {
        $machine_id = (int)$_POST['machine_id'];
        $maintenance_type = $conn->real_escape_string($_POST['maintenance_type']);
        $description = $conn->real_escape_string($_POST['description']);
        $cost = (float)($_POST['cost'] ?? 0);
        $date_performed = $conn->real_escape_string($_POST['date_performed']);
        $date_next = $conn->real_escape_string($_POST['date_next_maintenance'] ?? '');
        
        $sql = "INSERT INTO maintenance_logs (machine_id, maintenance_type, description, performed_by, cost, date_performed, date_next_maintenance)
                VALUES ($machine_id, '$maintenance_type', '$description', {$_SESSION['user_id']}, $cost, '$date_performed', " . ($date_next ? "'$date_next'" : "NULL") . ")";
        
        if ($conn->query($sql) === TRUE) {
            // Enregistrer l'activité
            log_activity($conn, $_SESSION['user_id'], 'Ajout maintenance', $machine_id);
            $success = 'Maintenance enregistrée avec succès!';
            $action = 'list';
        } else {
            $error = 'Erreur: ' . htmlspecialchars($conn->error);
        }
    }
}

// Récupérer les maintenances
$role = $_SESSION['role'] ?? 'user';
if ($role === 'admin') {
    $sql = "SELECT m.*, mach.name as machine_name, u.full_name as performed_by_name 
            FROM maintenance_logs m 
            JOIN machines mach ON m.machine_id = mach.id 
            JOIN users u ON m.performed_by = u.id 
            ORDER BY m.date_performed DESC";
} else {
    $user_id = (int)$_SESSION['user_id'];
    $sql = "SELECT m.*, mach.name as machine_name, u.full_name as performed_by_name 
            FROM maintenance_logs m 
            JOIN machines mach ON m.machine_id = mach.id 
            JOIN users u ON m.performed_by = u.id 
            WHERE m.performed_by = $user_id OR mach.assigned_user_id = $user_id
            ORDER BY m.date_performed DESC";
}

$maintenances = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance - INS</title>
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
        
        .sidebar nav a {
            display: block;
            padding: 12px;
            margin-bottom: 5px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .sidebar nav a:hover, .sidebar nav a.active {
            background: rgba(255, 255, 255, 0.2);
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
        
        .btn-success {
            background: #4caf50;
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
        }
        
        .alert-success {
            background: #efe;
            color: #3c3;
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            max-width: 600px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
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
        
        .badge-preventif {
            background: #e8f5e9;
            color: #2e7d32;
        }
        
        .badge-correctif {
            background: #fff3e0;
            color: #e65100;
        }
        
        .badge-remplacement_piece {
            background: #e3f2fd;
            color: #1565c0;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>🖥️ INS</h2>
        <nav>
            <a href="dashboard.php">📊 Tableau de Bord</a>
            <a href="machines.php">🖥️ Machines</a>
            <?php if ((($_SESSION['role'] ?? 'user') === 'admin')): ?>
                <a href="users.php">👥 Utilisateurs</a>
            <?php endif; ?>
            <a href="maintenance.php" class="active">🔧 Maintenance</a>
            <a href="profile.php">⚙️ Mon Profil</a>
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
                <h1>Gestion de la Maintenance</h1>
                <a href="maintenance.php?action=add" class="btn btn-primary">+ Ajouter Maintenance</a>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Machine</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Effectuée par</th>
                            <th>Coût</th>
                            <th>Date</th>
                            <th>Prochaine Maintenance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($maintenances && $maintenances->num_rows > 0): ?>
                            <?php while ($maintenance = $maintenances->fetch_assoc()): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($maintenance['machine_name'] ?? '-'); ?></strong></td>
                                    <td>
                                        <span class="badge badge-<?php echo htmlspecialchars($maintenance['maintenance_type'] ?? 'autre'); ?>">
                                            <?php echo htmlspecialchars($maintenance['maintenance_type'] ?? '-'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars(substr($maintenance['description'] ?? '', 0, 50)); ?></td>
                                    <td><?php echo htmlspecialchars($maintenance['performed_by_name'] ?? '-'); ?></td>
                                    <td><?php echo isset($maintenance['cost']) ? number_format((float)$maintenance['cost'], 2, ',', ' ') : '0,00'; ?> €</td>
                                    <td><?php echo isset($maintenance['date_performed']) ? date('d/m/Y', strtotime($maintenance['date_performed'])) : '-'; ?></td>
                                    <td><?php echo isset($maintenance['date_next_maintenance']) && $maintenance['date_next_maintenance'] ? date('d/m/Y', strtotime($maintenance['date_next_maintenance'])) : '-'; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" style="text-align:center; color:#999;">Aucune maintenance enregistrée</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
        <?php elseif ($action === 'add'): ?>
            <div class="header">
                <h1>Ajouter une Maintenance</h1>
                <a href="maintenance.php" class="btn btn-secondary">← Retour</a>
            </div>
            
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label for="machine_id">Machine *</label>
                        <select id="machine_id" name="machine_id" required>
                            <option value="">-- Sélectionner une machine --</option>
                            <?php 
                            $machines_list->data_seek(0);
                            while ($machine = $machines_list->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $machine['id']; ?>"><?php echo htmlspecialchars($machine['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="maintenance_type">Type de Maintenance *</label>
                        <select id="maintenance_type" name="maintenance_type" required>
                            <option value="preventif">Préventive</option>
                            <option value="correctif">Corrective</option>
                            <option value="remplacement_piece">Remplacement de Pièce</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea id="description" name="description" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="cost">Coût (€)</label>
                        <input type="number" id="cost" name="cost" step="0.01" min="0">
                    </div>
                    
                    <div class="form-group">
                        <label for="date_performed">Date d'Exécution *</label>
                        <input type="date" id="date_performed" name="date_performed" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="date_next_maintenance">Prochaine Maintenance Prévue</label>
                        <input type="date" id="date_next_maintenance" name="date_next_maintenance">
                    </div>
                    
                    <button type="submit" name="add_maintenance" class="btn btn-success">Ajouter Maintenance</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
