<?php
// Database configuration
$host = 'localhost';
$dbname = 'waste_management';
$username = 'root';
$password = ''; // Default XAMPP password is empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // In a real application, don't show the error message to the user
    // die("Connection failed: " . $e->getMessage());
    
    // For local development/demo, we'll gracefully handle it
    $db_connection_error = true;
}

session_start();
?>
