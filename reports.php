<?php
include 'config.php';
check_session();

if ((($_SESSION['role'] ?? 'user') !== 'admin')) {
    redirect('dashboard.php');
}

// Statistiques
$stats = [
    'total_users' => $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'],
    'active_users' => $conn->query("SELECT COUNT(*) as count FROM users WHERE is_active = 1")->fetch_assoc()['count'],
    'total_machines' => $conn->query("SELECT COUNT(*) as count FROM machines")->fetch_assoc()['count'],
    'total_maintenances' => $conn->query("SELECT COUNT(*) as count FROM maintenance_logs")->fetch_assoc()['count'],
    'maintenance_cost' => $conn->query("SELECT SUM(cost) as cost FROM maintenance_logs")->fetch_assoc()['cost'] ?? 0
];

// Machines par type
$machines_by_type = $conn->query("
    SELECT type, COUNT(*) as count 
    FROM machines 
    GROUP BY type 
    ORDER BY count DESC
");

// Machines par statut
$machines_by_status = $conn->query("
    SELECT status, COUNT(*) as count 
    FROM machines 
    GROUP BY status
");

// Top utilisateurs (par nombre d'activités)
$top_users = $conn->query("
    SELECT u.full_name, COUNT(a.id) as activities 
    FROM users u 
    LEFT JOIN activity_logs a ON u.id = a.user_id 
    GROUP BY u.id 
    ORDER BY activities DESC 
    LIMIT 5
");

// Maintenances par mois (6 derniers mois)
$maintenance_by_month = $conn->query("
    SELECT DATE_FORMAT(date_performed, '%Y-%m') as month, COUNT(*) as count, SUM(cost) as cost 
    FROM maintenance_logs 
    WHERE date_performed >= DATE_SUB(NOW(), INTERVAL 6 MONTH) 
    GROUP BY month 
    ORDER BY month DESC
");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports - INS</title>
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
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            text-align: center;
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
        
        .report-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .report-section h2 {
            font-size: 20px;
            margin-bottom: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #f5f7fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #eee;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        
        tr:hover {
            background: #f9fafb;
        }
        
        .bar {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            height: 20px;
            border-radius: 3px;
            display: inline-block;
        }
        
        .print-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 20px;
        }
        
        .print-btn:hover {
            background: #764ba2;
        }
        
        @media print {
            .sidebar {
                display: none;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>🖥️ INS</h2>
        <nav>
            <a href="dashboard.php">📊 Tableau de Bord</a>
            <a href="machines.php">🖥️ Machines</a>
            <a href="users.php">👥 Utilisateurs</a>
            <a href="reports.php" class="active">📈 Rapports</a>
            <a href="logout.php" style="margin-top: 30px; background: rgba(255, 255, 255, 0.2);">🚪 Déconnexion</a>
        </nav>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>📊 Rapports et Statistiques</h1>
        </div>
        
        <!-- Statistiques Globales -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="number"><?php echo $stats['total_users']; ?></div>
                <div class="label">Utilisateurs Total</div>
            </div>
            
            <div class="stat-card">
                <div class="number"><?php echo $stats['active_users']; ?></div>
                <div class="label">Utilisateurs Actifs</div>
            </div>
            
            <div class="stat-card">
                <div class="number"><?php echo $stats['total_machines']; ?></div>
                <div class="label">Machines Total</div>
            </div>
            
            <div class="stat-card">
                <div class="number"><?php echo $stats['total_maintenances']; ?></div>
                <div class="label">Maintenances</div>
            </div>
            
            <div class="stat-card">
                <div class="number"><?php echo number_format($stats['maintenance_cost'], 2, ',', ' '); ?> €</div>
                <div class="label">Coût Maintenance Total</div>
            </div>
        </div>
        
        <!-- Machines par Type -->
        <div class="report-section">
            <h2>Machines par Type</h2>
            <table>
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Nombre</th>
                        <th>Visualisation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_type = 0;
                    $machines_by_type->data_seek(0);
                    while ($row = $machines_by_type->fetch_assoc()): 
                        $total_type += $row['count'];
                    endwhile;
                    
                    $machines_by_type->data_seek(0);
                    while ($row = $machines_by_type->fetch_assoc()): 
                        $percentage = $total_type > 0 ? ($row['count'] / $total_type) * 100 : 0;
                    ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['type']); ?></strong></td>
                            <td><?php echo $row['count']; ?></td>
                            <td>
                                <div class="bar" style="width: <?php echo $percentage; ?>%;"></div> <?php echo round($percentage, 1); ?>%
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Machines par Statut -->
        <div class="report-section">
            <h2>Machines par Statut</h2>
            <table>
                <thead>
                    <tr>
                        <th>Statut</th>
                        <th>Nombre</th>
                        <th>Visualisation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_status = 0;
                    $machines_by_status->data_seek(0);
                    while ($row = $machines_by_status->fetch_assoc()): 
                        $total_status += $row['count'];
                    endwhile;
                    
                    $machines_by_status->data_seek(0);
                    while ($row = $machines_by_status->fetch_assoc()): 
                        $percentage = $total_status > 0 ? ($row['count'] / $total_status) * 100 : 0;
                    ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['status']); ?></strong></td>
                            <td><?php echo $row['count']; ?></td>
                            <td>
                                <div class="bar" style="width: <?php echo $percentage; ?>%;"></div> <?php echo round($percentage, 1); ?>%
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Top Utilisateurs -->
        <div class="report-section">
            <h2>Utilisateurs Actifs</h2>
            <table>
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Nombre d'Activités</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $top_users->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong></td>
                            <td><?php echo $row['activities']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Maintenances par Mois -->
        <div class="report-section">
            <h2>Maintenances par Mois (6 derniers mois)</h2>
            <table>
                <thead>
                    <tr>
                        <th>Mois</th>
                        <th>Nombre</th>
                        <th>Coût Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $maintenance_by_month->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['month']); ?></strong></td>
                            <td><?php echo $row['count']; ?></td>
                            <td><?php echo number_format($row['cost'] ?? 0, 2, ',', ' '); ?> €</td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <button class="print-btn" onclick="window.print()">🖨️ Imprimer les Rapports</button>
    </div>
</body>
</html>
