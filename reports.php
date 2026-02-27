<?php
require_once '../includes/config.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Simple export to CSV logic
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    $stmt = $pdo->query("SELECT c.id, u.name as citizen, a.name as area, c.status, c.created_at FROM complaints c JOIN users u ON c.user_id = u.id JOIN areas a ON c.area_id = a.id");

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="garbage_reports_' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, array('ID', 'Citizen', 'Area', 'Status', 'Date Raised'));

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/index.css">
    <style>
        .dashboard-container { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: #2c3e50; color: white; padding: 30px 0; position: fixed; height: 100%; }
        .main-content { margin-left: 260px; flex-grow: 1; padding: 30px; background: #f4f7f6; }
        .report-card { background: white; padding: 40px; border-radius: 12px; text-align: center; max-width: 600px; margin: 0 auto; }
        .btn-export { padding: 15px 30px; background: #27ae60; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 1.1rem; text-decoration: none; display: inline-block; }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <div class="sidebar">
            <h2 style="text-align: center; margin-bottom: 40px;">Surat Smart Admin</h2>
            <ul class="sidebar-links" style="list-style: none; padding: 0;">
                <li style="padding: 15px 30px;"><a href="dashboard.php" style="color: white; text-decoration: none;"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li style="padding: 15px 30px;"><a href="manage_complaints.php" style="color: white; text-decoration: none;"><i class="fas fa-list-alt"></i> Manage Complaints</a></li>
                <li style="padding: 15px 30px;"><a href="manage_workers.php" style="color: white; text-decoration: none;"><i class="fas fa-users-cog"></i> Manage Workers</a></li>
                <li style="padding: 15px 30px; background: rgba(255,255,255,0.05); border-left: 5px solid #00b09b;"><a href="#" style="color: white; text-decoration: none;"><i class="fas fa-file-export"></i> Reports</a></li>
                <li style="padding: 15px 30px; margin-top: 40px;"><a href="logout.php" style="color: white; text-decoration: none;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="report-card">
                <i class="fas fa-chart-pie" style="font-size: 4rem; color: #00b09b; margin-bottom: 20px;"></i>
                <h2>Generate System Reports</h2>
                <p style="color: #666; margin-bottom: 30px;">Download the latest garbage collection data, worker efficiency, and area-wise statistics in a professional CSV format.</p>
                <a href="?export=csv" class="btn-export"><i class="fas fa-file-csv"></i> Download Excel (CSV) Report</a>
                
                <div style="margin-top: 40px; border-top: 1px solid #eee; padding-top: 30px; text-align: left;">
                    <h4>Recent Downloads</h4>
                    <p style="font-size: 0.9rem; color: #888; margin-top: 10px;">No recent exports found.</p>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/theme-toggle.js"></script>
</body>
</html>
