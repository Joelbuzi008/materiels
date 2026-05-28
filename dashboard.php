<?php
include 'config.php';
check_session();

// SIMPLIFIÉ - Pas de rôles dans votre base
// Récupérer l'utilisateur actuel
$user_result = $conn->query("SELECT id, username, full_name FROM users WHERE id = " . intval($_SESSION['user_id']));
$current_user = $user_result ? $user_result->fetch_assoc() : null;

// Récupérer les statistiques de base
$stats = [
    'total_machines' => 0,
    'total_users' => 0
];

$result = $conn->query("SELECT COUNT(*) as count FROM machines");
if ($result) {
    $stats['total_machines'] = $result->fetch_assoc()['count'];
}

$result = $conn->query("SELECT COUNT(*) as count FROM users");
if ($result) {
    $stats['total_users'] = $result->fetch_assoc()['count'];
}

// Récupérer les machines récemment ajoutées
$sql = "SELECT id, name, type, status, location, created_at FROM machines ORDER BY created_at DESC LIMIT 5";
$recent_machines = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - INS Machines</title>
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
            display: flex;
            align-items: center;
            gap: 10px;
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
            font-size: 14px;
        }
        
        .sidebar nav a:hover, .sidebar nav button:hover {
            background: rgba(255, 255, 255, 0.2);
            padding-left: 15px;
        }
        
        .sidebar nav a.active {
            background: rgba(255, 255, 255, 0.3);
            font-weight: 600;
        }
        
        .user-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 12px;
        }
        
        .user-info p {
            margin-bottom: 5px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }
        
        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 28px;
            color: #333;
        }
        
        .logout-btn {
            background: #f44336;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .logout-btn:hover {
            background: #d32f2f;
            transform: translateY(-2px);
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card .number {
            font-size: 32px;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .stat-card .label {
            font-size: 14px;
            color: #666;
        }
        
        .recent-machines {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        
        .recent-machines h2 {
            padding: 20px 30px;
            border-bottom: 1px solid #eee;
            font-size: 18px;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #f5f7fa;
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #eee;
        }
        
        td {
            padding: 15px 20px;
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
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            margin-right: 5px;
            transition: all 0.3s;
        }
        
        .action-btn:hover {
            background: #764ba2;
        }
        
        .btn-add {
            background: #4caf50;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-add:hover {
            background: #45a049;
            transform: translateY(-2px);
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 60px;
            }
            
            .sidebar h2, .sidebar nav a span {
                display: none;
            }
            
            .main-content {
                margin-left: 60px;
            }
            
            .header {
                flex-direction: column;
                gap: 10px;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>🖥️ INS</h2>
        
        <div class="user-info">
            <p><strong><?php echo htmlspecialchars($current_user['username'] ?? 'Utilisateur'); ?></strong></p>
            <p>ID: <?php echo $current_user['id'] ?? 'N/A'; ?></p>
        </div>
        
        <nav>
            <a href="dashboard.php" class="active">📊 Tableau de Bord</a>
            <a href="machines.php">🖥️ Machines</a>
            <a href="users.php">👥 Utilisateurs</a>
            <a href="maintenance.php">🔧 Maintenance</a>
            <a href="change_password.php">⚙️ Changer Mot de Passe</a>
            <a href="logout.php" style="margin-top: 30px; background: rgba(255, 255, 255, 0.2);">🚪 Déconnexion</a>
        </nav>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Tableau de Bord</h1>
            <a href="machines.php?action=add" class="btn-add">+ Ajouter Machine</a>
        </div>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="number"><?php echo $stats['total_machines']; ?></div>
                <div class="label">Machines Total</div>
            </div>
            
            <div class="stat-card">
                <div class="number"><?php echo $stats['total_users']; ?></div>
                <div class="label">Utilisateurs Total</div>
            </div>
        </div>
        
        <div class="recent-machines">
            <h2>Machines Récemment Ajoutées</h2>
            <div class="table-container">
                <?php if ($recent_machines && $recent_machines->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Type</th>
                                <th>Statut</th>
                                <th>Localisation</th>
                                <th>Date Ajout</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($machine = $recent_machines->fetch_assoc()): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($machine['name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($machine['type']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo htmlspecialchars($machine['status']); ?>">
                                            <?php echo htmlspecialchars($machine['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($machine['location'] ?? '-'); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($machine['created_at'])); ?></td>
                                    <td>
                                        <a href="machines.php?action=view&id=<?php echo $machine['id']; ?>" class="action-btn">Voir</a>
                                        <a href="machines.php?action=edit&id=<?php echo $machine['id']; ?>" class="action-btn">Éditer</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <p>Aucune machine enregistrée pour le moment.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
