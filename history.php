<?php
require_once '../includes/config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch complaints for the current user
$stmt = $pdo->prepare("
    SELECT c.*, a.name as area_name, a.pincode 
    FROM complaints c 
    JOIN areas a ON c.area_id = a.id 
    WHERE c.user_id = ? 
    ORDER BY c.created_at DESC
");
$stmt->execute([$user_id]);
$complaints = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint History | EcoSmart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/index.css">
    <style>
        .dashboard-container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: var(--secondary-gradient); color: white; padding: 30px 0; position: fixed; height: 100%; }
        .sidebar-links { list-style: none; }
        .sidebar-links li { padding: 15px 30px; }
        .sidebar-links li.active { background: rgba(255,255,255,0.1); border-left: 4px solid #00b09b; }
        .sidebar-links a { color: white; text-decoration: none; display: flex; align-items: center; gap: 12px; font-weight: 500; }
        .main-content { margin-left: 250px; flex-grow: 1; padding: 40px; background: #f8f9fa; }
        
        .history-card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .status-badge { padding: 5px 12px; border-radius: 50px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-assigned { background: #cce5ff; color: #004085; }
        .status-in_progress { background: #d4edda; color: #155724; }
        .status-completed { background: #d1ecf1; color: #0c5460; }
        .status-rejected { background: #f8d7da; color: #721c24; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; padding: 15px; background: #f8f9fa; color: #666; font-weight: 600; border-bottom: 2px solid #eee; }
        td { padding: 15px; border-bottom: 1px solid #eee; }
        .complaint-img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2 style="text-align: center; margin-bottom: 40px;">Surat Smart Waste</h2>
            <ul class="sidebar-links">
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="raise_complaint.php"><i class="fas fa-plus-circle"></i> Raise Complaint</a></li>
                <li class="active"><a href="#"><i class="fas fa-history"></i> Complaint History</a></li>
                <li><a href="logout.php" style="margin-top: 20px;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="history-card">
                <h2 style="margin-bottom: 30px;"><i class="fas fa-history" style="color: #00b09b;"></i> Your Complaint History</h2>

                <?php if (count($complaints) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Complaint ID</th>
                                <th>Photo</th>
                                <th>Area</th>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($complaints as $complaint): ?>
                                <tr>
                                    <td><strong style="color: #1e3c72;"><?php echo $complaint['complaint_id']; ?></strong></td>
                                    <td><img src="../uploads/complaints/<?php echo $complaint['image_path']; ?>" class="complaint-img" alt="Waste"></td>
                                    <td><?php echo htmlspecialchars($complaint['area_name']); ?></td>
                                    <td><?php echo date('d M, Y', strtotime($complaint['created_at'])); ?></td>
                                    <td style="max-width: 250px;"><?php echo htmlspecialchars($complaint['description']); ?></td>
                                    <td><span class="status-badge status-<?php echo $complaint['status']; ?>"><?php echo $complaint['status']; ?></span></td>
                                    <td><a href="view_complaint.php?id=<?php echo $complaint['id']; ?>" style="color: #00b09b; text-decoration: none; font-weight: 600;">View Details</a></td>
                                </tr>
                            <?php
    endforeach; ?>
                        </tbody>
                    </table>
                <?php
else: ?>
                    <div style="text-align: center; padding: 40px; color: #666;">
                        <i class="fas fa-folder-open" style="font-size: 3rem; margin-bottom: 15px;"></i>
                        <p>No complaints found. <a href="raise_complaint.php" style="color: #00b09b;">Raise your first complaint!</a></p>
                    </div>
                <?php
endif; ?>
            </div>
        </div>
    </div>

    <script src="../assets/js/theme-toggle.js"></script>
</body>
</html>
