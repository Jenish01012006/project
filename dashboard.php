<?php
require_once '../includes/config.php';
if (!isset($_SESSION['worker_id'])) {
    header("Location: login.php");
    exit();
}

$worker_id = $_SESSION['worker_id'];
$worker_name = $_SESSION['worker_name'];

// Fetch assigned complaints
$stmt = $pdo->prepare("
    SELECT c.*, u.name as user_name, u.phone as user_phone, a.name as area_name 
    FROM complaints c 
    JOIN users u ON c.user_id = u.id 
    JOIN areas a ON c.area_id = a.id 
    WHERE c.worker_id = ? AND c.status != 'completed'
    ORDER BY c.created_at ASC
");
$stmt->execute([$worker_id]);
$tasks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worker Dashboard | EcoSmart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/index.css">
    <style>
        .worker-container { padding: 30px; max-width: 900px; margin: 0 auto; background: #f4f7f6; min-height: 100vh; }
        .task-card { background: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .task-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; }
        .btn-status { padding: 8px 15px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .btn-in-progress { background: #3498db; color: white; }
        .btn-complete { background: #27ae60; color: white; }
    </style>
</head>
<body>

    <div class="worker-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1>Worker: <?php echo htmlspecialchars($worker_name); ?> | Surat Smart Waste</h1>
            <a href="logout.php" style="color: #666; text-decoration: none;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>

        <h2 style="margin-bottom: 20px;">Your Assigned Tasks (<?php echo count($tasks); ?>)</h2>

        <?php if (count($tasks) > 0): ?>
            <?php foreach ($tasks as $task): ?>
                <div class="task-card">
                    <div class="task-header">
                        <div>
                            <span style="font-size: 0.8rem; color: #888;">Complaint #<?php echo $task['id']; ?></span>
                            <h3><i class="fas fa-map-marker-alt" style="color: #e74c3c;"></i> <?php echo htmlspecialchars($task['area_name']); ?></h3>
                        </div>
                        <span class="status-badge status-<?php echo $task['status']; ?>" style="background: #eee; padding: 4px 10px; border-radius: 4px;"><?php echo ucfirst($task['status']); ?></span>
                    </div>

                    <p style="margin-bottom: 15px; color: #555;"><strong>Issue:</strong> <?php echo htmlspecialchars($task['description']); ?></p>
                    <p style="margin-bottom: 15px; color: #555;"><strong>Citizen:</strong> <?php echo htmlspecialchars($task['user_name']); ?> (<?php echo htmlspecialchars($task['user_phone']); ?>)</p>

                        <?php if ($task['status'] == 'assigned'): ?>
                            <a href="update_status.php?id=<?php echo $task['id']; ?>&status=in_progress" class="btn-status btn-in-progress">Mark as In-Progress</a>
                        <?php
        elseif ($task['status'] == 'in_progress'): ?>
                            <form action="update_status.php" method="POST" enctype="multipart/form-data" style="display: flex; gap: 10px; align-items: center; width: 100%;">
                                <input type="hidden" name="id" value="<?php echo $task['id']; ?>">
                                <input type="hidden" name="status" value="completed">
                                <div style="flex-grow: 1;">
                                    <label style="font-size: 0.8rem; display: block; margin-bottom: 5px;">Upload Completion Photo:</label>
                                    <input type="file" name="completion_image" accept="image/*" required style="font-size: 0.8rem;">
                                </div>
                                <button type="submit" class="btn-status btn-complete">Finish Work</button>
                            </form>
                        <?php
        endif; ?>
                </div>
            <?php
    endforeach; ?>
        <?php
else: ?>
            <div style="text-align: center; padding: 50px; background: white; border-radius: 12px; color: #888;">
                <i class="fas fa-check-double" style="font-size: 3rem; margin-bottom: 15px;"></i>
                <p>No pending tasks assigned to you. Take a break!</p>
            </div>
        <?php
endif; ?>
    </div>

    <script src="../assets/js/theme-toggle.js"></script>
</body>
</html>
