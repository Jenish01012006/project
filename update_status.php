<?php
require_once '../includes/config.php';
if (!isset($_SESSION['worker_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_REQUEST['id']) && isset($_REQUEST['status'])) {
    $complaint_id = $_REQUEST['id'];
    $status = $_REQUEST['status'];
    $worker_id = $_SESSION['worker_id'];

    // Basic validation of state transition
    $allowed_statuses = ['in_progress', 'completed'];
    if (!in_array($status, $allowed_statuses)) {
        die("Invalid status transition.");
    }

    try {
        $pdo->beginTransaction();

        $stmt->execute([$status, $complaint_id, $worker_id]);

        // If completed, handle image upload if present
        if ($status == 'completed' && isset($_FILES['completion_image'])) {
            $target_dir = "../uploads/completions/";
            if (!file_exists($target_dir))
                mkdir($target_dir, 0777, true);

            $img_name = time() . "_completed_" . $complaint_id . ".jpg";
            if (move_uploaded_file($_FILES['completion_image']['tmp_name'], $target_dir . $img_name)) {
                $upd = $pdo->prepare("UPDATE complaints SET completion_image = ? WHERE id = ?");
                $upd->execute([$img_name, $complaint_id]);
            }
        }

        $log_stmt = $pdo->prepare("INSERT INTO complaint_status_logs (complaint_id, status, updated_by_type, updated_by_id, comment) VALUES (?, ?, 'worker', ?, 'Status updated by worker')");
        $log_stmt->execute([$complaint_id, $status, $worker_id]);

        $pdo->commit();
        header("Location: dashboard.php");
        exit();
    }
    catch (PDOException $e) {
        $pdo->rollBack();
        die("Error: " . $e->getMessage());
    }
}
?>
