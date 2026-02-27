<?php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $address = $_POST['address'];

    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, address) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $password, $address]);

        $_SESSION['success'] = "Registration successful! Please login.";
        header("Location: login.php");
        exit();
    }
    catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $_SESSION['error'] = "Email already exists!";
        }
        else {
            $_SESSION['error'] = "Something went wrong. Please try again.";
        }
        header("Location: register.php");
        exit();
    }
}
?>
