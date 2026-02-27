<?php
require_once '../includes/config.php';
if (!isset($_SESSION['admin_id']))
    exit(json_encode(['error' => 'unauthorized']));

$pending = $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'pending'")->fetchColumn();
echo json_encode(['pending' => (int)$pending]);
?>
