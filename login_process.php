<?php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM workers WHERE email = ?");
        $stmt->execute([$email]);
        $worker = $stmt->fetch();

        if ($worker && password_verify($password, $worker['password'])) {
            $_SESSION['worker_id'] = $worker['id'];
            $_SESSION['worker_name'] = $worker['name'];
            header("Location: dashboard.php");
            exit();
        }
        else {
            $_SESSION['error'] = "Invalid worker credentials!";
            header("Location: login.php");
            exit();
        }
    }
    catch (PDOException $e) {
        $_SESSION['error'] = "Something went wrong.";
        header("Location: login.php");
        exit();
    }
}
?>
