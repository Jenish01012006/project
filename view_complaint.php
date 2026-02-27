<?php
require_once '../includes/config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: history.php");
    exit();
}

$complaint_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch complaint details
$stmt = $pdo->prepare("
    SELECT c.*, a.name as area_name, a.pincode, w.name as worker_name 
    FROM complaints c 
    JOIN areas a ON c.area_id = a.id 
    LEFT JOIN workers w ON c.worker_id = w.id
    WHERE c.id = ? AND c.user_id = ?
");
$stmt->execute([$complaint_id, $user_id]);
$c = $stmt->fetch();

if (!$c) {
    die("Complaint not found.");
}

// Fetch status logs
$logs = $pdo->prepare("SELECT * FROM complaint_status_logs WHERE complaint_id = ? ORDER BY updated_at DESC");
$logs->execute([$complaint_id]);
$status_logs = $logs->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Details | Surat Smart Waste</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/index.css">
    <style>
        .details-container { padding: 40px; max-width: 1000px; margin: 0 auto; background: #f8f9fa; min-height: 100vh; }
        .details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .status-timeline { margin-top: 20px; list-style: none; padding-left: 20px; border-left: 2px solid #ddd; }
        .timeline-item { position: relative; margin-bottom: 20px; padding-left: 20px; }
        .timeline-item::before { content: ''; position: absolute; left: -27px; top: 5px; width: 12px; height: 12px; border-radius: 50%; background: #00b09b; }
        .img-preview { width: 100%; border-radius: 10px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="details-container">
        <div style="margin-bottom: 20px;">
            <a href="history.php" style="text-decoration: none; color: #666;"><i class="fas fa-arrow-left"></i> Back to History</a>
        </div>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h2>Complaint #<?php echo $c['complaint_id']; ?></h2>
            <span class="status-badge status-<?php echo $c['status']; ?>" style="padding: 5px 15px; border-radius: 50px; background: #eee; font-weight: 700;"><?php echo strtoupper($c['status']); ?></span>
        </div>

        <div class="details-grid">
            <div class="card">
                <h3><i class="fas fa-info-circle"></i> Basic Information</h3>
                <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
                <p><strong>Area:</strong> <?php echo htmlspecialchars($c['area_name']); ?> (<?php echo $c['pincode']; ?>)</p>
                <p><strong>Description:</strong> <?php echo htmlspecialchars($c['description']); ?></p>
                <p><strong>Raised On:</strong> <?php echo date('d M, Y H:i', strtotime($c['created_at'])); ?></p>
                <p><strong>Worker:</strong> <?php echo $c['worker_name'] ?? 'Assignment Pending'; ?></p>
                
                <h4 style="margin-top: 20px;">Location Details</h4>
                <p><i class="fas fa-map-marker-alt" style="color: #e74c3c;"></i> Lat: <?php echo $c['location_lat']; ?>, Lng: <?php echo $c['location_lng']; ?></p>
                <img src="https://maps.googleapis.com/maps/api/staticmap?center=<?php echo $c['location_lat']; ?>,<?php echo $c['location_lng']; ?>&zoom=15&size=400x200&markers=color:red%7C<?php echo $c['location_lat']; ?>,<?php echo $c['location_lng']; ?>&key=YOUR_API_KEY" class="img-preview" alt="Location Map">
                <p style="font-size: 0.7rem; color: #888;">Note: Static map requires a valid Google Maps API Key.</p>
            </div>

            <div class="card">
                <h3><i class="fas fa-camera"></i> Evidence Photos</h3>
                <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
                <p><strong>Original Complaint:</strong></p>
                <img src="../uploads/complaints/<?php echo $c['image_path']; ?>" class="img-preview" alt="Waste Image">
                
                <?php if ($c['completion_image']): ?>
                    <p style="margin-top: 20px;"><strong>Completion Proof:</strong></p>
                    <img src="../uploads/completions/<?php echo $c['completion_image']; ?>" class="img-preview" alt="Completion Image" style="border: 3px solid #00b09b;">
                <?php
endif; ?>

                <h3 style="margin-top: 30px;"><i class="fas fa-stream"></i> Status Logs</h3>
                <ul class="status-timeline">
                    <?php foreach ($status_logs as $log): ?>
                        <li class="timeline-item">
                            <strong><?php echo strtoupper($log['status']); ?></strong><br>
                            <small style="color: #888;"><?php echo date('d M, Y H:i', strtotime($log['updated_at'])); ?></small><br>
                            <span style="font-size: 0.85rem;"><?php echo htmlspecialchars($log['comment']); ?></span>
                        </li>
                    <?php
endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
