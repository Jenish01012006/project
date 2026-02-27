<?php
require_once '../includes/config.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['complaint_id']) && isset($_GET['worker_id'])) {
    $complaint_id = $_GET['complaint_id'];
    $worker_id = $_GET['worker_id'];

    try {
        $pdo->beginTransaction();

        // Update complaint with worker and status
        $stmt = $pdo->prepare("UPDATE complaints SET worker_id = ?, status = 'assigned' WHERE id = ?");
        $stmt->execute([$worker_id, $complaint_id]);

        // Log the status change
        $log_stmt = $pdo->prepare("INSERT INTO complaint_status_logs (complaint_id, status, updated_by_type, updated_by_id, comment) VALUES (?, 'assigned', 'admin', ?, 'Worker assigned to the task')");
        $log_stmt->execute([$complaint_id, $_SESSION['admin_id']]);

        $pdo->commit();
        header("Location: manage_complaints.php?success=assigned");
    }
    catch (Exception $e) {
        $pdo->rollBack();
        header("Location: manage_complaints.php?error=failed");
    }
}
else {
    header("Location: manage_complaints.php");
}
?>
