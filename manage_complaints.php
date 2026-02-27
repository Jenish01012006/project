<?php
require_once '../includes/config.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch areas and workers for filters/assignment
$areas = $pdo->query("SELECT * FROM areas")->fetchAll();
$workers = $pdo->query("SELECT * FROM workers WHERE status = 'active'")->fetchAll();

// Handle filtering
$where_clauses = [];
$params = [];

if (!empty($_GET['area_id'])) {
    $where_clauses[] = "c.area_id = ?";
    $params[] = $_GET['area_id'];
}
if (!empty($_GET['status'])) {
    $where_clauses[] = "c.status = ?";
    $params[] = $_GET['status'];
}
if (!empty($_GET['date'])) {
    $where_clauses[] = "DATE(c.created_at) = ?";
    $params[] = $_GET['date'];
}

$query = "
    SELECT c.*, u.name as user_name, a.name as area_name, w.name as worker_name 
    FROM complaints c 
    JOIN users u ON c.user_id = u.id 
    JOIN areas a ON c.area_id = a.id 
    LEFT JOIN workers w ON c.worker_id = w.id
";

if (count($where_clauses) > 0) {
    $query .= " WHERE " . implode(" AND ", $where_clauses);
}

$query .= " ORDER BY c.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$complaints = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Complaints | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/index.css">
    <style>
        .dashboard-container { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: #2c3e50; color: white; padding: 30px 0; position: fixed; height: 100%; }
        .main-content { margin-left: 260px; flex-grow: 1; padding: 30px; background: #f4f7f6; }
        .filter-section { background: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; display: flex; gap: 15px; align-items: flex-end; }
        .data-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; }
        .data-table th, .data-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .status-badge { padding: 5px 12px; border-radius: 50px; font-size: 0.8rem; font-weight: 700; }
        .btn-assign { padding: 8px 15px; background: #00b09b; color: white; border: none; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <!-- Admin Sidebar -->
        <div class="sidebar">
            <h2 style="text-align: center; margin-bottom: 40px;">Surat Smart Admin</h2>
            <ul class="sidebar-links" style="list-style: none; padding: 0;">
                <li style="padding: 15px 30px;"><a href="dashboard.php" style="color: white; text-decoration: none;"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li style="padding: 15px 30px; background: rgba(255,255,255,0.05); border-left: 5px solid #00b09b;"><a href="#" style="color: white; text-decoration: none;"><i class="fas fa-list-alt"></i> Manage Complaints</a></li>
                <li style="padding: 15px 30px;"><a href="manage_workers.php" style="color: white; text-decoration: none;"><i class="fas fa-users-cog"></i> Manage Workers</a></li>
                <li style="padding: 15px 30px;"><a href="reports.php" style="color: white; text-decoration: none;"><i class="fas fa-file-export"></i> Reports</a></li>
                <li style="padding: 15px 30px; margin-top: 40px;"><a href="logout.php" style="color: white; text-decoration: none;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h2 style="margin-bottom: 25px;">Manage Complaints</h2>

            <!-- Filter Section -->
            <form action="" method="GET" class="filter-section">
                <div style="flex: 1;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Area</label>
                    <select name="area_id" style="width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #ddd;">
                        <option value="">All Areas</option>
                        <?php foreach ($areas as $a): ?>
                            <option value="<?php echo $a['id']; ?>" <?php echo(isset($_GET['area_id']) && $_GET['area_id'] == $a['id']) ? 'selected' : ''; ?>><?php echo $a['name']; ?></option>
                        <?php
endforeach; ?>
                    </select>
                </div>
                <div style="flex: 1;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Status</label>
                    <select name="status" style="width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #ddd;">
                        <option value="">All Statuses</option>
                        <option value="pending" <?php echo(isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="assigned" <?php echo(isset($_GET['status']) && $_GET['status'] == 'assigned') ? 'selected' : ''; ?>>Assigned</option>
                        <option value="in_progress" <?php echo(isset($_GET['status']) && $_GET['status'] == 'in_progress') ? 'selected' : ''; ?>>In Progress</option>
                        <option value="completed" <?php echo(isset($_GET['status']) && $_GET['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                    </select>
                </div>
                <div style="flex: 1;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Date</label>
                    <input type="date" name="date" value="<?php echo $_GET['date'] ?? ''; ?>" style="width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #ddd;">
                </div>
                <button type="submit" style="padding: 10px 20px; background: #2c3e50; color: white; border: none; border-radius: 6px; cursor: pointer;">Filters</button>
            </form>

            <!-- Complaints Table -->
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Citizen</th>
                        <th>Area</th>
                        <th>Status</th>
                        <th>Assigned To</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($complaints as $c): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($c['complaint_id']); ?></strong></td>
                            <td><?php echo htmlspecialchars($c['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($c['area_name']); ?></td>
                            <td><span class="status-badge status-<?php echo $c['status']; ?>"><?php echo ucfirst($c['status']); ?></span></td>
                            <td><?php echo htmlspecialchars($c['worker_name'] ?? 'Not Assigned'); ?></td>
                            <td>
                                <?php if ($c['status'] == 'pending'): ?>
                                    <button class="btn-assign" onclick="openAssignModal(<?php echo $c['id']; ?>)">Assign Worker</button>
                                <?php
    else: ?>
                                    <a href="view_complaint.php?id=<?php echo $c['id']; ?>" style="color: #666; text-decoration: none;">View</a>
                                <?php
    endif; ?>
                            </td>
                        </tr>
                    <?php
endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Simple Assign Modal (Ideally a real modal, using prompt for simplicity in this demo) -->
    <script>
        function openAssignModal(complaintId) {
            const workerId = prompt("Enter Worker ID to assign (See manage_workers.php for IDs):");
            if (workerId) {
                window.location.href = `assign_worker.php?complaint_id=${complaintId}&worker_id=${workerId}`;
            }
        }
    </script>
    <script src="../assets/js/theme-toggle.js"></script>
</body>
</html>
